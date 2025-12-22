<?php

namespace App\Entity;

use App\Repository\InspecteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InspecteurRepository::class)]
class Inspecteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_inspecteur")]
    private ?int $id_inspecteur = null;

    public function getIdInspecteur(): ?int
    {
        return $this->id_inspecteur;
    }



    #[ORM\Column(length: 30)]
    private ?string $nomI = null;

    #[ORM\Column(length: 30)]
    private ?string $prenomI = null;

    #[ORM\Column(length: 150)]
    private ?string $emailI = null;

    #[ORM\Column]
    private ?int $telI = null;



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
    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: Chantier::class)]
    private Collection $chantiers;

    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: Documents::class)]
    private Collection $documents;

    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->devisEntrepreneurs = new ArrayCollection();
    }
    // Chantiers (OneToMany)
    public function getChantiers(): Collection
    {
        return $this->chantiers;
    }

    public function addChantier(Chantier $chantier): static
    {
        if (!$this->chantiers->contains($chantier)) {
            $this->chantiers->add($chantier);
            $chantier->setInspecteur($this);
        }
        return $this;
    }

    public function removeChantier(Chantier $chantier): static
    {
        if ($this->chantiers->removeElement($chantier)) {
            if ($chantier->getInspecteur() === $this) {
                $chantier->setInspecteur(null);
            }
        }
        return $this;
    }

    // Documents (OneToMany)
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(Documents $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setInspecteur($this);
        }
        return $this;
    }

    public function removeDocument(Documents $document): static
    {
        if ($this->documents->removeElement($document)) {
            if ($document->getInspecteur() === $this) {
                $document->setInspecteur(null);
            }
        }
        return $this;
    }

    // DevisEntrepreneurs (OneToMany)
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }

    public function addDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if (!$this->devisEntrepreneurs->contains($devisEntrepreneur)) {
            $this->devisEntrepreneurs->add($devisEntrepreneur);
            $devisEntrepreneur->setInspecteur($this);
        }
        return $this;
    }

    public function removeDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if ($this->devisEntrepreneurs->removeElement($devisEntrepreneur)) {
            if ($devisEntrepreneur->getInspecteur() === $this) {
                $devisEntrepreneur->setInspecteur(null);
            }
        }
        return $this;
    }
}
