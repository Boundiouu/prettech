<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[\Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity("reference", message: "Cette référence existe déjà.")]
class Materiel
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    public const ETATS = ['En service' => 'en_service', 'En réparation' => 'en_reparation', 'Hors service' => 'hors_service'];

    #[ORM\Column(length: 60, unique: true)]
    #[Assert\NotBlank, Assert\Length(max: 60)]
    public ?string $reference = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank, Assert\Length(max: 150)]
    public ?string $nom = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $description = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    public ?\DateTimeImmutable $dateAchat = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotNull, Assert\Positive, Assert\LessThan(100000000)]
    public ?string $valeur = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank, Assert\Choice(choices: self::ETATS)]
    public ?string $etat = 'en_service';

    #[ORM\ManyToOne(inversedBy: 'materiels'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Categorie $categorie = null;
}
