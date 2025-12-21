<?php

namespace App\Entity;

use App\Repository\EntrepreneurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntrepreneurRepository::class)]
class Entrepreneur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nomE = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $prenomE = null;

    #[ORM\Column(length: 150)]
    private ?string $emailE = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseE = null;

    #[ORM\Column]
    private ?int $telE = null;

    #[ORM\Column]
    private ?int $codePostal_E = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomE(): ?string
    {
        return $this->nomE;
    }

    public function setNomE(string $nomE): static
    {
        $this->nomE = $nomE;

        return $this;
    }

    public function getPrenomE(): ?string
    {
        return $this->prenomE;
    }

    public function setPrenomE(string $prenomE): static
    {
        $this->prenomE = $prenomE;

        return $this;
    }

    public function getEmailE(): ?string
    {
        return $this->emailE;
    }

    public function setEmailE(string $emailE): static
    {
        $this->emailE = $emailE;

        return $this;
    }

    public function getAdresseE(): ?string
    {
        return $this->adresseE;
    }

    public function setAdresseE(string $adresseE): static
    {
        $this->adresseE = $adresseE;

        return $this;
    }

    public function getTelE(): ?int
    {
        return $this->telE;
    }

    public function setTelE(int $telE): static
    {
        $this->telE = $telE;

        return $this;
    }

    public function getCodePostalE(): ?int
    {
        return $this->codePostal_E;
    }

    public function setCodePostalE(int $codePostal_E): static
    {
        $this->codePostal_E = $codePostal_E;

        return $this;
    }
}
