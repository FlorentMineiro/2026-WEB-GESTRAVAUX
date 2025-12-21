<?php

namespace App\Entity;

use App\Repository\DevisTypePrestationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisTypePrestationRepository::class)]
class DevisTypePrestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $quantiteP = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuantiteP(): ?int
    {
        return $this->quantiteP;
    }

    public function setQuantiteP(int $quantiteP): static
    {
        $this->quantiteP = $quantiteP;

        return $this;
    }
}
