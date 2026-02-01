<?php

namespace App\Entity;

use App\Repository\ChantierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChantierRepository::class)]
class Chantier
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_chantier")]
    private ?int $id_chantier = null;

    public function getIdChantier(): ?int
    {
        return $this->id_chantier;
    }


    #[ORM\Column]
    private ?\DateTime $date_creation = null;

    #[ORM\Column]
    private ?bool $estTermine = null;





    public function getDateCreation(): ?\DateTime
    {
        return $this->date_creation;
    }

    public function setDateCreation(\DateTime $date_creation): static
    {
        $this->date_creation = $date_creation;

        return $this;
    }

    public function isEstTermine(): ?bool
    {
        return $this->estTermine;
    }

    public function setEstTermine(bool $estTermine): static
    {
        $this->estTermine = $estTermine;

        return $this;
    }
    #[ORM\ManyToOne(targetEntity: Proprietaire::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_proprietaire", referencedColumnName: "id_proprietaire", nullable: false)]
    private ?Proprietaire $proprietaire = null;

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_bien", referencedColumnName: "id_bien", nullable: false)]
    private ?Bien $bien = null;

    #[ORM\ManyToOne(targetEntity: Documents::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_documents", referencedColumnName: "id_documents", nullable: false)]
    private ?Documents $documents = null;

    #[ORM\ManyToOne(targetEntity: Inspecteur::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\OneToMany(mappedBy: 'chantier', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    public function __construct()
    {
        $this->devisEntrepreneurs = new ArrayCollection();
    }

    public function getInspecteur(): ?Inspecteur
    {
        return $this->inspecteur;
    }

    public function setInspecteur(?Inspecteur $inspecteur): static
    {
        $this->inspecteur = $inspecteur;
        return $this;
    }



    public function getDocuments(): ?Documents
    {
        return $this->documents;
    }

    public function setDocuments(?Documents $documents): static
    {
        $this->documents = $documents;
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

    public function getBien(): ?Bien
    {
        return $this->bien;
    }

    public function setBien(?Bien $bien): static
    {
        $this->bien = $bien;
        return $this;
    }

    // DevisEntrepreneurs
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }

    public function addDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if (!$this->devisEntrepreneurs->contains($devisEntrepreneur)) {
            $this->devisEntrepreneurs->add($devisEntrepreneur);
            $devisEntrepreneur->setChantier($this);
        }
        return $this;
    }

    public function removeDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if ($this->devisEntrepreneurs->removeElement($devisEntrepreneur)) {
            if ($devisEntrepreneur->getChantier() === $this) {
                $devisEntrepreneur->setChantier(null);
            }
        }
        return $this;
    }
    // Cette méthode permet d'afficher un nom clair sans créer de colonne en base
    public function getDisplayName(): string
    {
        return sprintf("Chantier %s - %s",
            $this->getBien()->getVilleB(),
            $this->getProprietaire()->getNom()
        );
    }
}
