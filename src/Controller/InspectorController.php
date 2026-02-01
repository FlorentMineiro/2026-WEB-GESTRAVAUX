<?php

namespace App\Controller;

use App\Repository\ChantierRepository;
use App\Repository\InspecteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InspectorController extends AbstractController
{
    /**
     * Affiche la liste des chantiers pour l'inspecteur connecté
     */
    #[Route('/inspector', name: 'app_inspector')]
    public function indexInspcteur(ChantierRepository $chantierRepo, InspecteurRepository $inspecteurRepo): Response
    {
        // 1. Récupération de l'utilisateur (connexion)
        $user = $this->getUser();

        // 2. Pont par email pour trouver le profil Inspecteur
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        if (!$inspecteur) {
            throw $this->createNotFoundException('Profil inspecteur introuvable.');
        }

        // 3. Récupération de la liste des chantiers

        $chantiers = $chantierRepo->findBy(['inspecteur' => $inspecteur]);


        return $this->render('inspector/inspector.html.twig', [
            'chantiers' => $chantiers,
            'inspecteur' => $inspecteur
        ]);

    }

    /**
     * Affiche les détails d'un chantier spécifique
     */
    #[Route('/inspector/chantier/{id}', name: 'app_inspector_details')]
    public function details(int $id, ChantierRepository $chantierRepo, InspecteurRepository $inspecteurRepo): Response
    {
        $user = $this->getUser();
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        // --- LA CORRECTION EST ICI ---
        // On utilise 'id_chantier' car Doctrine cherche le nom de la variable PHP
        $chantier = $chantierRepo->findOneBy([
            'id_chantier' => $id, // On utilise l'underscore ici
            'inspecteur' => $inspecteur
        ]);

        if (!$chantier) {
            throw $this->createNotFoundException('Ce chantier n\'existe pas ou ne vous est pas assigné.');
        }

        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
        ]);
    }
}
