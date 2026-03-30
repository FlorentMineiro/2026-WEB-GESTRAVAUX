<?php

namespace App\Entity;

use App\Repository\EntrepreneurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntrepreneurRepository::class)]
class Entrepreneur
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(name: "id_entrepreneur")]
    private ?int $id_entrepreneur = null;

    #[ORM\ManyToOne(targetEntity: CategorieE::class, inversedBy: 'entrepreneurs')]
    #[ORM\JoinColumn(name: "id_categorie_entrepreneur", referencedColumnName: "id_categorie_entrepreneur", nullable: true)]
    private ?CategorieE $categorie = null;

    #[ORM\OneToMany(mappedBy: 'entrepreneur', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    #[ORM\OneToOne(inversedBy: 'entrepreneur', cascade: ['persist'])]
    #[ORM\JoinColumn(name: "id_utilisateur", referencedColumnName: "id", nullable: true)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(name: "nom_e", type: Types::TEXT)]
    private ?string $nomE = null;

    #[ORM\Column(name: "prenom_e", type: Types::TEXT)]
    private ?string $prenomE = null;

    // Mapping explicite sur la colonne de ta base de données
    #[ORM\Column(name: "email_e", length: 150, nullable: true)]
    private ?string $emailE = null;

    #[ORM\Column(name: "adresse_e", length: 255, nullable: true)]
    private ?string $adresseE = null;

    #[ORM\Column(name: "tel_e", nullable: true)]
    private ?int $telE = null;

    #[ORM\Column(name: "code_postal_e", nullable: true)]
    private ?int $codePostalE = null;

    // Nouveaux champs pour la ville, latitude et longitude
    #[ORM\Column(name: "ville_e", type: Types::STRING, length: 100, nullable: true)]
    private ?string $villeE = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $latitude = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $longitude = null;

    public function __construct()
    {
        $this->devisEntrepreneurs = new ArrayCollection();
    }

    public function getIdEntrepreneur(): ?int
    {
        return $this->id_entrepreneur;
    }

    // --- NOM & PRÉNOM ---
    public function getNomE(): ?string
    {
        return $this->nomE;
    }

    public function setNomE(string $nomE): static
    {
        $this->nomE = $nomE;
        return $this;
    }

    public function getPrenomE(): ?string
    {
        return $this->prenomE;
    }

    public function setPrenomE(string $prenomE): static
    {
        $this->prenomE = $prenomE;
        return $this;
    }

    // --- GESTION DE L'EMAIL (AVEC ALIAS) ---
    public function getEmailE(): ?string
    {
        return $this->emailE;
    }

    public function setEmailE(?string $emailE): static
    {
        $this->emailE = $emailE;
        return $this;
    }

    /**
     * Alias pour compatibilité avec le RegistrationController
     */
    public function setMailE(?string $mailE): static
    {
        return $this->setEmailE($mailE);
    }

    // --- ADRESSE, TEL, CP ---
    public function getAdresseE(): ?string
    {
        return $this->adresseE;
    }

    public function setAdresseE(?string $adresseE): static
    {
        $this->adresseE = $adresseE;
        return $this;
    }

    public function getTelE(): ?int
    {
        return $this->telE;
    }

    public function setTelE(?int $telE): static
    {
        $this->telE = $telE;
        return $this;
    }

    public function getCodePostalE(): ?int
    {
        return $this->codePostalE;
    }

    public function setCodePostalE(?int $codePostalE): static
    {
        $this->codePostalE = $codePostalE;
        return $this;
    }

    // --- VILLE ---
    public function getVilleE(): ?string
    {
        return $this->villeE;
    }

    public function setVilleE(?string $villeE): static
    {
        $this->villeE = $villeE;
        return $this;
    }

    // --- LATITUDE / LONGITUDE (pour géolocalisation) ---
    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): static
    {
        $this->latitude = $latitude;
        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): static
    {
        $this->longitude = $longitude;
        return $this;
    }

    // --- RELATIONS ---
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }

    public function getCategorie(): ?CategorieE
    {
        return $this->categorie;
    }

    public function setCategorie(?CategorieE $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}
