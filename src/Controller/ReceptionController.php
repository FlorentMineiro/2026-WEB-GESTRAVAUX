<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Entity\ReceptionChantier;
use App\Entity\Reserve;
use App\Form\ReserveType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Toutes les routes de réception sont réservées aux inspecteurs
#[Route('/reception')]
#[IsGranted('ROLE_INSPECTOR')]
final class ReceptionController extends AbstractController
{
    // Crée une nouvelle réception pour un chantier donné
    #[Route('/chantier/{chantier}/creer', name: 'app_reception_creer')]
    public function creer(Chantier $chantier, EntityManagerInterface $em): Response
    {
        // getInspecteur() suit la relation OneToOne Utilisateur → Inspecteur
        $inspecteur = $this->getUser()->getInspecteur();

        // Vérifie que ce chantier appartient bien à l'inspecteur connecté
        // createAccessDeniedException → 403, violation de sécurité franche
        if ($chantier->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // Instanciation et hydratation de la réception
        $reception = new ReceptionChantier();
        $reception->setChantier($chantier);
        $reception->setInspecteur($inspecteur);
        $reception->setStatut('En attente'); // statut initial par défaut

        $em->persist($reception);
        $em->flush(); // INSERT SQL — génère l'idReception nécessaire pour la redirection

        $this->addFlash('success', 'Réception créée. Commencez à ajouter des réserves.');
        // Redirection immédiate vers la page de détail de la réception créée
        return $this->redirectToRoute('app_reception_detail', ['reception' => $reception->getIdReception()]);
    }

    // Affiche le détail d'une réception et permet d'ajouter des réserves
    #[Route('/{reception}', name: 'app_reception_detail')]
    public function detail(ReceptionChantier $reception, Request $request, EntityManagerInterface $em): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        // Sécurité : vérifie que cette réception appartient à l'inspecteur connecté
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // Formulaire d'ajout de réserve — lié à l'entité Reserve
        // Champs : titre, description, gravite (Mineure/Moyenne/Grave)
        $reserve = new Reserve();
        $form = $this->createForm(ReserveType::class, $reserve);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Lie la réserve à la réception — relation ManyToOne
            $reserve->setReception($reception);
            $em->persist($reserve);
            $em->flush();

            $this->addFlash('success', 'Réserve ajoutée !');
            // POST-Redirect-GET : évite la double soumission si l'utilisateur recharge la page
            return $this->redirectToRoute('app_reception_detail', ['reception' => $reception->getIdReception()]);
        }

        return $this->render('reception/detail.html.twig', [
            'reception' => $reception,
            'form' => $form->createView(),
        ]);
    }

    // Valide la réception avec signature et observations — uniquement accessible en POST
    #[Route('/{reception}/valider', name: 'app_reception_valider', methods: ['POST'])]
    public function valider(ReceptionChantier $reception, Request $request, EntityManagerInterface $em): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // Récupération des données brutes de la requête POST — pas via un FormType
        // La signature est envoyée en base64 depuis le canvas JavaScript côté client
        $signature = $request->request->get('signature');
        $observations = $request->request->get('observations');

        if ($signature) {
            // Stocke la signature dessinée en base64 directement en base
            $reception->setSignatureBase64($signature);
        }

        $reception->setObservations($observations);
        $reception->setStatut('Validée');
        $reception->setValidationDate(new \DateTime()); // horodatage de la validation

        // Pas de persist() nécessaire — $reception est déjà suivi par Doctrine (objet managé)
        $em->flush(); // UPDATE SQL

        $this->addFlash('success', 'Réception validée et PV généré !');
        return $this->redirectToRoute('app_reception_pv', ['reception' => $reception->getIdReception()]);
    }

    // Affiche le procès-verbal de réception — lecture seule
    #[Route('/{reception}/pv', name: 'app_reception_pv')]
    public function pv(ReceptionChantier $reception): Response
    {
        $inspecteur = $this->getUser()->getInspecteur();
        // Vérifie que l'inspecteur connecté est bien celui qui a créé cette réception
        if ($reception->getInspecteur() !== $inspecteur) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // Pas de logique métier ici — simple rendu du PV
        return $this->render('reception/pv.html.twig', [
            'reception' => $reception,
        ]);
    }
}
