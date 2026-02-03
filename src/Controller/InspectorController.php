<?php

namespace App\Controller;

use App\Entity\Documents;
use App\Form\DocumentType;
use App\Repository\ChantierRepository;
use App\Repository\InspecteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class InspectorController extends AbstractController
{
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

        // --- ON ENLÈVE LE DD() ICI POUR QUE ÇA ENREGISTRE ---
        if ($form->isSubmitted() && $form->isValid()) {
            $fichier = $form->get('fichier')->getData();
            if ($fichier) {
                $originalFilename = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$fichier->guessExtension();

                try {
                    $fichier->move($this->getParameter('kernel.project_dir') . '/public/uploads/documents', $newFilename);

                    // On remplit l'entité Document
                    $document->setNomFichier($form->get('nomFichier')->getData());
                    $document->setCheminStockage($newFilename);
                    $document->setTypeFichier($fichier->guessExtension());
                    $document->setDateUpload(new \DateTime());
                    $document->setInspecteur($inspecteur);

                    $em->persist($document);

                    // TRÈS IMPORTANT : On lie le chantier à ce nouveau document
                    // Cela remplacera le lien vers "En attente"
                    $chantier->setDocuments($document);

                    $em->flush();
                    $this->addFlash('success', 'Document ajouté !');
                    return $this->redirectToRoute('app_inspector_details', ['id' => $id]);
                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Erreur d\'upload.');
                }
            }
        }

        // À la toute fin de la méthode details()
        // Dans InspectorController.php, à la toute fin de la fonction details()
        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ], new Response(null, $form->isSubmitted() && !$form->isValid() ? 422 : 200));
    }
}
