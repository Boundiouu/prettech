<?php

namespace App\Controller;

use App\Entity\{Categorie, Emprunt, Emprunteur, Etiquette, Materiel};
use App\Form\MaterielType;
use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Exception\{ForeignKeyConstraintViolationException, UniqueConstraintViolationException};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\{DateType, EmailType, TextType};
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

final class GestionController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    #[Route('/materiels/nouveau', name: 'materiel_new', methods: ['GET', 'POST'])]
    #[Route('/materiels/{id}/modifier', name: 'materiel_edit', methods: ['GET', 'POST'])]
    public function materiel(Request $request, ?Materiel $materiel = null): Response
    {
        if (!$materiel && $request->attributes->has('id')) {
            throw $this->createNotFoundException();
        }
        $titre = $materiel ? 'Modifier le matériel' : 'Ajouter un matériel';
        // Les deux routes partagent ce formulaire. En modification, Doctrine a déjà chargé le matériel.
        $materiel ??= new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel)->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // persist enregistre le nouvel objet auprès de Doctrine. flush écrit les changements en base.
            $this->em->persist($materiel);
            $this->em->flush();
            $this->addFlash('success', 'Matériel enregistré.');
            return $this->redirectToRoute('materiel_show', ['id' => $materiel->id]);
        }

        return $this->render('form.html.twig', compact('titre', 'form'));
    }

    #[Route('/materiels/{id}/supprimer', name: 'materiel_delete', methods: ['POST'])]
    public function supprimer(Request $request, Materiel $m): Response
    {
        $this->verifier($request, 'delete'.$m->id);
        // Même les prêts terminés comptent ici, car supprimer le matériel effacerait leur contexte.
        if (!$m->emprunts->isEmpty()) {
            $this->addFlash('danger', 'Suppression impossible. Ce matériel possède un historique d’emprunts.');
        } else {
            try {
                $this->em->remove($m);
                $this->em->flush();
                $this->addFlash('success', 'Matériel supprimé.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Un emprunt vient d’être enregistré. Suppression impossible.');
            }
        }

        return $this->redirectToRoute('materiel_index');
    }

    #[Route('/categories', name: 'categories', methods: ['GET', 'POST'])]
    #[Route('/emprunteurs', name: 'emprunteurs', methods: ['GET', 'POST'])]
    #[Route('/etiquettes', name: 'etiquettes', methods: ['GET', 'POST'])]
    public function annuaire(Request $request): Response
    {
        $route = $request->attributes->get('_route');
        // La route détermine le type à créer et les contraintes que Symfony validera.
        [$titre, $objet] = match ($route) {
            'categories' => ['Catégories', new Categorie()],
            'etiquettes' => ['Étiquettes', new Etiquette()],
            'emprunteurs' => ['Emprunteurs', new Emprunteur()],
        };
        $builder = $this->createFormBuilder($objet);
        if ($objet instanceof Emprunteur) {
            $builder->add('nom', TextType::class)->add('prenom', TextType::class, ['label' => 'Prénom'])
                ->add('email', EmailType::class, ['label' => 'Adresse électronique']);
        } else {
            $builder->add('libelle', TextType::class, ['label' => 'Libellé']);
        }
        // handleRequest recopie les champs envoyés dans l’objet et vérifie le jeton du formulaire.
        $form = $builder->getForm()->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($objet);
            $this->em->flush();
            $this->addFlash('success', 'Ajout enregistré.');
            return $this->redirectToRoute($route);
        }
        $elements = $this->em->getRepository($objet::class)->findAll();

        return $this->render('form.html.twig', compact('titre', 'elements', 'form', 'route'));
    }

    #[Route('/emprunts', name: 'emprunts', methods: ['GET'])]
    public function liste(EmpruntRepository $repo): Response
    {
        return $this->render('prets.html.twig', [
            'titre' => 'Emprunts', 'prets' => $repo->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/emprunts/nouveau', name: 'emprunt_new', methods: ['GET', 'POST'])]
    public function emprunter(Request $request): Response
    {
        $pret = new Emprunt();
        $pret->dateEmprunt = new \DateTimeImmutable('today');
        $date = ['input' => 'datetime_immutable'];
        $form = $this->createFormBuilder($pret)
            ->add('materiel', EntityType::class, [
                'class' => Materiel::class, 'label' => 'Matériel',
                'choice_label' => fn (Materiel $m) => "$m->reference · $m->nom".($m->disponible() ? '' : ' (indisponible)'),
            ])
            ->add('emprunteur', EntityType::class, ['class' => Emprunteur::class, 'choice_label' => 'identite'])
            ->add('dateEmprunt', DateType::class, $date + ['label' => 'Date d’emprunt'])
            ->add('dateRetourPrevue', DateType::class, $date + ['label' => 'Retour prévu'])
            ->getForm()->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On revérifie la disponibilité côté serveur, car la liste affichée peut déjà être périmée.
            if (!$pret->materiel->disponible()) {
                $form->get('materiel')->addError(new FormError('Matériel déjà prêté ou non opérationnel.'));
            } else {
                try {
                    $this->em->persist($pret);
                    $this->em->flush();
                    $this->addFlash('success', 'Emprunt enregistré.');
                // Deux demandes simultanées peuvent passer le contrôle PHP. L’index unique tranche alors en base.
                } catch (UniqueConstraintViolationException) {
                    $this->addFlash('danger', 'Ce matériel vient d’être emprunté.');
                }
                return $this->redirectToRoute('emprunts');
            }
        }

        return $this->render('form.html.twig', ['form' => $form, 'titre' => 'Nouvel emprunt']);
    }

    #[Route('/emprunts/{id}/retour', name: 'retour', methods: ['POST'])]
    public function retour(Request $request, Emprunt $pret): Response
    {
        $this->verifier($request, 'retour'.$pret->id);
        if ($pret->dateRetour === null) {
            // Le prêt reste dans l’historique. Renseigner cette date libère le matériel.
            $pret->dateRetour = new \DateTimeImmutable('today');
            $this->em->flush();
            $this->addFlash('success', 'Retour enregistré.');
        } else {
            $this->addFlash('warning', 'Retour déjà enregistré.');
        }

        return $this->redirectToRoute('emprunts');
    }

    private function verifier(Request $request, string $action): void
    {
        // Le jeton est lié à la session, à l’action et à l’identifiant transmis par Twig.
        if (!$this->isCsrfTokenValid($action, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton invalide.');
        }
    }
}
