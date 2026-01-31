<?php

// src/Controller/MainController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    /**
     * Affiche la page d'accueil du portail de gestion des travaux.
     * 
     * Cette page présente les différents rôles disponibles dans l'application
     * (Inspecteur, Propriétaire, Entrepreneur, etc.) et permet à l'utilisateur
     * de choisir son profil d'accès.
     * 
     * @return Response La page d'accueil avec les choix de rôles
     */
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Cette route affiche le portail avec les 4 choix (Inspecteur, etc.)
        return $this->render('home/index.html.twig');
    }
}
