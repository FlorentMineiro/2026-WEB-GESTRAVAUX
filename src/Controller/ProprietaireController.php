<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Repository\AvancementChantierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Préfixe de route + restriction globale au rôle propriétaire sur tout le controller
#[Route('/proprietaire')]
#[IsGranted('ROLE_PROPRIETAIRE')]
final class ProprietaireController extends AbstractController
{
    #[Route('/mes-chantiers', name: 'app_proprietaire_mes_chantiers')]
    public function mesChantiers(AvancementChantierRepository $repo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        // getProprietaire() suit la relation OneToOne Utilisateur → Proprietaire
        $proprietaire = $user->getProprietaire();

        // createAccessDeniedException → erreur 403
        // Cas d'accès totalement illégitime : l'utilisateur n'a pas de profil propriétaire
        if (!$proprietaire) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // getChantiers() → Collection Doctrine via relation OneToMany Proprietaire → Chantier
        $chantiers = $proprietaire->getChantiers();
        $chantiersAvecAvancement = [];

        // Construction d'un tableau associatif chantier + son dernier avancement
        // Permet d'envoyer les deux informations ensemble à Twig
        foreach ($chantiers as $chantier) {
            $avancementActuel = $repo->findLatestByChantier($chantier);
            $chantiersAvecAvancement[] = [
                'chantier' => $chantier,
                'avancement' => $avancementActuel, // peut être null si pas encore d'avancement
            ];
        }

        return $this->render('proprietaire/mes_chantiers.html.twig', [
            'chantiersAvecAvancement' => $chantiersAvecAvancement,
        ]);
    }

    #[Route('/chantier/{chantier}/details', name: 'app_proprietaire_chantier_detail')]
    public function detailChantier(Chantier $chantier, AvancementChantierRepository $repo): Response
    {
        $user = $this->getUser();
        $proprietaire = $user->getProprietaire();

        // Double vérification de sécurité :
        // 1. Le profil propriétaire existe
        // 2. Ce chantier appartient bien à CE propriétaire — pas à un autre
        // createAccessDeniedException → 403, accès interdit par nature
        if (!$proprietaire || $chantier->getProprietaire() !== $proprietaire) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $avancementActuel = $repo->findLatestByChantier($chantier);

        return $this->render('proprietaire/detail_chantier.html.twig', [
            'chantier' => $chantier,
            'avancementActuel' => $avancementActuel,
        ]);
    }
}
