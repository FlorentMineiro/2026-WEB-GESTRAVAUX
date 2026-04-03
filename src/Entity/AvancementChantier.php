<?php

namespace App\Entity;

use App\Repository\AvancementChantierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AvancementChantierRepository::class)]
class AvancementChantier
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_avancement")]
    private ?int $idAvancement = null;

    #[ORM\ManyToOne(targetEntity: Chantier::class)]
    #[ORM\JoinColumn(name: "id_chantier", referencedColumnName: "id_chantier", nullable: false)]
    private ?Chantier $chantier = null;

    #[ORM\ManyToOne(targetEntity: Entrepreneur::class)]
    #[ORM\JoinColumn(name: "id_entrepreneur", referencedColumnName: "id_entrepreneur", nullable: false)]
    private ?Entrepreneur $entrepreneur = null;

    #[ORM\Column(name: "pourcentage", type: Types::INTEGER)]
    private ?int $pourcentage = 0;

    #[ORM\Column(name: "date_mise_a_jour", type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateMiseAJour = null;

    #[ORM\Column(name: "description", type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'avancement', targetEntity: PhotoAvancement::class, cascade: ['persist', 'remove'])]
    private Collection $photos;

    #[ORM\Column(name: "statut", type: Types::STRING, length: 50, options: ['default' => 'En cours'])]
    private ?string $statut = 'En cours';

    public function __construct()
    {
        $this->photos = new ArrayCollection();
        $this->dateMiseAJour = new \DateTime();
    }

    public function getIdAvancement(): ?int { return $this->idAvancement; }

    public function getChantier(): ?Chantier { return $this->chantier; }
    public function setChantier(?Chantier $chantier): static { $this->chantier = $chantier; return $this; }

    public function getEntrepreneur(): ?Entrepreneur { return $this->entrepreneur; }
    public function setEntrepreneur(?Entrepreneur $entrepreneur): static { $this->entrepreneur = $entrepreneur; return $this; }

    public function getPourcentage(): ?int { return $this->pourcentage; }
    public function setPourcentage(int $pourcentage): static { $this->pourcentage = $pourcentage; return $this; }

    public function getDateMiseAJour(): ?\DateTimeInterface { return $this->dateMiseAJour; }
    public function setDateMiseAJour(\DateTimeInterface $dateMiseAJour): static { $this->dateMiseAJour = $dateMiseAJour; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getPhotos(): Collection { return $this->photos; }

    public function addPhoto(PhotoAvancement $photo): static
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setAvancement($this);
        }
        return $this;
    }

    public function removePhoto(PhotoAvancement $photo): static
    {
        if ($this->photos->removeElement($photo)) {
            if ($photo->getAvancement() === $this) {
                $photo->setAvancement(null);
            }
        }
        return $this;
    }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }
}
