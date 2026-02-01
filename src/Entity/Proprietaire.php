<?php

namespace App\Entity;

use App\Repository\ProprietaireRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProprietaireRepository::class)]
class Proprietaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_proprietaire")]
    private ?int $id_proprietaire = null;

    /**
     * @param Collection $chantiers
     * @param Collection $biens
     */
    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
        $this->biens = new ArrayCollection();
    }


    public function getIdProprietaire(): ?int
    {
        return $this->id_proprietaire;
    }



    #[ORM\Column(name: "nom_p", type: Types::TEXT)] // Indispensable pour lier à 'nom_p' SQL
    private ?string $nomP = null;

    #[ORM\Column(name: "prenom_p", type: Types::TEXT)] // Indispensable pour lier à 'prenom_p' SQL
    private ?string $prenomP = null;

    #[ORM\Column(name: "email_p", length: 150)] // Pour correspondre à 'email_p'
    private ?string $emailP = null;

    #[ORM\Column(name: "tel_p")] // Pour correspondre à 'tel_p'
    private ?int $telP = null;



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

    #[ORM\OneToMany(mappedBy: 'proprietaire', targetEntity: Chantier::class)]
    private Collection $chantiers;
    #[ORM\OneToMany(mappedBy: 'proprietaire', targetEntity: Bien::class)]
    private Collection $biens;

    public function getChantiers(): Collection
    {
        return $this->chantiers;
    }

    public function addChantier(Chantier $chantier): static
    {
        if (!$this->chantiers->contains($chantier)) {
            $this->chantiers->add($chantier);
            $chantier->setProprietaire($this);
        }
        return $this;
    }

    public function removeChantier(Chantier $chantier): static
    {
        if ($this->chantiers->removeElement($chantier)) {
            if ($chantier->getProprietaire() === $this) {
                $chantier->setProprietaire(null);
            }
        }
        return $this;
    }
    // Biens
    public function getBiens(): Collection
    {
        return $this->biens;
    }

    public function addBien(Bien $bien): static
    {
        if (!$this->biens->contains($bien)) {
            $this->biens->add($bien);
            $bien->setProprietaire($this);
        }
        return $this;
    }

    public function removeBien(Bien $bien): static
    {
        if ($this->biens->removeElement($bien)) {
            if ($bien->getProprietaire() === $this) {
                $bien->setProprietaire(null);
            }
        }
        return $this;
    }

}
