<?php

namespace App\Entity;

use App\Repository\BienRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BienRepository::class)]
class Bien
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_bien")]
    private ?int $id_bien = null;

    public function getIdBien(): ?int
    {
        return $this->id_bien;
    }

    #[ORM\ManyToOne(targetEntity: Proprietaire::class, inversedBy: 'biens')]
    #[ORM\JoinColumn(name: "id_proprietaire", referencedColumnName: "id_proprietaire", nullable: false)]
    private ?Proprietaire $proprietaire = null;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Chantier::class)]
    private Collection $chantiers;

    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
    }


    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2)]
    private ?string $surface = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseB = null;

    #[ORM\Column(length: 50)]
    private ?string $villeB = null;

    #[ORM\Column]
    private ?int $codePostal_B = null;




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
    public function getProprietaire(): ?Proprietaire
    {
        return $this->proprietaire;
    }

    public function setProprietaire(?Proprietaire $proprietaire): static
    {
        $this->proprietaire = $proprietaire;
        return $this;
    }

    // Chantiers
    public function getChantiers(): Collection
    {
        return $this->chantiers;
    }

    public function addChantier(Chantier $chantier): static
    {
        if (!$this->chantiers->contains($chantier)) {
            $this->chantiers->add($chantier);
            $chantier->setBien($this);
        }
        return $this;
    }

    public function removeChantier(Chantier $chantier): static
    {
        if ($this->chantiers->removeElement($chantier)) {
            if ($chantier->getBien() === $this) {
                $chantier->setBien(null);
            }
        }
        return $this;
    }

}
