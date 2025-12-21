<?php

namespace App\Entity;

use App\Repository\DevisEntrepreneurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisEntrepreneurRepository::class)]
class DevisEntrepreneur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2)]
    private ?string $montant_total = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_debut_travaux = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_proposition = null;

    #[ORM\Column]
    private ?bool $estValide = null;

    public function getId(): ?int
    {
        return $this->id;
    }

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
