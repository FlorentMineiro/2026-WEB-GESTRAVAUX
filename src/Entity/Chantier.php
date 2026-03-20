<?php

namespace App\Entity;

use App\Repository\ChantierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChantierRepository::class)]
class Chantier
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_chantier")]
    private ?int $id_chantier = null;

    #[ORM\Column]
    private ?\DateTime $date_creation = null;

    #[ORM\Column]
    private ?bool $estTermine = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $observations = null;

    #[ORM\ManyToOne(targetEntity: Proprietaire::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_proprietaire", referencedColumnName: "id_proprietaire", nullable: false)]
    private ?Proprietaire $proprietaire = null;

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_bien", referencedColumnName: "id_bien", nullable: false)]
    private ?Bien $bien = null;

    #[ORM\ManyToOne(targetEntity: Inspecteur::class, inversedBy: 'chantiers')]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\OneToMany(mappedBy: 'chantier', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    // --- LA CORRECTION EST ICI ---
    // Un chantier a MAINTENANT plusieurs documents
    #[ORM\OneToMany(mappedBy: 'chantier', targetEntity: Documents::class, cascade: ['persist', 'remove'])]
    private Collection $documents;

    public function __construct()
    {
        $this->devisEntrepreneurs = new ArrayCollection();
        $this->documents = new ArrayCollection(); // Initialisation de la collection
    }

    public function getIdChantier(): ?int { return $this->id_chantier; }

    public function getDateCreation(): ?\DateTime { return $this->date_creation; }
    public function setDateCreation(\DateTime $date_creation): static { $this->date_creation = $date_creation; return $this; }

    public function isEstTermine(): ?bool { return $this->estTermine; }
    public function setEstTermine(bool $estTermine): static { $this->estTermine = $estTermine; return $this; }

    /**
     * @return Collection<int, Documents>
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(Documents $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setChantier($this);
        }
        return $this;
    }

    public function removeDocument(Documents $document): static
    {
        if ($this->documents->removeElement($document)) {
            if ($document->getChantier() === $this) {
                $document->setChantier(null);
            }
        }
        return $this;
    }

    // ... Garde tes autres getters/setters (Inspecteur, Proprietaire, Bien, Devis) identiques
    public function getInspecteur(): ?Inspecteur { return $this->inspecteur; }
    public function setInspecteur(?Inspecteur $inspecteur): static { $this->inspecteur = $inspecteur; return $this; }
    public function getProprietaire(): ?Proprietaire { return $this->proprietaire; }
    public function setProprietaire(?Proprietaire $proprietaire): static { $this->proprietaire = $proprietaire; return $this; }
    public function getBien(): ?Bien { return $this->bien; }
    public function setBien(?Bien $bien): static { $this->bien = $bien; return $this; }
    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;
        return $this;
    }

    /**
     * @return Collection<int, DevisEntrepreneur>
     */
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
            // set the owning side to null (unless already changed)
            if ($devisEntrepreneur->getChantier() === $this) {
                $devisEntrepreneur->setChantier(null);
            }
        }

        return $this;
    }
}
