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

        // 1. On récupère le chantier
        $chantier = $chantierRepo->find($id);

        if (!$chantier || $chantier->getInspecteur() !== $inspecteur) {
            throw $this->createNotFoundException('Ce chantier n\'existe pas ou ne vous est pas assigné.');
        }

        // 2. On prépare le formulaire
        $document = new Documents();
        $form = $this->createForm(DocumentType::class, $document);
        $form->handleRequest($request);

        // 3. LE BLOC QUI ENREGISTRE (On le rallume !)
        if ($form->isSubmitted() && $form->isValid()) {
            $fichier = $form->get('fichier')->getData();

            if ($fichier) {
                $originalFilename = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$fichier->guessExtension();

                try {
                    // On déplace le fichier physiquement
                    $fichier->move(
                        $this->getParameter('kernel.project_dir') . '/public/uploads/documents',
                        $newFilename
                    );

                    // On remplit l'objet Document
                    $document->setNomFichier($form->get('nomFichier')->getData());
                    $document->setCheminStockage($newFilename);
                    $document->setTypeFichier($fichier->guessExtension());
                    $document->setDateUpload(new \DateTime());
                    $document->setInspecteur($inspecteur); // On lie l'inspecteur

                    $em->persist($document);

                    // ON LIE LE DOCUMENT AU CHANTIER (C'est ça qui manquait !)
                    $chantier->setDocuments($document);

                    // On envoie tout en base de données
                    $em->flush();

                    $this->addFlash('success', 'Génial ! Le document est bien enregistré.');

                    // On recharge la page pour voir le changement
                    return $this->redirectToRoute('app_inspector_details', ['id' => $id]);

                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Oups, l\'upload a échoué.');
                }
            }
        }

        return $this->render('inspector/details.html.twig', [
            'chantier' => $chantier,
            'form' => $form->createView(),
        ]);
    }
}
