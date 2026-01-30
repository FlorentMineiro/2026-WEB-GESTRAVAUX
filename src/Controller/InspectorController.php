<?php

namespace App\Controller;

use App\Repository\ChantierRepository;
use App\Repository\InspecteurRepository; // Importation du repository pour chercher dans la table inspecteur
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
        // 1. On récupère l'utilisateur de connexion (ex: Sophie, ID 2 dans la table utilisateur)
        $user = $this->getUser();

        // 2. On fait le "pont" : On cherche l'inspecteur qui possède le même email que l'utilisateur connecté.
        // On utilise 'emailI' car c'est le nom du champ dans ton entité Inspecteur.php
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        // 3. Sécurité : Si l'email n'existe pas dans la table inspecteur, on affiche une erreur propre
        if (!$inspecteur) {
            throw $this->createNotFoundException('Aucun profil "Inspecteur" n\'est lié à votre compte email : ' . $user->getUserIdentifier());
        }

        // 4. On récupère les chantiers liés à cet inspecteur (qui aura bien l'ID 1 pour Sophie)
        // Symfony va filtrer automatiquement la table chantier via la relation 'inspecteur'
        $chantiers = $chantierRepo->findBy(['inspecteur' => $inspecteur]);

        // 5. On envoie les données à la vue Twig
        return $this->render('inspector/inspector.html.twig', [
            'chantiers' => $chantiers,
            'inspecteur' => $inspecteur // Utile si tu veux afficher "Espace de Sophie Martin"
        ]);
    }

    /**
     * Affiche les détails d'un chantier spécifique
     */
    #[Route('/inspector/chantier/{id}', name: 'app_inspector_details')]
    public function details(int $id, ChantierRepository $chantierRepo, InspecteurRepository $inspecteurRepo): Response
    {
        // 1. Récupération de l'utilisateur connecté
        $user = $this->getUser();

        // 2. On retrouve le profil inspecteur via l'email (même logique que plus haut)
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        // 3. On cherche LE chantier précis par son ID
        // On ajoute 'inspecteur' => $inspecteur pour vérifier que Sophie n'essaie pas de voir un chantier d'un autre
        // Note : Si ton entité Chantier utilise 'id_chantier' au lieu de 'id', change-le ici
        $chantier = $chantierRepo->findOneBy([
            'id' => $id,
            'inspecteur' => $inspecteur
        ]);

        // 4. Si le chantier n'existe pas ou n'appartient pas à Sophie
        if (!$chantier) {
            throw $this->createNotFoundException('Ce chantier n\'existe pas ou ne vous est pas assigné.');
        }

        // 5. Affichage de la page de détails
        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
        ]);
    }
}
