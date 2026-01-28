<?php

namespace App\Controller;

use App\Repository\ChantierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InspectorController extends AbstractController
{
    #[Route('/inspector', name: 'app_inspector')]
    public function indexInspcteur(ChantierRepository $repository): Response
    {
        // 1. On récupère l'utilisateur actuellement connecté (Thomas, Sophie, etc.)
        $user = $this->getUser();

        // 2. On filtre : on ne veut QUE les chantiers liés à cet utilisateur
        // Remarque : Vérifie bien dans ton entité Chantier si le champ s'appelle 'inspecteur'
        $chantiers = $repository->findBy(['inspecteur' => $user]);

        return $this->render('inspector/inspector.html.twig', [
            'chantiers' => $chantiers,
        ]);
    }

    #[Route('/inspector/chantier/{id}', name: 'app_inspector_details')]
    public function details(int $id, ChantierRepository $repository): Response
    {
        $user = $this->getUser();

        // On cherche le chantier par son ID ET par l'inspecteur connecté pour la sécurité
        $chantier = $repository->findOneBy([
            'idChantier' => $id, // ou 'id' selon ton entité
            'inspecteur' => $user
        ]);

        // Si le chantier n'existe pas OU n'appartient pas à cet inspecteur
        if (!$chantier) {
            throw $this->createNotFoundException('Ce chantier n\'existe pas ou ne vous est pas assigné.');
        }

        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
        ]);
    }
}
