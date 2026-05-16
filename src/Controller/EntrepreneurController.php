<?php

namespace App\Controller;

use App\Entity\Chantier;
use App\Entity\DevisEntrepreneur;
use App\Entity\Message;
use App\Form\DevisEntrepreneurType;
use App\Form\MessageType;
use App\Repository\MessageRepository;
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
        $qb = $em->createQueryBuilder();
        $qb->select('c')
            ->from(Chantier::class, 'c')
            ->where('c.estTermine = false')
            ->andWhere('NOT EXISTS (SELECT d FROM App\Entity\DevisEntrepreneur d WHERE d.chantier = c AND d.entrepreneur = :entrepreneur)')
            ->setParameter('entrepreneur', $entrepreneur)
            ->orderBy('c.dateCreation', 'DESC');
        $chantiers = $qb->getQuery()->getResult();

        return $this->render('entrepreneur/index.html.twig', [
            'chantiers' => $chantiers,
        ]);
    }
    // Route accessible uniquement aux entrepreneurs — IsGranted au niveau de la classe
    #[Route('/chantier/{chantier}/repondre', name: 'app_entrepreneur_repondre')]
    public function repondre(
        Chantier $chantier,      // ParamConverter Symfony — Doctrine récupère automatiquement le Chantier par son id dans l'URL
        Request $request,         // Contient les données HTTP (GET, POST, fichiers)
        EntityManagerInterface $em // Interface Doctrine pour persister et requêter en base
    ): Response {

        // Récupère le profil Entrepreneur lié à l'utilisateur connecté
        // getUser() retourne l'Utilisateur, getEntrepreneur() suit la relation OneToOne
        $entrepreneur = $this->getUser()->getEntrepreneur();

        // Vérifie si un devis existe déjà pour ce couple chantier/entrepreneur
        // Garantit l'intégrité des données — un seul devis par entrepreneur par chantier
        $existant = $em->getRepository(DevisEntrepreneur::class)->findOneBy([
            'chantier' => $chantier,
            'entrepreneur' => $entrepreneur,
        ]);

        // Si un devis existe déjà — on bloque avant même de créer le formulaire
        // addFlash() stocke un message en session affiché au prochain rendu Twig
        // redirectToRoute() génère une réponse HTTP 302 vers le dashboard
        if ($existant) {
            $this->addFlash('warning', 'Vous avez déjà soumis une réponse à ce chantier.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        // ICI — on ajouterait la vérification de catégorie :
        // Récupérer la catégorie de l'entrepreneur
        // Parcourir les DevisTypePrestation du chantier
        // Vérifier qu'au moins une correspond à la catégorie de l'entrepreneur
        // Si non → addFlash('warning', ...) + redirectToRoute(...)

        // Instanciation d'un nouvel objet DevisEntrepreneur — pas encore en base
        $devis = new DevisEntrepreneur();

        // Hydratation des relations obligatoires avant de passer au formulaire
        // Ces champs ne sont pas dans le formulaire — le controller les remplit lui-même
        $devis->setChantier($chantier);
        $devis->setEntrepreneur($entrepreneur);
        $devis->setInspecteur($chantier->getInspecteur()); // suit la relation ManyToOne Chantier → Inspecteur
        $devis->setDateProposition(new \DateTime());        // date du jour automatique
        $devis->setEstValide(false);                        // en attente de validation par l'inspecteur
        $devis->setEstRefuse(false);

        // Crée le formulaire Symfony lié à l'entité DevisEntrepreneur
        // DevisEntrepreneurType définit les champs : montant, date, fichier PDF
        $form = $this->createForm(DevisEntrepreneurType::class, $devis);

        // Analyse la requête HTTP — si POST, hydrate l'objet $devis avec les données soumises
        $form->handleRequest($request);

        // isSubmitted() → le formulaire a été soumis (POST)
        // isValid() → les contraintes de validation sont respectées (NotBlank, GreaterThan, etc.)
        if ($form->isSubmitted() && $form->isValid()) {

            // persist() signale à Doctrine de suivre cet objet
            // flush() exécute le INSERT SQL en base
            $em->persist($devis);
            $em->flush();

            // Récupération des infos pour les notifications email
            $inspecteurEmail = $chantier->getInspecteur()->getEmailI();
            $entrepreneurNom = $entrepreneur->getNomE();

            // NotificationService — service injecté dans le constructeur
            // Envoie un email à l'inspecteur pour le prévenir d'un nouveau devis
            $this->notificationService->notifierInspecteurNouveauDevis(
                $inspecteurEmail,
                $chantier->getIdChantier(),
                $entrepreneurNom
            );

            // Envoie une confirmation à l'entrepreneur
            $this->notificationService->notifierSoumissionDevis(
                $this->getUser()->getEmail(),
                $chantier->getIdChantier()
            );

            $this->addFlash('success', 'Votre proposition a été transmise avec succès.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        // Rendu du formulaire — si GET (premier affichage) ou POST invalide
        // createView() convertit l'objet Form en objet affichable dans Twig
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
            return $this->render('entrepreneur/devis_type.html.twig', [
                'chantier' => $chantier,
                'devisType' => null,
                'prestations' => [],
            ]);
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
        $refus->setInspecteur($chantier->getInspecteur());
        $refus->setEstRefuse(true);
        $refus->setEstValide(false);
        $refus->setDateProposition(new \DateTime());
        $em->persist($refus);
        $em->flush();

        $this->notificationService->notifierRefusChantier(
            $chantier->getInspecteur()->getEmailI(),
            $chantier->getIdChantier(),
            $entrepreneur->getNomE()
        );
        //addFlash() : avec redirection c'est plus souple — ça informe l'utilisateur avec un message et le redirige. C'est pour les cas où l'utilisateur a le droit d'être là mais tente une action impossible dans son contexte.
        $this->addFlash('success', 'Vous avez refusé ce chantier. L\'inspecteur a été averti.');
        return $this->redirectToRoute('app_entrepreneur_dashboard');
    }

    // ===== MESSAGERIE =====

    #[Route('/messagerie', name: 'app_entrepreneur_messagerie')]
    public function messagerie(MessageRepository $messageRepo): Response
    {
        $user = $this->getUser();
        $allMessages = $messageRepo->findConversationsForUser($user);

        $conversations = [];
        foreach ($allMessages as $msg) {
            $chantierId = $msg->getChantier()->getIdChantier();
            if (!isset($conversations[$chantierId])) {
                $interlocuteur = ($msg->getExpediteur() === $user) ? $msg->getDestinataire() : $msg->getExpediteur();
                $conversations[$chantierId] = [
                    'chantier' => $msg->getChantier(),
                    'interlocuteur' => $interlocuteur,
                    'dernierMessage' => $msg,
                    'nonLus' => 0,
                ];
            }
            if ($msg->getDestinataire() === $user && !$msg->isEstLu()) {
                $conversations[$chantierId]['nonLus']++;
            }
        }

        return $this->render('entrepreneur/messagerie.html.twig', [
            'conversations' => $conversations,
        ]);
    }

    #[Route('/messagerie/chantier/{chantier}', name: 'app_entrepreneur_messagerie_conversation')]
    public function conversation(
        Chantier $chantier,
        Request $request,
        MessageRepository $messageRepo,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $inspecteurUser = $chantier->getInspecteur()->getUtilisateur();

        // ✅ FIX: Si pas de compte, afficher message au lieu de bloquer
        if (!$inspecteurUser) {
            $this->addFlash('warning', 'L\'inspecteur de ce chantier n\'a pas encore de compte. La messagerie n\'est pas disponible.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        $messages = $messageRepo->findConversation($user, $inspecteurUser, $chantier);
        foreach ($messages as $msg) {
            if ($msg->getDestinataire() === $user && !$msg->isEstLu()) {
                $msg->setEstLu(true);
            }
        }
        $em->flush();

        $newMessage = new Message();
        $form = $this->createForm(MessageType::class, $newMessage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newMessage->setExpediteur($user);
            $newMessage->setDestinataire($inspecteurUser);
            $newMessage->setChantier($chantier);
            $newMessage->setDateEnvoi(new \DateTime());
            $em->persist($newMessage);
            $em->flush();

            $this->notificationService->notifierNouveauMessage(
                $inspecteurUser->getEmail(),
                $user->getEmail(),
                $chantier->getIdChantier()
            );

            return $this->redirectToRoute('app_entrepreneur_messagerie_conversation', [
                'chantier' => $chantier->getIdChantier(),
            ]);
        }

        return $this->render('entrepreneur/conversation.html.twig', [
            'chantier' => $chantier,
            'messages' => $messages,
            'form' => $form->createView(),
            'interlocuteur' => $inspecteurUser,
        ]);
    }
}
