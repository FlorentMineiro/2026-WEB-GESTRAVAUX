<?php

namespace App\Entity;

use App\Repository\DevisEntrepreneurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisEntrepreneurRepository::class)]
class DevisEntrepreneur
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_devisentrepreneur")]
    private ?int $id_devisentrepreneur = null;

    public function getIdDevisEntrepreneur(): ?int
    {
        return $this->id_devisentrepreneur;
    }

    #[ORM\ManyToOne(targetEntity: Entrepreneur::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_entrepreneur", referencedColumnName: "id_entrepreneur", nullable: false)]
    private ?Entrepreneur $entrepreneur = null;

    #[ORM\ManyToOne(targetEntity: Inspecteur::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\ManyToOne(targetEntity: Documents::class)]
    #[ORM\JoinColumn(name: "id_documents", referencedColumnName: "id_documents", nullable: false)]
    private ?Documents $documents = null;

    #[ORM\ManyToOne(targetEntity: Chantier::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_chantier", referencedColumnName: "id_chantier", nullable: false)]
    private ?Chantier $chantier = null;

    // Entrepreneur
    public function getEntrepreneur(): ?Entrepreneur
    {
        return $this->entrepreneur;
    }

    public function setEntrepreneur(?Entrepreneur $entrepreneur): static
    {
        $this->entrepreneur = $entrepreneur;
        return $this;
    }

    // Inspecteur
    public function getInspecteur(): ?Inspecteur
    {
        return $this->inspecteur;
    }

    public function setInspecteur(?Inspecteur $inspecteur): static
    {
        $this->inspecteur = $inspecteur;
        return $this;
    }

    // Documents
    public function getDocuments(): ?Documents
    {
        return $this->documents;
    }

    public function setDocuments(?Documents $documents): static
    {
        $this->documents = $documents;
        return $this;
    }

    // Chantier
    public function getChantier(): ?Chantier
    {
        return $this->chantier;
    }

    public function setChantier(?Chantier $chantier): static
    {
        $this->chantier = $chantier;
        return $this;
    }


    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montant_total = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_debut_travaux = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_proposition = null;

    #[ORM\Column]
    private ?bool $estValide = null;


    public function getMontantTotal(): ?string
    {
        return $this->montant_total;
    }

    public function setMontantTotal(string $montant_total): static
    {
        $this->montant_total = $montant_total;

        return $this;
    }

    public function getDateDebutTravaux(): ?\DateTime
    {
        return $this->date_debut_travaux;
    }

    public function setDateDebutTravaux(\DateTime $date_debut_travaux): static
    {
        $this->date_debut_travaux = $date_debut_travaux;

        return $this;
    }

    public function getDateProposition(): ?\DateTime
    {
        return $this->date_proposition;
    }

    public function setDateProposition(\DateTime $date_proposition): static
    {
        $this->date_proposition = $date_proposition;

        return $this;
    }

    public function isEstValide(): ?bool
    {
        return $this->estValide;
    }

    public function setEstValide(bool $estValide): static
    {
        $this->estValide = $estValide;

        return $this;
    }
}
