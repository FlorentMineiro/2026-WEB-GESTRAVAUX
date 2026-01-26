<?php

namespace App\Controller;

// C'EST CETTE LIGNE QU'IL TE MANQUE :
use App\Repository\ChantierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
// Pour Symfony 6.2, 6.3, 6.4 et 7.0+
use Symfony\Component\Routing\Attribute\Route;

class InspectorController extends AbstractController
{
    #[Route('/inspector', name: 'app_inspector')]
    public function indexInspcteur(ChantierRepository $repository): Response
    {
        // Maintenant Symfony saura quoi injecter dans $repository
        $chantiers = $repository->findAll();

        return $this->render('inspector/index.html.twig', [
            'chantiers' => $chantiers,
        ]);
    }
}
