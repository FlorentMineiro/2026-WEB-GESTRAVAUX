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

    #[ORM\OneToOne(inversedBy: 'inspecteur', cascade: ['persist'])]
    #[ORM\JoinColumn(name: "id_utilisateur", referencedColumnName: "id", nullable: true)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(name: "nom_i", length: 30)]
    private ?string $nomI = null;

    #[ORM\Column(name: "prenom_i", length: 30)]
    private ?string $prenomI = null;

    #[ORM\Column(name: "email_i", length: 150)]
    private ?string $emailI = null;

    #[ORM\Column(name: "tel_i", nullable: true)]
    private ?int $telI = null;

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

    public function getIdInspecteur(): ?int
    {
        return $this->id_inspecteur;
    }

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

    public function setTelI(?int $telI): static
    {
        $this->telI = $telI;
        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    /**
     * @return Collection<int, Chantier>
     */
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

    /**
     * @return Collection<int, Documents>
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    /**
     * @return Collection<int, DevisEntrepreneur>
     */
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }
}
