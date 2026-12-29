<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ParcController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('materiel_index');
    }

    #[Route('/materiels', name: 'materiel_index')]
    public function liste(): Response
    {
        return $this->render('liste.html.twig', ['materiels' => self::PARC]);
    }

    private const PARC = [
        1 => ['id' => 1, 'nom' => 'PC', 'etat' => 'en_service'],
        2 => ['id' => 2, 'nom' => 'Mac', 'etat' => 'en_service'],
        3 => ['id' => 3, 'nom' => 'Caméra', 'etat' => 'en_service'],
        4 => ['id' => 4, 'nom' => 'Projecteur', 'etat' => 'en_reparation'],
        5 => ['id' => 5, 'nom' => 'Kit réseau', 'etat' => 'hors_service'],
    ];

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function fiche(int $id): Response
    {
        return $this->render('fiche.html.twig', ['m' => self::PARC[$id] ?? throw $this->createNotFoundException()]);
    }
}
