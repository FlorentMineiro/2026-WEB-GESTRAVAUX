<?php

namespace App\Controller;

use App\Entity\Utilisateur;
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
    /**
     * Gère l'inscription d'un nouvel utilisateur dans l'application.
     * 
     * Cette méthode affiche le formulaire d'inscription et traite les données soumises.
     * Lors de l'inscription, le mot de passe est hashé pour la sécurité, l'utilisateur
     * est automatiquement validé (sans email de confirmation), et le rôle ROLE_INSPECTOR
     * est attribué par défaut. Après inscription, l'utilisateur est connecté automatiquement.
     * 
     * @param Request $request La requête HTTP contenant les données du formulaire
     * @param UserPasswordHasherInterface $userPasswordHasher Service pour hasher le mot de passe
     * @param Security $security Service de sécurité pour connecter l'utilisateur
     * @param EntityManagerInterface $entityManager Gestionnaire d'entités Doctrine pour la persistance
     * @return Response Le formulaire d'inscription ou redirection après succès
     */
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new Utilisateur();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            // 1. Hachage du mot de passe
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            // 2. ATTENTION : On valide manuellement l'utilisateur ici
            // car on n'envoie pas de mail de confirmation (adresse factice)
            $user->setIsVerified(true);

            // 3. On définit le rôle par défaut comme Inspecteur
            $user->setRoles(['ROLE_INSPECTOR']);

            $entityManager->persist($user);
            $entityManager->flush();

            // 4. Connexion automatique après l'inscription
            return $security->login($user, AppAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(), // Ajout de createView() pour Twig
        ]);
    }
}
