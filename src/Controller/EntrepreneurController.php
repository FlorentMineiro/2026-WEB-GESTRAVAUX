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
        // ✅ FIX: Exclure les chantiers déjà répondus (devis ou refus)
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

    #[Route('/chantier/{chantier}/repondre', name: 'app_entrepreneur_repondre')]
    public function repondre(
        Chantier $chantier,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        // ✅ FIX: Vérifier que l'entrepreneur n'a pas déjà répondu
        $entrepreneur = $this->getUser()->getEntrepreneur();
        $existant = $em->getRepository(DevisEntrepreneur::class)->findOneBy([
            'chantier' => $chantier,
            'entrepreneur' => $entrepreneur,
        ]);

        if ($existant) {
            $this->addFlash('warning', 'Vous avez déjà soumis une réponse à ce chantier.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        $devis = new DevisEntrepreneur();
        $devis->setChantier($chantier);
        $devis->setEntrepreneur($entrepreneur);
        $devis->setInspecteur($chantier->getInspecteur());
        $devis->setDateProposition(new \DateTime());
        $devis->setEstValide(false);
        $devis->setEstRefuse(false);

        $form = $this->createForm(DevisEntrepreneurType::class, $devis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($devis);
            $em->flush();

            // ✅ FIX: Récupérer l'email de l'inspecteur correctement
            $inspecteurEmail = $chantier->getInspecteur()->getEmailI();
            $entrepreneurNom = $entrepreneur->getNomE();

            // Notifier l'inspecteur
            $this->notificationService->notifierInspecteurNouveauDevis(
                $inspecteurEmail,
                $chantier->getIdChantier(),
                $entrepreneurNom
            );

            // Notifier l'entrepreneur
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
            throw $this->createNotFoundException('Aucun devis type n\'est disponible pour ce chantier.');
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

        // ✅ FIX: Vérifier qu'on n'a pas déjà répondu
        $existant = $em->getRepository(DevisEntrepreneur::class)->findOneBy([
            'chantier' => $chantier,
            'entrepreneur' => $entrepreneur,
        ]);

        if ($existant) {
            $this->addFlash('warning', 'Vous avez déjà répondu à ce chantier.');
            return $this->redirectToRoute('app_entrepreneur_dashboard');
        }

        // Créer un enregistrement de refus
        $refus = new DevisEntrepreneur();
        $refus->setChantier($chantier);
        $refus->setEntrepreneur($entrepreneur);
        $refus->setInspecteur($chantier->getInspecteur());
        $refus->setEstRefuse(true);
        $refus->setEstValide(false);
        $refus->setDateProposition(new \DateTime());
        $em->persist($refus);
        $em->flush();

        // ✅ FIX: Notifier l'inspecteur du refus (cette méthode existe dans NotificationService)
        $this->notificationService->notifierRefusChantier(
            $chantier->getInspecteur()->getEmailI(),
            $chantier->getIdChantier(),
            $entrepreneur->getNomE()
        );

        $this->addFlash('success', 'Vous avez refusé ce chantier. L\'inspecteur a été averti.');
        return $this->redirectToRoute('app_entrepreneur_dashboard');
    }

    // ===== MESSAGERIE =====

    #[Route('/messagerie', name: 'app_entrepreneur_messagerie')]
    public function messagerie(MessageRepository $messageRepo): Response
    {
        $user = $this->getUser();
        $allMessages = $messageRepo->findConversationsForUser($user);

        // ✅ FIX: Grouper par chantier pour lister les conversations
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

        if (!$inspecteurUser) {
            throw $this->createNotFoundException('L\'inspecteur de ce chantier n\'a pas de compte utilisateur.');
        }

        // ✅ FIX: Marquer les messages reçus comme lus
        $messages = $messageRepo->findConversation($user, $inspecteurUser, $chantier);
        foreach ($messages as $msg) {
            if ($msg->getDestinataire() === $user && !$msg->isEstLu()) {
                $msg->setEstLu(true);
            }
        }
        $em->flush();

        // Formulaire d'envoi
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

            // Notification email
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
    // Ajouter cette méthode au EntrepreneurController
// (après la méthode voirDevisType)

    #[Route('/chantier/{chantier}/envoyer-message', name: 'app_entrepreneur_envoyer_message', methods: ['POST'])]
    public function envoyerMessage(
        Chantier $chantier,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $inspecteurUser = $chantier->getInspecteur()->getUtilisateur();

        if (!$inspecteurUser) {
            throw $this->createNotFoundException('L\'inspecteur n\'a pas de compte utilisateur.');
        }

        $message = $request->request->get('message');

        if (!$message || trim($message) === '') {
            $this->addFlash('error', 'Le message ne peut pas être vide.');
            return $this->redirectToRoute('app_entrepreneur_repondre', ['chantier' => $chantier->getIdChantier()]);
        }

        // Créer l'entité Message
        $newMessage = new Message();
        $newMessage->setExpediteur($user);
        $newMessage->setDestinataire($inspecteurUser);
        $newMessage->setChantier($chantier);
        $newMessage->setContenu($message); // Assurez-vous que Message a un champ contenu/texte
        $newMessage->setDateEnvoi(new \DateTime());

        $em->persist($newMessage);
        $em->flush();

        // Notification
        $this->notificationService->notifierNouveauMessage(
            $inspecteurUser->getEmail(),
            $user->getEmail(),
            $chantier->getIdChantier()
        );

        $this->addFlash('success', 'Votre message a été envoyé à l\'inspecteur.');
        return $this->redirectToRoute('app_entrepreneur_repondre', ['chantier' => $chantier->getIdChantier()]);
    }
}
