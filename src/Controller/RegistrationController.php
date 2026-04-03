<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Entity\Inspecteur;
use App\Entity\Entrepreneur;
use App\Entity\Proprietaire;
use App\Form\RegistrationFormType;
use App\Security\AppAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        UserAuthenticatorInterface $userAuthenticator,
        UrlGeneratorInterface $urlGenerator,
        EntityManagerInterface $entityManager
    ): Response {
        $user = new Utilisateur();

        // Récupération du rôle dans l'URL pour pré-remplir le formulaire (?role=ROLE_ENTREPRENEUR ou ?role=entrepreneur)
        $roleRequested = $request->query->get('role');
        $roleRequestedForDisplay = $roleRequested; // ← Garder la version pour le template

        if ($roleRequested) {
            // ✅ Accepter les deux formats: 'proprietaire' ou 'ROLE_PROPRIETAIRE'
            if (!str_starts_with($roleRequested, 'ROLE_')) {
                $roleRequested = 'ROLE_' . strtoupper($roleRequested);
            }
            $user->setRoles([$roleRequested]);
        }

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $email = $user->getEmail();
            $roles = $form->get('roles')->getData();

            // Configuration du compte Utilisateur (Connexion)
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $user->setRoles($roles);
            $user->setIsVerified(true);
            $entityManager->persist($user);

            // Création du profil professionnel selon le rôle choisi
            if (in_array('ROLE_INSPECTOR', $roles)) {
                $inspecteur = new Inspecteur();
                $inspecteur->setEmailI($email);
                $inspecteur->setNomI($form->get('nomI')->getData());
                $inspecteur->setPrenomI($form->get('prenomI')->getData());
                $inspecteur->setTelI((int) $form->get('telI')->getData());
                $inspecteur->setUtilisateur($user);
                $entityManager->persist($inspecteur);
            } elseif (in_array('ROLE_ENTREPRENEUR', $roles)) {
                $entrepreneur = new Entrepreneur();
                $entrepreneur->setMailE($email);
                $entrepreneur->setNomE($form->get('nomI')->getData());
                $entrepreneur->setPrenomE($form->get('prenomI')->getData());
                $entrepreneur->setTelE((int) $form->get('telI')->getData());
                $entrepreneur->setAdresseE($form->get('adresse')->getData());
                $entrepreneur->setCodePostalE((int) $form->get('codePostal')->getData());
                $entrepreneur->setVilleE($form->get('ville')->getData());
                $entrepreneur->setUtilisateur($user);
                $entityManager->persist($entrepreneur);
            } elseif (in_array('ROLE_PROPRIETAIRE', $roles)) {
                // ✅ NOUVEAU: Créer le profil Propriétaire
                $proprietaire = new Proprietaire();
                $proprietaire->setEmailP($email);
                $proprietaire->setNomP($form->get('nomI')->getData());
                $proprietaire->setPrenomP($form->get('prenomI')->getData());
                $proprietaire->setTelP((int) $form->get('telI')->getData());
                $proprietaire->setUtilisateur($user);
                $entityManager->persist($proprietaire);
            }

            $entityManager->flush();

            // Connexion automatique et redirection
            try {
                return $userAuthenticator->authenticateUser(
                    $user,
                    new AppAuthenticator($urlGenerator),
                    $request
                );
            } catch (\Exception $e) {
                // En cas d'échec, redirection vers la page de connexion
                $this->addFlash('success', 'Inscription réussie. Veuillez vous connecter.');
                return $this->redirectToRoute('app_login');
            }
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
            'role_requested' => $roleRequestedForDisplay,  // ← Utiliser la version string
        ]);
    }
}
