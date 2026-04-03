<?php

namespace App\Entity;

use App\Repository\PhotoAvancementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: PhotoAvancementRepository::class)]
#[Vich\Uploadable]
class PhotoAvancement
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_photo")]
    private ?int $idPhoto = null;

    #[ORM\ManyToOne(targetEntity: AvancementChantier::class, inversedBy: 'photos')]
    #[ORM\JoinColumn(name: "id_avancement", referencedColumnName: "id_avancement", nullable: false)]
    private ?AvancementChantier $avancement = null;

    #[Vich\UploadableField(mapping: 'photo_avancement', fileNameProperty: 'nomFichier')]
    private ?File $photoFile = null;

    #[ORM\Column(name: "nom_fichier", length: 255, nullable: true)]
    private ?string $nomFichier = null;

    #[ORM\Column(name: "date_upload", type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateUpload = null;

    #[ORM\Column(name: "description", type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->dateUpload = new \DateTime();
    }

    public function getIdPhoto(): ?int { return $this->idPhoto; }

    public function getAvancement(): ?AvancementChantier { return $this->avancement; }
    public function setAvancement(?AvancementChantier $avancement): static { $this->avancement = $avancement; return $this; }

    public function setPhotoFile(?File $photoFile = null): void
    {
        $this->photoFile = $photoFile;
        if (null !== $photoFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getPhotoFile(): ?File { return $this->photoFile; }

    public function getNomFichier(): ?string { return $this->nomFichier; }
    public function setNomFichier(?string $nomFichier): static { $this->nomFichier = $nomFichier; return $this; }

    public function getDateUpload(): ?\DateTimeInterface { return $this->dateUpload; }
    public function setDateUpload(\DateTimeInterface $dateUpload): static { $this->dateUpload = $dateUpload; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }
}
