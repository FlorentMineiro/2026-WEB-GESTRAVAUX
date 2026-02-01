<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * Récupère l'identifiant unique de l'utilisateur.
     * 
     * @return int|null L'ID de l'utilisateur ou null s'il n'est pas encore persisté
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Récupère l'adresse email de l'utilisateur.
     * 
     * @return string|null L'email de l'utilisateur
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Définit l'adresse email de l'utilisateur.
     * 
     * @param string $email La nouvelle adresse email
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * Récupère les rôles de l'utilisateur.
     * 
     * Retourne tous les rôles assignés à l'utilisateur.
     * ROLE_USER est automatiquement ajouté pour garantir que chaque utilisateur
     * possède au moins un rôle de base.
     * 
     * @see UserInterface
     * @return array<string> Liste unique des rôles de l'utilisateur
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * Définit les rôles de l'utilisateur.
     * 
     * @param list<string> $roles Liste des rôles à assigner (ex: ['ROLE_INSPECTOR'])
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * Récupère le mot de passe hashé de l'utilisateur.
     * 
     * @see PasswordAuthenticatedUserInterface
     * @return string|null Le mot de passe hashé
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Définit le mot de passe hashé de l'utilisateur.
     * 
     * ATTENTION: Le mot de passe doit être hashé avant d'être passé à cette méthode.
     * Utilisez UserPasswordHasherInterface pour hasher le mot de passe en clair.
     * 
     * @param string $password Le mot de passe hashé
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Sérialise l'utilisateur pour le stockage en session.
     * 
     * Pour des raisons de sécurité, le mot de passe hashé est remplacé par un hash CRC32C
     * afin d'éviter de stocker le hash réel du mot de passe dans la session.
     * Fonctionnalité supportée depuis Symfony 7.3.
     * 
     * @return array Les données sérialisées de l'utilisateur
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    /**
     * Efface les données sensibles temporaires.
     * 
     * Cette méthode est appelée après l'authentification pour nettoyer
     * les données sensibles comme le mot de passe en clair.
     * 
     * @deprecated Cette méthode sera supprimée lors de la migration vers Symfony 8
     * @return void
     */
    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }
}
