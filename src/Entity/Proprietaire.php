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
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_proprietaire")]
    private ?int $id_proprietaire = null;

    #[ORM\OneToOne(inversedBy: 'proprietaire', cascade: ['persist'])]
    #[ORM\JoinColumn(name: "id_utilisateur", referencedColumnName: "id", nullable: true)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(name: "nom_p", type: Types::TEXT)]
    private ?string $nomP = null;

    #[ORM\Column(name: "prenom_p", type: Types::TEXT)]
    private ?string $prenomP = null;

    #[ORM\Column(name: "email_p", length: 150)]
    private ?string $emailP = null;

    #[ORM\Column(name: "tel_p", nullable: true)]
    private ?int $telP = null;

    #[ORM\OneToMany(mappedBy: 'proprietaire', targetEntity: Chantier::class)]
    private Collection $chantiers;

    #[ORM\OneToMany(mappedBy: 'proprietaire', targetEntity: Bien::class)]
    private Collection $biens;

    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
        $this->biens = new ArrayCollection();
    }

    public function getIdProprietaire(): ?int
    {
        return $this->id_proprietaire;
    }

    public function getNomP(): ?string { return $this->nomP; }
    public function setNomP(string $nomP): static { $this->nomP = $nomP; return $this; }

    public function getPrenomP(): ?string { return $this->prenomP; }
    public function setPrenomP(string $prenomP): static { $this->prenomP = $prenomP; return $this; }

    public function getEmailP(): ?string { return $this->emailP; }
    public function setEmailP(string $emailP): static { $this->emailP = $emailP; return $this; }

    public function getTelP(): ?int { return $this->telP; }
    public function setTelP(?int $telP): static { $this->telP = $telP; return $this; }

    public function getUtilisateur(): ?Utilisateur { return $this->utilisateur; }
    public function setUtilisateur(?Utilisateur $utilisateur): static { $this->utilisateur = $utilisateur; return $this; }

    /** @return Collection<int, Chantier> */
    public function getChantiers(): Collection { return $this->chantiers; }

    /** @return Collection<int, Bien> */
    public function getBiens(): Collection { return $this->biens; }
}
