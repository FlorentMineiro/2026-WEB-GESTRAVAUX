<?php

namespace App\Entity;

use App\Repository\PrestationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrestationRepository::class)]
class Prestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $libellePresta = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2)]
    private ?string $prixReference = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibellePresta(): ?string
    {
        return $this->libellePresta;
    }

    public function setLibellePresta(string $libellePresta): static
    {
        $this->libellePresta = $libellePresta;

        return $this;
    }

    public function getPrixReference(): ?string
    {
        return $this->prixReference;
    }

    public function setPrixReference(string $prixReference): static
    {
        $this->prixReference = $prixReference;

        return $this;
    }
}
