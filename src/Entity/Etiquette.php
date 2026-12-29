<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Etiquette
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    // Le libellé est affiché dans les cases à cocher du formulaire de matériel.
    #[ORM\Column(length: 40)]
    #[Assert\NotBlank, Assert\Length(max: 40)]
    public ?string $libelle = null;
}
