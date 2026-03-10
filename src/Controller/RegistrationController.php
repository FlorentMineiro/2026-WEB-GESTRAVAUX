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

            // On s'assure que isVerified est à true pour éviter les blocages
            $user->setIsVerified(true);

            $entityManager->persist($user);

            // 2. Configuration du profil professionnel (Inspecteur)
            $inspecteur = new Inspecteur();
            $inspecteur->setEmailI($email);

            // RÉPARATION SQL : Remplissage des champs obligatoires (NOT NULL)
            // On utilise des valeurs temporaires pour satisfaire la base de données
            $inspecteur->setNomI('Inspecteur_' . bin2hex(random_bytes(2)));
            $inspecteur->setPrenomI('À renseigner');

            // CORRECTION : Ajout du téléphone pour résoudre l'erreur actuelle
            $inspecteur->setTelI('0000000000');

            $entityManager->persist($inspecteur);

            // 3. Sauvegarde finale
            // Cette opération insère simultanément dans 'utilisateur' et 'inspecteur'
            $entityManager->flush();

            // Connexion automatique et redirection vers 'app_inspector'
            return $security->login($user, AppAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
