<?php

namespace App\Entity;

use App\Repository\ProprietaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProprietaireRepository::class)]
class Proprietaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nomP = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $prenomP = null;

    #[ORM\Column(length: 150)]
    private ?string $emailP = null;

    #[ORM\Column]
    private ?int $telP = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomP(): ?string
    {
        return $this->nomP;
    }

    public function setNomP(string $nomP): static
    {
        $this->nomP = $nomP;

        return $this;
    }

    public function getPrenomP(): ?string
    {
        return $this->prenomP;
    }

    public function setPrenomP(string $prenomP): static
    {
        $this->prenomP = $prenomP;

        return $this;
    }

    public function getEmailP(): ?string
    {
        return $this->emailP;
    }

    public function setEmailP(string $emailP): static
    {
        $this->emailP = $emailP;

        return $this;
    }

    public function getTelP(): ?int
    {
        return $this->telP;
    }

    public function setTelP(int $telP): static
    {
        $this->telP = $telP;

        return $this;
    }
}
