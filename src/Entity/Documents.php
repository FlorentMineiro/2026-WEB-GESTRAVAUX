<?php

namespace App\Entity;

use App\Repository\DocumentsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DocumentsRepository::class)]
class Documents
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name : "id_documents")]
    private ?int $id_documents = null;

    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
    }

    public function getIdDocuments(): ?int
    {
        return $this->id_documents;
    }


    #[ORM\Column(length: 30)]
    private ?string $nomFichier = null;

    #[ORM\Column(length: 30)]
    private ?string $typeFichier = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_upload = null;

    #[ORM\Column(length: 255)]
    private ?string $chemin_stockage = null;



    public function getNomFichier(): ?string
    {
        return $this->nomFichier;
    }

    public function setNomFichier(string $nomFichier): static
    {
        $this->nomFichier = $nomFichier;

        return $this;
    }

    public function getTypeFichier(): ?string
    {
        return $this->typeFichier;
    }

    public function setTypeFichier(string $typeFichier): static
    {
        $this->typeFichier = $typeFichier;

        return $this;
    }

    public function getDateUpload(): ?\DateTime
    {
        return $this->date_upload;
    }

    public function setDateUpload(\DateTime $date_upload): static
    {
        $this->date_upload = $date_upload;

        return $this;
    }

    public function getCheminStockage(): ?string
    {
        return $this->chemin_stockage;
    }

    public function setCheminStockage(string $chemin_stockage): static
    {
        $this->chemin_stockage = $chemin_stockage;

        return $this;
    }
    #[ORM\ManyToOne(targetEntity: Inspecteur::class)]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;
    #[ORM\OneToMany(mappedBy: 'documents', targetEntity: Chantier::class)]
    private Collection $chantiers;

    public function getChantiers(): Collection
    {
        return $this->chantiers;
    }

    public function addChantier(Chantier $chantier): static
    {
        if (!$this->chantiers->contains($chantier)) {
            $this->chantiers->add($chantier);
            $chantier->setDocuments($this);
        }
        return $this;
    }

    public function removeChantier(Chantier $chantier): static
    {
        if ($this->chantiers->removeElement($chantier)) {
            if ($chantier->getDocuments() === $this) {
                $chantier->setDocuments(null);
            }
        }
        return $this;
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

}
