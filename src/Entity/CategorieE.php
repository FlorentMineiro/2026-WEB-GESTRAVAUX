<?php

namespace App\Entity;

use App\Repository\CategorieERepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategorieERepository::class)]
class CategorieE
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_categorie_entrepreneur")]
    private ?int $id_Categorie_Entrepreneur = null;

    public function getIdCategorieEntrepreneur(): ?int
    {
        return $this->id_Categorie_Entrepreneur;
    }
    #[ORM\OneToMany(mappedBy: 'categorie', targetEntity: Entrepreneur::class)]
    private Collection $entrepreneurs;
    #[ORM\OneToMany(mappedBy: 'categorieEntrepreneur', targetEntity: Prestation::class)]
    private Collection $prestations;

    public function __construct()
    {
        $this->entrepreneurs = new ArrayCollection();
        $this->prestations = new ArrayCollection();
    }

    // Entrepreneurs
    public function getEntrepreneurs(): Collection
    {
        return $this->entrepreneurs;
    }

    public function addEntrepreneur(Entrepreneur $entrepreneur): static
    {
        if (!$this->entrepreneurs->contains($entrepreneur)) {
            $this->entrepreneurs->add($entrepreneur);
            $entrepreneur->setCategorieE($this);
        }
        return $this;
    }

    public function removeEntrepreneur(Entrepreneur $entrepreneur): static
    {
        if ($this->entrepreneurs->removeElement($entrepreneur)) {
            if ($entrepreneur->getCategorieE() === $this) {
                $entrepreneur->setCategorieE(null);
            }
        }
        return $this;
    }

    public function getPrestations(): Collection
    {
        return $this->prestations;
    }
    public function addPrestation(Prestation $prestation): static
    {
        if (!$this->prestations->contains($prestation)) {
            $this->prestations->add($prestation);
            $prestation->setCategorieE($this);
        }
        return $this;
    }

    public function removePrestation(Prestation $prestation): static
    {
        if ($this->prestations->removeElement($prestation)) {
            if ($prestation->getCategorieE() === $this) {
                $prestation->setCategorieE(null);
            }
        }
        return $this;
    }




    #[ORM\Column(length: 20)]
    private ?string $libelle = null;



    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }
}
