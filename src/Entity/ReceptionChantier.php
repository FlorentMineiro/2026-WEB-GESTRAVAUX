<?php

namespace App\Entity;

use App\Repository\ReceptionChantierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReceptionChantierRepository::class)]
class ReceptionChantier
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_reception")]
    private ?int $idReception = null;

    #[ORM\ManyToOne(targetEntity: Chantier::class)]
    #[ORM\JoinColumn(name: "id_chantier", referencedColumnName: "id_chantier", nullable: false)]
    private ?Chantier $chantier = null;

    #[ORM\ManyToOne(targetEntity: Inspecteur::class)]
    #[ORM\JoinColumn(name: "id_inspecteur", referencedColumnName: "id_inspecteur", nullable: false)]
    private ?Inspecteur $inspecteur = null;

    #[ORM\Column(name: "date_reception", type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateReception = null;

    #[ORM\Column(name: "statut", type: Types::STRING, length: 50, options: ['default' => 'En attente'])]
    private ?string $statut = 'En attente';

    #[ORM\OneToMany(mappedBy: 'reception', targetEntity: Reserve::class, cascade: ['persist', 'remove'])]
    private Collection $reserves;

    #[ORM\Column(name: "signature_base64", type: Types::TEXT, nullable: true)]
    private ?string $signatureBase64 = null;

    #[ORM\Column(name: "observations", type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(name: "validation_date", type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $validationDate = null;

    public function __construct()
    {
        $this->reserves = new ArrayCollection();
        $this->dateReception = new \DateTime();
    }

    public function getIdReception(): ?int { return $this->idReception; }

    public function getChantier(): ?Chantier { return $this->chantier; }
    public function setChantier(?Chantier $chantier): static { $this->chantier = $chantier; return $this; }

    public function getInspecteur(): ?Inspecteur { return $this->inspecteur; }
    public function setInspecteur(?Inspecteur $inspecteur): static { $this->inspecteur = $inspecteur; return $this; }

    public function getDateReception(): ?\DateTimeInterface { return $this->dateReception; }
    public function setDateReception(\DateTimeInterface $dateReception): static { $this->dateReception = $dateReception; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getReserves(): Collection { return $this->reserves; }

    public function addReserve(Reserve $reserve): static
    {
        if (!$this->reserves->contains($reserve)) {
            $this->reserves->add($reserve);
            $reserve->setReception($this);
        }
        return $this;
    }

    public function removeReserve(Reserve $reserve): static
    {
        if ($this->reserves->removeElement($reserve)) {
            if ($reserve->getReception() === $this) {
                $reserve->setReception(null);
            }
        }
        return $this;
    }

    public function getSignatureBase64(): ?string { return $this->signatureBase64; }
    public function setSignatureBase64(?string $signatureBase64): static { $this->signatureBase64 = $signatureBase64; return $this; }

    public function getObservations(): ?string { return $this->observations; }
    public function setObservations(?string $observations): static { $this->observations = $observations; return $this; }

    public function getValidationDate(): ?\DateTimeInterface { return $this->validationDate; }
    public function setValidationDate(?\DateTimeInterface $validationDate): static { $this->validationDate = $validationDate; return $this; }
}
