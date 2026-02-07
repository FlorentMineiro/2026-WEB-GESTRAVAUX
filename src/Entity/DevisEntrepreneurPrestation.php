<?php

namespace App\Entity;

use App\Repository\DevisEntrepreneurPrestationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisEntrepreneurPrestationRepository::class)]
class DevisEntrepreneurPrestation
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: CategorieE::class)]
    #[ORM\JoinColumn(name: "id_categorie_entrepreneur", referencedColumnName: "id_categorie_entrepreneur", nullable: false)]
    private ?CategorieE $categorieEntrepreneur = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Prestation::class, inversedBy: 'devisEntrepreneurPrestations')]
    #[ORM\JoinColumn(name: "id_prestation", referencedColumnName: "id_prestation", nullable: false)]
    private ?Prestation $prestation = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: DevisEntrepreneur::class, inversedBy: 'devisEntrepreneurPrestations')]
    #[ORM\JoinColumn(name: "id_devisentrepreneur", referencedColumnName: "id_devisentrepreneur", nullable: false)]
    private ?DevisEntrepreneur $devisEntrepreneur = null;

    #[ORM\Column]
    private ?int $quantite = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prix_unitaire = null;

    // CategorieEntrepreneur
    public function getCategorieEntrepreneur(): ?CategorieE
    {
        return $this->categorieEntrepreneur;
    }

    public function setCategorieEntrepreneur(?CategorieE $categorieEntrepreneur): static
    {
        $this->categorieEntrepreneur = $categorieEntrepreneur;
        return $this;
    }

    // Prestation
    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(?Prestation $prestation): static
    {
        $this->prestation = $prestation;
        return $this;
    }

    // DevisEntrepreneur
    public function getDevisEntrepreneur(): ?DevisEntrepreneur
    {
        return $this->devisEntrepreneur;
    }

    public function setDevisEntrepreneur(?DevisEntrepreneur $devisEntrepreneur): static
    {
        $this->devisEntrepreneur = $devisEntrepreneur;
        return $this;
    }


    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getPrixUnitaire(): ?string
    {
        return $this->prix_unitaire;
    }

    public function setPrixUnitaire(string $prix_unitaire): static
    {
        $this->prix_unitaire = $prix_unitaire;

        return $this;
    }
}
