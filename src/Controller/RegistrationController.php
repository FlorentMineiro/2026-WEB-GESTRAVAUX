<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Entity\Inspecteur;
use App\Entity\Entrepreneur;
use App\Form\RegistrationFormType;
use App\Security\AppAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        Security $security,
        EntityManagerInterface $entityManager
    ): Response {
        $user = new Utilisateur();

        // 1. Récupération du rôle dans l'URL pour pré-remplir le formulaire (?role=ROLE_ENTREPRENEUR)
        $roleRequested = $request->query->get('role');
        if ($roleRequested) {
            $user->setRoles([$roleRequested]);
        }

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $email = $user->getEmail();
            $roles = $form->get('roles')->getData();

            // 2. Configuration du compte Utilisateur (Connexion)
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $user->setRoles($roles);
            $user->setIsVerified(true);
            $entityManager->persist($user);

            // 3. Création du profil professionnel selon le rôle choisi
            if (in_array('ROLE_INSPECTOR', $roles)) {
                $inspecteur = new Inspecteur();
                $inspecteur->setEmailI($email);
                $inspecteur->setNomI($form->get('nomI')->getData());
                $inspecteur->setPrenomI($form->get('prenomI')->getData());
                $inspecteur->setTelI((int) $form->get('telI')->getData());
                // Liaison bidirectionnelle : l'inspecteur est lié à l'utilisateur
                $inspecteur->setUtilisateur($user);
                $entityManager->persist($inspecteur);
            }
            elseif (in_array('ROLE_ENTREPRENEUR', $roles)) {
                $entrepreneur = new Entrepreneur();
                $entrepreneur->setMailE($email);
                $entrepreneur->setNomE($form->get('nomI')->getData());
                $entrepreneur->setPrenomE($form->get('prenomI')->getData());
                $entrepreneur->setTelE((int) $form->get('telI')->getData());
                // Liaison bidirectionnelle : l'entrepreneur est lié à l'utilisateur
                $entrepreneur->setUtilisateur($user);
                $entityManager->persist($entrepreneur);
                $entrepreneur->setAdresseE($form->get('adresse')->getData());
                $entrepreneur->setCodePostalE((int) $form->get('codePostal')->getData());
                $entrepreneur->setVilleE($form->get('ville')->getData());
            }

            $entityManager->flush();

            // Connexion automatique et redirection via l'Authenticator
            return $security->login($user, AppAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
            'role_requested' => $roleRequested,
        ]);
    }
}
