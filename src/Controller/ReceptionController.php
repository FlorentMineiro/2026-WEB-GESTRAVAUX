<?php

namespace App\Controller;

use App\Entity\ReceptionChantier;
use App\Entity\Reserve;
use App\Entity\Chantier;
use App\Form\ReserveType;
use App\Repository\ReceptionChantierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reception')]
#[IsGranted('ROLE_INSPECTEUR')]
final class ReceptionController extends AbstractController
{
    #[Route('/chantier/{chantier}/creer', name: 'app_reception_creer')]
    public function creer(Chantier $chantier, EntityManagerInterface $em): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();

        if ($chantier->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $reception = new ReceptionChantier();
        $reception->setChantier($chantier);
        $reception->setInspecteur($inspecteur);
        $reception->setStatut('En attente');

        $em->persist($reception);
        $em->flush();

        $this->addFlash('success', 'Réception créée. Commencez à ajouter des réserves.');
        return $this->redirectToRoute('app_reception_detail', ['reception' => $reception->getIdReception()]);
    }

    #[Route('/{reception}', name: 'app_reception_detail')]
    public function detail(ReceptionChantier $reception, Request $request, EntityManagerInterface $em): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $reserve = new Reserve();
        $form = $this->createForm(ReserveType::class, $reserve);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $reserve->setReception($reception);
            $em->persist($reserve);
            $em->flush();

            $this->addFlash('success', 'Réserve ajoutée !');
            return $this->redirectToRoute('app_reception_detail', ['reception' => $reception->getIdReception()]);
        }

        return $this->render('reception/detail.html.twig', [
            'reception' => $reception,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{reception}/valider', name: 'app_reception_valider', methods: ['POST'])]
    public function valider(ReceptionChantier $reception, Request $request, EntityManagerInterface $em): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $signature = $request->request->get('signature');
        $observations = $request->request->get('observations');

        if ($signature) {
            $reception->setSignatureBase64($signature);
        }

        $reception->setObservations($observations);
        $reception->setStatut('Validée');
        $reception->setValidationDate(new \DateTime());

        $em->flush();

        $this->addFlash('success', 'Réception validée et PV généré !');
        return $this->redirectToRoute('app_reception_pv', ['reception' => $reception->getIdReception()]);
    }

    #[Route('/{reception}/pv', name: 'app_reception_pv')]
    public function pv(ReceptionChantier $reception): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        return $this->render('reception/pv.html.twig', [
            'reception' => $reception,
        ]);
    }
}
