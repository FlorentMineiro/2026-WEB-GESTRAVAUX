<?php

namespace App\Entity;

use App\Repository\PrestationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrestationRepository::class)]
class Prestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_prestation")]
    private ?int $id_Prestation = null;

    // --- CORRECTION : Ajout de inversedBy pour le miroir avec CategorieE ---
    #[ORM\ManyToOne(targetEntity: CategorieE::class, inversedBy: "prestations")]
    #[ORM\JoinColumn(name: "id_categorie_entrepreneur", referencedColumnName: "id_categorie_entrepreneur", nullable: false)]
    private ?CategorieE $categorieEntrepreneur = null;

    #[ORM\OneToMany(mappedBy: 'prestation', targetEntity: DevisTypePrestation::class)]
    private Collection $devisTypePrestations;

    #[ORM\OneToMany(mappedBy: 'prestation', targetEntity: DevisEntrepreneurPrestation::class)]
    private Collection $devisEntrepreneurPrestations;

    #[ORM\Column(length: 50)]
    private ?string $libellePresta = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixReference = null;

    public function __construct()
    {
        $this->devisTypePrestations = new ArrayCollection();
        $this->devisEntrepreneurPrestations = new ArrayCollection();
    }

    public function getIdPrestation(): ?int
    {
        return $this->id_Prestation;
    }

    // --- GESTION CATEGORIE ---
    public function getCategorieEntrepreneur(): ?CategorieE
    {
        return $this->categorieEntrepreneur;
    }

    public function setCategorieEntrepreneur(?CategorieE $categorieEntrepreneur): static
    {
        $this->categorieEntrepreneur = $categorieEntrepreneur;
        return $this;
    }

    // --- GESTION DEVIS TYPE PRESTATIONS ---
    public function getDevisTypePrestations(): Collection
    {
        return $this->devisTypePrestations;
    }

    public function addDevisTypePrestation(DevisTypePrestation $devisTypePrestation): static
    {
        if (!$this->devisTypePrestations->contains($devisTypePrestation)) {
            $this->devisTypePrestations->add($devisTypePrestation);
            $devisTypePrestation->setPrestation($this);
        }
        return $this;
    }

    public function removeDevisTypePrestation(DevisTypePrestation $devisTypePrestation): static
    {
        if ($this->devisTypePrestations->removeElement($devisTypePrestation)) {
            if ($devisTypePrestation->getPrestation() === $this) {
                $devisTypePrestation->setPrestation(null);
            }
        }
        return $this;
    }

    // --- GESTION DEVIS ENTREPRENEUR PRESTATIONS ---
    public function getDevisEntrepreneurPrestations(): Collection
    {
        return $this->devisEntrepreneurPrestations;
    }

    public function addDevisEntrepreneurPrestation(DevisEntrepreneurPrestation $devisEntrepreneurPrestation): static
    {
        if (!$this->devisEntrepreneurPrestations->contains($devisEntrepreneurPrestation)) {
            $this->devisEntrepreneurPrestations->add($devisEntrepreneurPrestation);
            $devisEntrepreneurPrestation->setPrestation($this);
        }
        return $this;
    }

    public function removeDevisEntrepreneurPrestation(DevisEntrepreneurPrestation $devisEntrepreneurPrestation): static
    {
        if ($this->devisEntrepreneurPrestations->removeElement($devisEntrepreneurPrestation)) {
            if ($devisEntrepreneurPrestation->getPrestation() === $this) {
                $devisEntrepreneurPrestation->setPrestation(null);
            }
        }
        return $this;
    }

    // --- CHAMPS LIBELLE ET PRIX ---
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
