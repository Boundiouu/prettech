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
        return new Response('PrêtTech');
    }

    #[Route('/materiels', name: 'materiel_index')]
    public function liste(): Response
    {
        return new Response('Matériels');
    }
}
