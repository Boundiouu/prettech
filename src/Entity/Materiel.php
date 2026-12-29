<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: \App\Repository\MaterielRepository::class)]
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

    // La clé étrangère categorie_id se trouve dans la table materiel.
    #[ORM\ManyToOne(inversedBy: 'materiels'), ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    public ?Categorie $categorie = null;

    // Une table de liaison associe chaque matériel à zéro ou plusieurs étiquettes.
    #[ORM\ManyToMany(targetEntity: Etiquette::class)]
    public Collection $etiquettes;

    #[ORM\OneToMany(mappedBy: 'materiel', targetEntity: Emprunt::class)]
    #[ORM\OrderBy(['dateEmprunt' => 'DESC', 'id' => 'DESC'])]
    public Collection $emprunts;

    public function __construct()
    {
        $this->emprunts = new ArrayCollection();
        $this->etiquettes = new ArrayCollection();
    }

    public function disponible(): bool
    {
        // Un appareil en service reste indisponible tant qu’un prêt sans date de retour existe.
        return $this->etat === 'en_service'
            && !$this->emprunts->exists(fn ($key, Emprunt $e) => $e->dateRetour === null);
    }
}
