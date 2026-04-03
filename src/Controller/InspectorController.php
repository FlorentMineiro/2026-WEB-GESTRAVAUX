<?php

namespace App\Controller;

use App\Entity\Documents;
use App\Entity\Message;
use App\Form\DocumentType;
use App\Form\MessageType;
use App\Repository\ChantierRepository;
use App\Repository\InspecteurRepository;
use App\Repository\MessageRepository;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class InspectorController extends AbstractController
{
    public function __construct(
        private NotificationService $notificationService
    ) {}
    #[Route('/inspector', name: 'app_inspector')]
    public function indexInspcteur(ChantierRepository $chantierRepo, InspecteurRepository $inspecteurRepo): Response
    {
        $user = $this->getUser();
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        if (!$inspecteur) {
            throw $this->createNotFoundException('Profil inspecteur introuvable.');
        }

        $chantiers = $chantierRepo->findBy(['inspecteur' => $inspecteur]);

        return $this->render('inspector/inspector.html.twig', [
            'chantiers' => $chantiers,
            'inspecteur' => $inspecteur
        ]);
    }

    #[Route('/inspector/chantier/{id}', name: 'app_inspector_details')]
    public function details(int $id, Request $request, ChantierRepository $chantierRepo, InspecteurRepository $inspecteurRepo, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $user = $this->getUser();
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);
        $chantier = $chantierRepo->find($id);

        if (!$chantier || $chantier->getInspecteur() !== $inspecteur) {
            throw $this->createNotFoundException('Accès refusé.');
        }

        $document = new Documents();
        $form = $this->createForm(DocumentType::class, $document);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $fichier = $form->get('fichier')->getData();
            if ($fichier) {
                $originalFilename = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);

                // On récupère l'extension. Si Fileinfo bug, on met 'bin' par défaut.
                $extension = $fichier->guessExtension() ?? $fichier->getClientOriginalExtension();
                $newFilename = $safeFilename.'-'.uniqid().'.'.$extension;

                try {
                    // Déplacement du fichier dans public/uploads/documents
                    $fichier->move(
                        $this->getParameter('kernel.project_dir') . '/public/uploads/documents',
                        $newFilename
                    );

                    $document->setNomFichier($form->get('nomFichier')->getData());
                    $document->setCheminStockage($newFilename);
                    $document->setTypeFichier($extension);
                    $document->setDateUpload(new \DateTime());
                    $document->setInspecteur($inspecteur);

                    $em->persist($document);

                    $document->setChantier($chantier);

                    $em->flush();

                    $this->addFlash('success', 'Document ajouté avec succès !');

                    // Redirection : Turbo adore ça après un POST réussi (Code 303/302)
                    return $this->redirectToRoute('app_inspector_details', ['id' => $id]);

                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
                }
            }
        }

        // --- GESTION DE LA RÉPONSE POUR TURBO ---
        // Si le formulaire est soumis mais INVALIDE, on doit renvoyer un code 422.
        // Sinon, on renvoie un code 200 classique.
        $status = ($form->isSubmitted() && !$form->isValid()) ? 422 : 200;

        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ], new Response(null, $status));
    }
    #[Route('/inspector/document/{id}/delete', name: 'app_inspector_document_delete', methods: ['POST'])]
    public function deleteDocument(int $id, Documents $document, EntityManagerInterface $em, Request $request): Response
    {
        // Sécurité : On vérifie le jeton CSRF pour éviter les suppressions accidentelles ou malveillantes
        if ($this->isCsrfTokenValid('delete'.$document->getIdDocuments(), $request->request->get('_token'))) {

            // 1. Récupérer le chemin du fichier
            $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/documents/' . $document->getCheminStockage();

            // 2. Supprimer le fichier physique du serveur s'il existe
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 3. Supprimer l'entrée de la base de données
            $chantierId = $document->getChantier()->getIdChantier();
            $em->remove($document);
            $em->flush();

            $this->addFlash('success', 'Document supprimé avec succès !');

            return $this->redirectToRoute('app_inspector_details', ['id' => $chantierId]);
        }

        $this->addFlash('danger', 'Jeton de sécurité invalide.');
        return $this->redirectToRoute('app_inspector');
    }
    // Dans src/Controller/InspectorController.php

    #[Route('/inspector/chantier/{id}/observations', name: 'app_inspector_save_observations', methods: ['POST'])]
    public function saveObservations(
        int $id,
        Request $request,
        ChantierRepository $chantierRepo,
        EntityManagerInterface $em
    ): Response {
        $chantier = $chantierRepo->find($id);

        if (!$chantier) {
            throw $this->createNotFoundException('Chantier introuvable.');
        }

        // Récupération des données du formulaire adaptatif
        $structuredObs = $request->request->all('obs');
        $conclusion = $request->request->get('observations_generales');

        // Construction du rapport textuel
        $finalText = "CONCLUSION GÉNÉRALE :\n" . $conclusion . "\n\n";

        if (!empty($structuredObs)) {
            $finalText .= "DÉTAILS PAR CATÉGORIE :\n";
            foreach ($structuredObs as $categorie => $data) {
                $finalText .= "- [" . strtoupper($categorie) . "] : ";
                // On vérifie si une alerte a été cochée
                $hasAlert = isset($data['conforme']) || isset($data['fuite']);
                $finalText .= $hasAlert ? "ALERTE DÉTECTÉE. " : "RAS. ";

                if (!empty($data['details'])) {
                    $finalText .= $data['details'];
                }
                $finalText .= "\n";
            }
        }

        // Sauvegarde en base de données
        $chantier->setObservations($finalText);
        $em->flush();

        $this->addFlash('success', 'Le rapport d\'inspection a été enregistré avec succès.');

        // Redirection vers la page de détails (vérifie que le nom de la route est bien 'app_inspector_details')
        return $this->redirectToRoute('app_inspector_details', ['id' => $id]);
    }

    // ===== MESSAGERIE =====

    #[Route('/inspector/messagerie', name: 'app_inspector_messagerie')]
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

        return $this->render('inspector/messagerie.html.twig', [
            'conversations' => $conversations,
        ]);
    }

    #[Route('/inspector/messagerie/chantier/{id}', name: 'app_inspector_messagerie_conversation')]
    public function conversationInspecteur(
        int $id,
        Request $request,
        ChantierRepository $chantierRepo,
        MessageRepository $messageRepo,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $chantier = $chantierRepo->find($id);

        if (!$chantier) {
            throw $this->createNotFoundException('Chantier introuvable.');
        }

        // Trouver l'entrepreneur interlocuteur
        $entrepreneurUser = null;
        foreach ($chantier->getDevisEntrepreneurs() as $devis) {
            $eu = $devis->getEntrepreneur()->getUtilisateur();
            if ($eu) { $entrepreneurUser = $eu; break; }
        }

        if (!$entrepreneurUser) {
            $existingMessages = $messageRepo->findConversationsForUser($user);
            foreach ($existingMessages as $msg) {
                if ($msg->getChantier()->getIdChantier() === $id) {
                    $entrepreneurUser = ($msg->getExpediteur() === $user) ? $msg->getDestinataire() : $msg->getExpediteur();
                    break;
                }
            }
        }

        if (!$entrepreneurUser) {
            throw $this->createNotFoundException('Aucun entrepreneur associé à ce chantier.');
        }

        // Marquer les messages reçus comme lus
        $messages = $messageRepo->findConversation($user, $entrepreneurUser, $chantier);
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
            $newMessage->setDestinataire($entrepreneurUser);
            $newMessage->setChantier($chantier);
            $newMessage->setDateEnvoi(new \DateTime());
            $em->persist($newMessage);
            $em->flush();

            $this->notificationService->notifierNouveauMessage(
                $entrepreneurUser->getEmail(),
                $user->getEmail(),
                $chantier->getIdChantier()
            );

            return $this->redirectToRoute('app_inspector_messagerie_conversation', ['id' => $id]);
        }

        return $this->render('inspector/conversation.html.twig', [
            'chantier' => $chantier,
            'messages' => $messages,
            'form' => $form->createView(),
            'interlocuteur' => $entrepreneurUser,
        ]);
    }
}
