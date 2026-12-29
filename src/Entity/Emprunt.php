<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: \App\Repository\EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Materiel $materiel = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Emprunteur $emprunteur = null;

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull, Assert\LessThanOrEqual('today')]
    public ?\DateTimeImmutable $dateEmprunt = null;

    #[ORM\Column(type: 'date_immutable')]
    // Le validateur compare deux propriétés du même prêt et refuse aussi les dates identiques.
    #[Assert\NotNull, Assert\GreaterThan(propertyPath: 'dateEmprunt', message: 'Le retour doit être prévu après le début du prêt.')]
    public ?\DateTimeImmutable $dateRetourPrevue = null;

    // Une date de retour nulle indique que le prêt est encore ouvert.
    #[ORM\Column(type: 'date_immutable', nullable: true)]
    public ?\DateTimeImmutable $dateRetour = null;

    // MySQL accepte plusieurs NULL dans un index unique pour les prêts clôturés.
    #[ORM\Column(nullable: true, unique: true, insertable: false, updatable: false,
        columnDefinition: 'INT GENERATED ALWAYS AS (IF(date_retour IS NULL, materiel_id, NULL)) STORED')]
    private ?int $materielActif = null;
}
