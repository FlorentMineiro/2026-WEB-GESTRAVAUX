<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Entity\Inspecteur;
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
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $email = $user->getEmail();

            // 1. Configuration du compte de connexion (Utilisateur)
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $user->setRoles(['ROLE_INSPECTOR']);
            $user->setIsVerified(true);

            $entityManager->persist($user);

            // 2. Configuration du profil professionnel (Inspecteur)
            $inspecteur = new Inspecteur();
            $inspecteur->setEmailI($email);
            $inspecteur->setNomI($form->get('nomI')->getData());
            $inspecteur->setPrenomI($form->get('prenomI')->getData());
            $inspecteur->setTelI((int) $form->get('telI')->getData());

            $entityManager->persist($inspecteur);

            // 3. Sauvegarde finale
            $entityManager->flush();

            return $security->login($user, AppAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
