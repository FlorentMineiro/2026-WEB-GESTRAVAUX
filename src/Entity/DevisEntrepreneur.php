<?php

namespace App\Entity;

use App\Repository\DevisEntrepreneurRepository;
use Doctrine\Common\Collections\ArrayCollection; // Ajouté pour gérer les listes
use Doctrine\Common\Collections\Collection;      // Ajouté pour gérer les listes
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;

#[ORM\Entity(repositoryClass: DevisEntrepreneurRepository::class)]
#[Vich\Uploadable]
class DevisEntrepreneur
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_devisentrepreneur")]
    private ?int $id_devisentrepreneur = null;

    // --- LOGIQUE VICH UPLOADER ---

    #[Vich\UploadableField(mapping: 'entrepreneur_devis', fileNameProperty: 'nomFichierDevis')]
    private ?File $fichierDevis = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nomFichierDevis = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // --- RELATIONS ---

    #[ORM\ManyToOne(targetEntity: Entrepreneur::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_entrepreneur", referencedColumnName: "id_entrepreneur", nullable: false)]
    private ?Entrepreneur $entrepreneur = null;

    #[ORM\ManyToOne(targetEntity: Inspecteur::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\ManyToOne(targetEntity: Documents::class)]
    #[ORM\JoinColumn(name: "id_documents", referencedColumnName: "id_documents", nullable: true)]
    private ?Documents $documents = null;

    #[ORM\ManyToOne(targetEntity: Chantier::class, inversedBy: 'devisEntrepreneurs')]
    #[ORM\JoinColumn(name: "id_chantier", referencedColumnName: "id_chantier", nullable: false)]
    private ?Chantier $chantier = null;

    // --- LA CORRECTION EST ICI : Ajout du miroir manquant ---
    #[ORM\OneToMany(mappedBy: 'devisEntrepreneur', targetEntity: DevisEntrepreneurPrestation::class)]
    private Collection $devisEntrepreneurPrestations;

    // --- CHAMPS MÉTIER ---

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montant_total = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_debut_travaux = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_proposition = null;

    #[ORM\Column]
    private ?bool $estValide = null;

    public function __construct()
    {
        // Initialisation indispensable pour éviter les erreurs "null"
        $this->devisEntrepreneurPrestations = new ArrayCollection();
    }

    // --- GETTERS & SETTERS SPECIFIQUES VICH ---

    public function setFichierDevis(?File $fichierDevis = null): void
    {
        $this->fichierDevis = $fichierDevis;
        if (null !== $fichierDevis) {
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getFichierDevis(): ?File { return $this->fichierDevis; }

    public function setNomFichierDevis(?string $nomFichierDevis): void { $this->nomFichierDevis = $nomFichierDevis; }

    public function getNomFichierDevis(): ?string { return $this->nomFichierDevis; }

    // --- AUTRES GETTERS & SETTERS ---

    public function getIdDevisEntrepreneur(): ?int { return $this->id_devisentrepreneur; }

    /** @return Collection<int, DevisEntrepreneurPrestation> */
    public function getDevisEntrepreneurPrestations(): Collection
    {
        return $this->devisEntrepreneurPrestations;
    }

    public function getEntrepreneur(): ?Entrepreneur { return $this->entrepreneur; }
    public function setEntrepreneur(?Entrepreneur $entrepreneur): static { $this->entrepreneur = $entrepreneur; return $this; }

    public function getInspecteur(): ?Inspecteur { return $this->inspecteur; }
    public function setInspecteur(?Inspecteur $inspecteur): static { $this->inspecteur = $inspecteur; return $this; }

    public function getDocuments(): ?Documents { return $this->documents; }
    public function setDocuments(?Documents $documents): static { $this->documents = $documents; return $this; }

    public function getChantier(): ?Chantier { return $this->chantier; }
    public function setChantier(?Chantier $chantier): static { $this->chantier = $chantier; return $this; }

    public function getMontantTotal(): ?string { return $this->montant_total; }
    public function setMontantTotal(string $montant_total): static { $this->montant_total = $montant_total; return $this; }

    public function getDateDebutTravaux(): ?\DateTime { return $this->date_debut_travaux; }
    public function setDateDebutTravaux(\DateTime $date_debut_travaux): static { $this->date_debut_travaux = $date_debut_travaux; return $this; }

    public function getDateProposition(): ?\DateTime { return $this->date_proposition; }
    public function setDateProposition(\DateTime $date_proposition): static { $this->date_proposition = $date_proposition; return $this; }

    public function isEstValide(): ?bool { return $this->estValide; }
    public function setEstValide(bool $estValide): static { $this->estValide = $estValide; return $this; }
}
