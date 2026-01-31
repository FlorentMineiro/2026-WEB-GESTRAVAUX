<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /**
     * Affiche le formulaire de connexion et gère l'authentification.
     *
     * Cette méthode affiche la page de connexion pour les utilisateurs.
     * Si l'utilisateur est déjà connecté, il est redirigé vers sa page cible.
     * En cas d'échec de connexion, l'erreur est affichée sur le formulaire.
     *
     * @param AuthenticationUtils $authenticationUtils Service pour récupérer les erreurs d'authentification
     * @return Response La page de connexion avec le formulaire
     */
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_inspector'); // On redirige vers la page des chantiers
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    /**
     * Gère la déconnexion de l'utilisateur.
     *
     * Cette méthode est interceptée par le firewall de Symfony et ne sera jamais exécutée.
     * La déconnexion est gérée automatiquement par la configuration de sécurité.
     *
     * @return void
     * @throws \LogicException Toujours, car cette méthode ne doit jamais être appelée
     */
    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
