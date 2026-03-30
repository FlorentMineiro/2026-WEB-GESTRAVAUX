<?php

namespace App\Entity;

use App\Repository\DevisEntrepreneurPrestationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisEntrepreneurPrestationRepository::class)]
class DevisEntrepreneurPrestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_devis_entrepreneur_prestation")]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prix_unitaire_reel = null;

    #[ORM\Column]
    private ?int $quantite = null;

    // Relation vers le Devis
    #[ORM\ManyToOne(targetEntity: DevisEntrepreneur::class, inversedBy: 'devisEntrepreneurPrestations')]
    #[ORM\JoinColumn(name: "id_devis_entrepreneur", referencedColumnName: "id_devisentrepreneur", nullable: false)]
    private ?DevisEntrepreneur $devisEntrepreneur = null;

    // Relation vers la Prestation
    #[ORM\ManyToOne(targetEntity: Prestation::class, inversedBy: 'devisEntrepreneurPrestations')]
    #[ORM\JoinColumn(name: "id_prestation", referencedColumnName: "id_prestation", nullable: false)]
    private ?Prestation $prestation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrixUnitaireReel(): ?string
    {
        return $this->prix_unitaire_reel;
    }

    public function setPrixUnitaireReel(string $prix_unitaire_reel): static
    {
        $this->prix_unitaire_reel = $prix_unitaire_reel;
        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getDevisEntrepreneur(): ?DevisEntrepreneur
    {
        return $this->devisEntrepreneur;
    }

    public function setDevisEntrepreneur(?DevisEntrepreneur $devisEntrepreneur): static
    {
        $this->devisEntrepreneur = $devisEntrepreneur;
        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(?Prestation $prestation): static
    {
        $this->prestation = $prestation;
        return $this;
    }
}
