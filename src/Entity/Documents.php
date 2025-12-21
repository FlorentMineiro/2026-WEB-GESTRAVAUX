<?php

namespace App\Entity;

use App\Repository\DocumentsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DocumentsRepository::class)]
class Documents
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $nomFichier = null;

    #[ORM\Column(length: 30)]
    private ?string $typeFichier = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_upload = null;

    #[ORM\Column(length: 255)]
    private ?string $chemin_stockage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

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
}
