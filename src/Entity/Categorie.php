<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Categorie
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank, Assert\Length(min: 3, max: 50)]
    public ?string $libelle = null;

    // mappedBy désigne la propriété de Materiel qui porte la relation en base.
    #[ORM\OneToMany(mappedBy: 'categorie', targetEntity: Materiel::class)]
    public Collection $materiels;

    public function __construct()
    {
        $this->materiels = new ArrayCollection();
    }
}
