<?php

namespace App\Entity;

use App\Repository\DevisTypePrestationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisTypePrestationRepository::class)]
class DevisTypePrestation
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: CategorieE::class)]
    #[ORM\JoinColumn(name: "id_categorie_entrepreneur", referencedColumnName: "id_categorie_entrepreneur", nullable: false)]
    private ?CategorieE $categorieEntrepreneur = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Prestation::class, inversedBy: 'devisTypePrestations')]
    #[ORM\JoinColumn(name: "id_prestation", referencedColumnName: "id_prestation", nullable: false)]
    private ?Prestation $prestation = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: DevisType::class, inversedBy: 'devisTypePrestations')]
    #[ORM\JoinColumn(name: "id_devistype", referencedColumnName: "id_devistype", nullable: false)]
    private ?DevisType $devisType = null;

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

    // DevisType
    public function getDevisType(): ?DevisType
    {
        return $this->devisType;
    }

    public function setDevisType(?DevisType $devisType): static
    {
        $this->devisType = $devisType;
        return $this;
    }

    #[ORM\Column]
    private ?int $quantiteP = null;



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
