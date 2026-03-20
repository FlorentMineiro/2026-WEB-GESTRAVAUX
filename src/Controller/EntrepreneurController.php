<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Entity\DevisEntrepreneur;
use App\Form\DevisEntrepreneurType;
use App\Repository\ChantierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/entrepreneur')]
#[IsGranted('ROLE_ENTREPRENEUR')] // Protection de tout l'espace entrepreneur
final class EntrepreneurController extends AbstractController
{
    /**
     * Dashboard : Liste des chantiers disponibles
     */
    #[Route('/', name: 'app_entrepreneur_dashboard')]
    public function index(ChantierRepository $chantierRepository): Response
    {
        // On récupère tous les chantiers non terminés
        $chantiers = $chantierRepository->findBy(['estTermine' => false]);

        return $this->render('entrepreneur/index.html.twig', [
            'chantiers' => $chantiers,
        ]);
    }

    /**
     * Consultation et Soumission de devis
     */
    #[Route('/chantier/{id_chantier}/repondre', name: 'app_entrepreneur_repondre')]
    public function repondre(
        Chantier $chantier,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        // 1. On prépare la nouvelle proposition
        $devis = new DevisEntrepreneur();

        // 2. Hydratation automatique des données de contexte
        $devis->setChantier($chantier);
        $devis->setEntrepreneur($this->getUser()); // L'entrepreneur connecté
        $devis->setInspecteur($chantier->getInspecteur());
        $devis->setDateProposition(new \DateTime()); // Date du jour
        $devis->setEstValide(false); // En attente de validation par le gestionnaire

        // 3. Gestion du formulaire (Prix, Date début, PDF)
        $form = $this->createForm(DevisEntrepreneurType::class, $devis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($devis);
            $em->flush();

            $this->addFlash('success', 'Votre proposition a été transmise avec succès.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        return $this->render('entrepreneur/repondre.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }
}
