<?php

namespace App\Controller;

use App\Entity\AvancementChantier;
use App\Entity\Chantier;
use App\Entity\PhotoAvancement;
use App\Form\AvancementChantierType;
use App\Form\PhotoAvancementType;
use App\Repository\AvancementChantierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/avancement')]
final class AvancementController extends AbstractController
{
    #[Route('/chantier/{chantier}', name: 'app_avancement_suivi')]
    #[IsGranted('ROLE_ENTREPRENEUR')]
    public function suivi(Chantier $chantier, AvancementChantierRepository $repo): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();
        $avancementActuel = $repo->findLatestByChantier($chantier);

        return $this->render('avancement/suivi.html.twig', [
            'chantier' => $chantier,
            'avancementActuel' => $avancementActuel,
        ]);
    }

    #[Route('/chantier/{chantier}/mettre-a-jour', name: 'app_avancement_update', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ENTREPRENEUR')]
    public function mettreAJour(Chantier $chantier, Request $request, EntityManagerInterface $em): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();

        $avancement = new AvancementChantier();
        $avancement->setChantier($chantier);
        $avancement->setEntrepreneur($entrepreneur);

        $form = $this->createForm(AvancementChantierType::class, $avancement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $avancement->setDateMiseAJour(new \DateTime());
            $em->persist($avancement);
            $em->flush();

            $this->addFlash('success', 'Avancement mis à jour avec succès !');
            return $this->redirectToRoute('app_avancement_suivi', ['chantier' => $chantier->getIdChantier()]);
        }

        return $this->render('avancement/update.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/chantier/{chantier}/ajouter-photo', name: 'app_avancement_photo', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ENTREPRENEUR')]
    public function ajouterPhoto(Chantier $chantier, Request $request, EntityManagerInterface $em, AvancementChantierRepository $repo): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();
        $avancementActuel = $repo->findLatestByChantier($chantier);

        if (!$avancementActuel) {
            $this->addFlash('warning', 'Veuillez d\'abord mettre à jour l\'avancement');
            return $this->redirectToRoute('app_avancement_update', ['chantier' => $chantier->getIdChantier()]);
        }

        $photo = new PhotoAvancement();
        $form = $this->createForm(PhotoAvancementType::class, $photo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photo->setAvancement($avancementActuel);
            $em->persist($photo);
            $em->flush();

            $this->addFlash('success', 'Photo ajoutée avec succès !');
            return $this->redirectToRoute('app_avancement_suivi', ['chantier' => $chantier->getIdChantier()]);
        }

        return $this->render('avancement/photo.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/dashboard', name: 'app_avancement_dashboard')]
    #[IsGranted('ROLE_INSPECTEUR')]
    public function dashboard(AvancementChantierRepository $repo): Response
    {
        $user = $this->getUser();
        $inspecteur = $user->getInspecteur();

        $chantiers = $inspecteur->getChantiers();
        $avancements = [];

        foreach ($chantiers as $chantier) {
            $avancement = $repo->findLatestByChantier($chantier);
            if ($avancement) {
                $avancements[] = $avancement;
            }
        }

        return $this->render('avancement/dashboard_inspecteur.html.twig', [
            'avancements' => $avancements,
        ]);
    }
}
