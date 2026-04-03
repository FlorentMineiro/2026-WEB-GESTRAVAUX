<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Repository\AvancementChantierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/proprietaire')]
#[IsGranted('ROLE_PROPRIETAIRE')]
final class ProprietaireController extends AbstractController
{
    #[Route('/mes-chantiers', name: 'app_proprietaire_mes_chantiers')]
    public function mesChantiers(AvancementChantierRepository $repo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $proprietaire = $user->getProprietaire();

        if (!$proprietaire) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $chantiers = $proprietaire->getChantiers();
        $chantiersAvecAvancement = [];

        foreach ($chantiers as $chantier) {
            $avancementActuel = $repo->findLatestByChantier($chantier);
            $chantiersAvecAvancement[] = [
                'chantier' => $chantier,
                'avancement' => $avancementActuel,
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
