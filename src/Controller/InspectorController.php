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
    public function details(
        int $id,
        Request $request,
        ChantierRepository $chantierRepo,
        InspecteurRepository $inspecteurRepo,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $user = $this->getUser();
        $inspecteur = $inspecteurRepo->findOneBy(['emailI' => $user->getUserIdentifier()]);

        // --- MÉTHODE LA PLUS SÛRE ---
        // find($id) cherche la clé primaire peu importe son nom
        $chantier = $chantierRepo->find($id);

        if (!$chantier || $chantier->getInspecteur() !== $inspecteur) {
            throw $this->createNotFoundException('Ce chantier n\'existe pas ou ne vous est pas assigné.');
        }

        $document = new Documents();
        $form = $this->createForm(DocumentType::class, $document);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $fichier = $form->get('fichier')->getData();

            if ($fichier) {
                $originalFilename = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$fichier->guessExtension();

                try {
                    $fichier->move(
                        $this->getParameter('kernel.project_dir') . '/public/uploads/documents',
                        $newFilename
                    );

                    // --- AJUSTEMENT SELON TON ENTITÉ ---
                    $document->setNomFichier($form->get('nomFichier')->getData());
                    $document->setCheminStockage($newFilename); // "Stockage" avec un k
                    $document->setTypeFichier($fichier->guessExtension());
                    $document->setDateUpload(new \DateTime());
                    $document->setInspecteur($inspecteur); // On lie l'inspecteur automatiquement

                    $em->persist($document);
                    $chantier->setDocuments($document);
                    $em->flush();

                    $this->addFlash('success', 'Document ajouté avec succès !');
                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Erreur lors de l\'upload du fichier.');
                }

                return $this->redirectToRoute('app_inspector_details', ['id' => $id]);
            }
        }

        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }
}
