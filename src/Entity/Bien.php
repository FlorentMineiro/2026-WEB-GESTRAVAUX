<?php

namespace App\Entity;

use App\Repository\BienRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BienRepository::class)]
class Bien
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2)]
    private ?string $surface = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseB = null;

    #[ORM\Column(length: 50)]
    private ?string $villeB = null;

    #[ORM\Column]
    private ?int $codePostal_B = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSurface(): ?string
    {
        return $this->surface;
    }

    public function setSurface(string $surface): static
    {
        $this->surface = $surface;

        return $this;
    }

    public function getAdresseB(): ?string
    {
        return $this->adresseB;
    }

    public function setAdresseB(string $adresseB): static
    {
        $this->adresseB = $adresseB;

        return $this;
    }

    public function getVilleB(): ?string
    {
        return $this->villeB;
    }

    public function setVilleB(string $villeB): static
    {
        $this->villeB = $villeB;

        return $this;
    }

    public function getCodePostalB(): ?int
    {
        return $this->codePostal_B;
    }

    public function setCodePostalB(int $codePostal_B): static
    {
        $this->codePostal_B = $codePostal_B;

        return $this;
    }
}
