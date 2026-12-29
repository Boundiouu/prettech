<?php

namespace App\Controller;

use App\Entity\{Categorie, Materiel};
use App\Repository\{MaterielRepository, EmpruntRepository};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

final class ParcController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('materiel_index');
    }

    #[Route('/materiels', name: 'materiel_index')]
    public function liste(Request $request, MaterielRepository $parc, EntityManagerInterface $em): Response
    {
        // Les filtres viennent de la chaîne de requête GET, ce qui permet de partager une recherche.
        $q = $request->query;
        return $this->render('liste.html.twig', [
            'materiels' => $parc->chercher((int) $q->getString('categorie'), $q->getString('etat'), trim($q->getString('q'))),
            'categories' => $em->getRepository(Categorie::class)->findBy([], ['libelle' => 'ASC']),
            'etats' => Materiel::ETATS,
        ]);
    }

    // La contrainte numérique évite de confondre un identifiant et la route de création.
    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function fiche(Materiel $m): Response
    {
        return $this->render('fiche.html.twig', ['m' => $m]);
    }

    #[Route('/emprunts/retards', name: 'retards')]
    public function retards(EmpruntRepository $prets): Response
    {
        return $this->render('prets.html.twig', ['titre' => 'Retards', 'prets' => $prets->retards()]);
    }
}
