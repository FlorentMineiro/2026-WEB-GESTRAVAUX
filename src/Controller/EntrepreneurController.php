<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Entity\DevisEntrepreneur;
use App\Form\DevisEntrepreneurType;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/entrepreneur')]
#[IsGranted('ROLE_ENTREPRENEUR')]
final class EntrepreneurController extends AbstractController
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    #[Route('/', name: 'app_entrepreneur_dashboard')]
    public function index(EntityManagerInterface $em): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();
        // Exclure les chantiers déjà répondus (devis ou refus)
        $qb = $em->createQueryBuilder();
        $qb->select('c')
            ->from(Chantier::class, 'c')
            ->where('c.estTermine = false')
            ->andWhere('NOT EXISTS (SELECT d FROM App\Entity\DevisEntrepreneur d WHERE d.chantier = c AND d.entrepreneur = :entrepreneur)')
            ->setParameter('entrepreneur', $entrepreneur);
        $chantiers = $qb->getQuery()->getResult();

        return $this->render('entrepreneur/index.html.twig', [
            'chantiers' => $chantiers,
        ]);
    }

    #[Route('/chantier/{chantier}/repondre', name: 'app_entrepreneur_repondre')]
    public function repondre(
        Chantier $chantier,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $devis = new DevisEntrepreneur();
        $devis->setChantier($chantier);
        $devis->setEntrepreneur($this->getUser()->getEntrepreneur());
        $devis->setInspecteur($chantier->getInspecteur());
        $devis->setDateProposition(new \DateTime());
        $devis->setEstValide(false);

        $form = $this->createForm(DevisEntrepreneurType::class, $devis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($devis);
            $em->flush();

            $this->notificationService->notifierSoumissionDevis(
                $this->getUser()->getEmail(),
                $chantier->getIdChantier()
            );

            $this->addFlash('success', 'Votre proposition a été transmise avec succès.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        return $this->render('entrepreneur/repondre.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/chantier/{chantier}/devis-type', name: 'app_entrepreneur_devis_type')]
    public function voirDevisType(Chantier $chantier): Response
    {
        $devisType = $chantier->getDevisType();
        if (!$devisType) {
            throw $this->createNotFoundException('Aucun devis type pour ce chantier.');
        }
        return $this->render('entrepreneur/devis_type.html.twig', [
            'chantier' => $chantier,
            'devisType' => $devisType,
            'prestations' => $devisType->getDevisTypePrestations(),
        ]);
    }

    #[Route('/mes-propositions', name: 'app_entrepreneur_mes_propositions')]
    public function mesPropositions(EntityManagerInterface $em): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();
        $devis = $em->getRepository(DevisEntrepreneur::class)->findBy(
            ['entrepreneur' => $entrepreneur],
            ['date_proposition' => 'DESC']
        );
        return $this->render('entrepreneur/mes_propositions.html.twig', [
            'devis' => $devis,
        ]);
    }

    #[Route('/chantier/{chantier}/refuser', name: 'app_entrepreneur_refuser')]
    public function refuserChantier(Chantier $chantier, EntityManagerInterface $em): Response
    {
        $entrepreneur = $this->getUser()->getEntrepreneur();
        $existant = $em->getRepository(DevisEntrepreneur::class)->findOneBy([
            'chantier' => $chantier,
            'entrepreneur' => $entrepreneur,
        ]);
        if ($existant) {
            $this->addFlash('warning', 'Vous avez déjà répondu à ce chantier.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }
        $refus = new DevisEntrepreneur();
        $refus->setChantier($chantier);
        $refus->setEntrepreneur($entrepreneur);
        $refus->setInspecteur($chantier->getInspecteur()); // ← LIGNE AJOUTÉE
        $refus->setEstRefuse(true);
        $refus->setEstValide(false);
        $refus->setDateProposition(new \DateTime());
        $em->persist($refus);
        $em->flush();

        $this->addFlash('success', 'Vous avez refusé ce chantier.');
        return $this->redirectToRoute('app_entrepreneur_dashboard');
    }
}
