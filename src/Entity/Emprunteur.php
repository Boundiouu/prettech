<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Emprunteur
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\Column]
    #[Assert\NotBlank, Assert\Length(max: 255)]
    public ?string $nom = null;

    #[ORM\Column]
    #[Assert\NotBlank, Assert\Length(max: 255)]
    public ?string $prenom = null;

    #[ORM\Column]
    #[Assert\NotBlank, Assert\Email, Assert\Length(max: 255)]
    public ?string $email = null;

    public function identite(): string
    {
        return "$this->prenom $this->nom ($this->email)";
    }

    // Cette collection donne accès à tous les prêts de la personne, retours compris.
    #[ORM\OneToMany(mappedBy: 'emprunteur', targetEntity: Emprunt::class)]
    public Collection $emprunts;

    public function __construct()
    {
        $this->emprunts = new ArrayCollection();
    }
}
