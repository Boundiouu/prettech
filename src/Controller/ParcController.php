<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\Materiel;
use Doctrine\ORM\EntityManagerInterface;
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
    public function liste(EntityManagerInterface $em): Response
    {
        return $this->render('liste.html.twig', ['materiels' => $em->getRepository(Materiel::class)->findAll()]);
    }


    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function fiche(Materiel $m): Response
    {
        return $this->render('fiche.html.twig', ['m' => $m]);
    }
}
