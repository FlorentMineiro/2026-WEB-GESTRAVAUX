<?php

namespace App\Entity;

use App\Repository\ReserveRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReserveRepository::class)]
class Reserve
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_reserve")]
    private ?int $idReserve = null;

    #[ORM\ManyToOne(targetEntity: ReceptionChantier::class, inversedBy: 'reserves')]
    #[ORM\JoinColumn(name: "id_reception", referencedColumnName: "id_reception", nullable: false)]
    private ?ReceptionChantier $reception = null;

    #[ORM\Column(name: "titre", type: Types::STRING, length: 255)]
    private ?string $titre = null;

    #[ORM\Column(name: "description", type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(name: "gravite", type: Types::STRING, length: 20, options: ['default' => 'Mineure'])]
    private ?string $gravite = 'Mineure'; // Mineure, Moyenne, Grave

    #[ORM\Column(name: "statut", type: Types::STRING, length: 50, options: ['default' => 'Ouverte'])]
    private ?string $statut = 'Ouverte'; // Ouverte, En cours, Fermée

    #[ORM\Column(name: "date_creation", type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateCreation = null;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
    }

    public function getIdReserve(): ?int { return $this->idReserve; }

    public function getReception(): ?ReceptionChantier { return $this->reception; }
    public function setReception(?ReceptionChantier $reception): static { $this->reception = $reception; return $this; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }

    public function getGravite(): ?string { return $this->gravite; }
    public function setGravite(string $gravite): static { $this->gravite = $gravite; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getDateCreation(): ?\DateTimeInterface { return $this->dateCreation; }
    public function setDateCreation(\DateTimeInterface $dateCreation): static { $this->dateCreation = $dateCreation; return $this; }
}
