<?php

namespace App\Entity;

use App\Repository\DevisTypeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisTypeRepository::class)]
class DevisType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2)]
    private ?string $total_estime = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalEstime(): ?string
    {
        return $this->total_estime;
    }

    public function setTotalEstime(string $total_estime): static
    {
        $this->total_estime = $total_estime;

        return $this;
    }
}
