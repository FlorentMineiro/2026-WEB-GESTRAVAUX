<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Il y a déjà un compte avec cet email')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // On force IDENTITY ici aussi
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(type: 'boolean')]
    private $isVerified = false;

    // Relations bidirectionnelles pour que Symfony retrouve les profils
    #[ORM\OneToOne(mappedBy: 'utilisateur', targetEntity: Entrepreneur::class, cascade: ['persist', 'remove'])]
    private ?Entrepreneur $entrepreneur = null;

    #[ORM\OneToOne(mappedBy: 'utilisateur', targetEntity: Inspecteur::class, cascade: ['persist', 'remove'])]
    private ?Inspecteur $inspecteur = null;

    #[ORM\OneToOne(mappedBy: 'utilisateur', targetEntity: Proprietaire::class, cascade: ['persist', 'remove'])]
    private ?Proprietaire $proprietaire = null;

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getUserIdentifier(): string { return (string) $this->email; }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }

    public function eraseCredentials(): void {}

    public function isVerified(): bool { return $this->isVerified; }
    public function setIsVerified(bool $isVerified): static { $this->isVerified = $isVerified; return $this; }

    public function getEntrepreneur(): ?Entrepreneur { return $this->entrepreneur; }
    public function setEntrepreneur(?Entrepreneur $entrepreneur): static
    {
        if ($entrepreneur !== null && $entrepreneur->getUtilisateur() !== $this) {
            $entrepreneur->setUtilisateur($this);
        }
        $this->entrepreneur = $entrepreneur;
        return $this;
    }

    public function getInspecteur(): ?Inspecteur { return $this->inspecteur; }
    public function setInspecteur(?Inspecteur $inspecteur): static
    {
        if ($inspecteur !== null && $inspecteur->getUtilisateur() !== $this) {
            $inspecteur->setUtilisateur($this);
        }
        $this->inspecteur = $inspecteur;
        return $this;
    }

    public function getProprietaire(): ?Proprietaire { return $this->proprietaire; }
    public function setProprietaire(?Proprietaire $proprietaire): static
    {
        if ($proprietaire !== null && $proprietaire->getUtilisateur() !== $this) {
            $proprietaire->setUtilisateur($this);
        }
        $this->proprietaire = $proprietaire;
        return $this;
    }
}
