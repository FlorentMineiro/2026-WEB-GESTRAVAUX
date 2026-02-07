<?php

namespace App\Entity;

use App\Repository\DevisTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisTypeRepository::class)]
class DevisType
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_devistype")]
    private ?int $id_devistype = null;

    public function getIdDevisType(): ?int
    {
        return $this->id_devistype;
    }
    #[ORM\ManyToOne(targetEntity: Inspecteur::class)]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\ManyToOne(targetEntity: Documents::class)]
    #[ORM\JoinColumn(
        name: "id_documents",
        referencedColumnName: "id_documents",
        nullable: true,
        onDelete: "CASCADE"
    )]
    private ?Documents $documents = null;

    #[ORM\ManyToOne(targetEntity: Chantier::class)]
    #[ORM\JoinColumn(name: "id_chantier", referencedColumnName: "id_chantier", nullable: false)]
    private ?Chantier $chantier = null;

    #[ORM\OneToMany(mappedBy: 'devisType', targetEntity: DevisTypePrestation::class)]
    private Collection $devisTypePrestations;

    public function __construct()
    {
        $this->devisTypePrestations = new ArrayCollection();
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

    // DevisTypePrestations
    public function getDevisTypePrestations(): Collection
    {
        return $this->devisTypePrestations;
    }

    public function addDevisTypePrestation(DevisTypePrestation $devisTypePrestation): static
    {
        if (!$this->devisTypePrestations->contains($devisTypePrestation)) {
            $this->devisTypePrestations->add($devisTypePrestation);
            $devisTypePrestation->setDevisType($this);
        }
        return $this;
    }

    public function removeDevisTypePrestation(DevisTypePrestation $devisTypePrestation): static
    {
        if ($this->devisTypePrestations->removeElement($devisTypePrestation)) {
            if ($devisTypePrestation->getDevisType() === $this) {
                $devisTypePrestation->setDevisType(null);
            }
        }
        return $this;
    }



    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $total_estime = null;



    public function getTotalEstime(): ?string
    {
        return $this->total_estime;
    }

    public function setTotalEstime(string $total_estime): static
    {
        $this->total_estime = $total_estime;

        return $this;
    }
}
