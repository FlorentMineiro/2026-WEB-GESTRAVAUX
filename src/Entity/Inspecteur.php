<?php

namespace App\Entity;

use App\Repository\InspecteurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InspecteurRepository::class)]
class Inspecteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $nomI = null;

    #[ORM\Column(length: 30)]
    private ?string $prenomI = null;

    #[ORM\Column(length: 150)]
    private ?string $emailI = null;

    #[ORM\Column]
    private ?int $telI = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomI(): ?string
    {
        return $this->nomI;
    }

    public function setNomI(string $nomI): static
    {
        $this->nomI = $nomI;

        return $this;
    }

    public function getPrenomI(): ?string
    {
        return $this->prenomI;
    }

    public function setPrenomI(string $prenomI): static
    {
        $this->prenomI = $prenomI;

        return $this;
    }

    public function getEmailI(): ?string
    {
        return $this->emailI;
    }

    public function setEmailI(string $emailI): static
    {
        $this->emailI = $emailI;

        return $this;
    }

    public function getTelI(): ?int
    {
        return $this->telI;
    }

    public function setTelI(int $telI): static
    {
        $this->telI = $telI;

        return $this;
    }
}
