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
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name:"id_entrepreneur")]
    private ?int $id_entrepreneur = null;

    #[ORM\ManyToOne(targetEntity: CategorieE::class, inversedBy: 'entrepreneurs')]
    #[ORM\JoinColumn(name: "id_categorie_entrepreneur", referencedColumnName: "id_categorie_entrepreneur", nullable: false)]
    private ?CategorieE $categorie = null;

    #[ORM\OneToMany(mappedBy: 'entrepreneur', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    // Dans l'entité Entrepreneur
    #[ORM\OneToOne(inversedBy: 'entrepreneur', cascade: ['persist'])]
    #[ORM\JoinColumn(name: "id_utilisateur", referencedColumnName: "id", nullable: true)]
    private ?Utilisateur $utilisateur = null;

    public function __construct()
    {
        $this->devisEntrepreneurs = new ArrayCollection();
    }

    // Categorie
    public function getCategorieE(): ?CategorieE
    {
        return $this->categorie;
    }

    public function setCategorieE(?CategorieE $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getIdEntrepreneur(): ?int
    {
        return $this->id_entrepreneur;
    }

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nomE = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $prenomE = null;

//    #[ORM\Column(length: 150)]
//    private ?string $emailE = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseE = null;

    #[ORM\Column]
    private ?int $telE = null;

    #[ORM\Column]
    private ?int $codePostal_E = null;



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

//    public function getEmailE(): ?string
//    {
//        return $this->emailE;
//    }
//
//    public function setEmailE(string $emailE): static
//    {
//        $this->emailE = $emailE;
//
//        return $this;
//    }

    public function getAdresseE(): ?string
    {
        return $this->adresseE;
    }

    public function setAdresseE(string $adresseE): static
    {
        $this->adresseE = $adresseE;

        return $this;
    }

    public function getTelE(): ?int
    {
        return $this->telE;
    }

    public function setTelE(int $telE): static
    {
        $this->telE = $telE;

        return $this;
    }

    public function getCodePostalE(): ?int
    {
        return $this->codePostal_E;
    }

    public function setCodePostalE(int $codePostal_E): static
    {
        $this->codePostal_E = $codePostal_E;

        return $this;
    }

    // DevisEntrepreneurs
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }

    public function addDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if (!$this->devisEntrepreneurs->contains($devisEntrepreneur)) {
            $this->devisEntrepreneurs->add($devisEntrepreneur);
            $devisEntrepreneur->setEntrepreneur($this);
        }
        return $this;
    }

    public function removeDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if ($this->devisEntrepreneurs->removeElement($devisEntrepreneur)) {
            if ($devisEntrepreneur->getEntrepreneur() === $this) {
                $devisEntrepreneur->setEntrepreneur(null);
            }
        }
        return $this;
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
