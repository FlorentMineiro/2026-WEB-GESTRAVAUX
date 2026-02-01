<?php

namespace App\Entity;

use App\Repository\InspecteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InspecteurRepository::class)]
class Inspecteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')] // Utilise AUTO_INCREMENT natif de MySQL - essentiel pour la compatibilité avec phpMyAdmin (préserve les IDs lors des imports/exports)
    #[ORM\Column(name: "id_inspecteur")]
    private ?int $id_inspecteur = null;

    /**
     * Récupère l'identifiant unique de l'inspecteur.
     * 
     * @return int|null L'ID de l'inspecteur ou null s'il n'est pas encore persisté
     */
    public function getIdInspecteur(): ?int
    {
        return $this->id_inspecteur;
    }



    #[ORM\Column(length: 30)]
    private ?string $nomI = null;

    #[ORM\Column(length: 30)]
    private ?string $prenomI = null;

    #[ORM\Column(length: 150)]
    private ?string $emailI = null;

    #[ORM\Column]
    private ?int $telI = null;



    /**
     * Récupère le nom de famille de l'inspecteur.
     * 
     * @return string|null Le nom de l'inspecteur
     */
    public function getNomI(): ?string
    {
        return $this->nomI;
    }

    /**
     * Définit le nom de famille de l'inspecteur.
     * 
     * @param string $nomI Le nom de l'inspecteur
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setNomI(string $nomI): static
    {
        $this->nomI = $nomI;

        return $this;
    }

    /**
     * Récupère le prénom de l'inspecteur.
     * 
     * @return string|null Le prénom de l'inspecteur
     */
    public function getPrenomI(): ?string
    {
        return $this->prenomI;
    }

    /**
     * Définit le prénom de l'inspecteur.
     * 
     * @param string $prenomI Le prénom de l'inspecteur
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setPrenomI(string $prenomI): static
    {
        $this->prenomI = $prenomI;

        return $this;
    }

    /**
     * Récupère l'email professionnel de l'inspecteur.
     * 
     * Cet email est utilisé pour faire le lien avec le compte utilisateur.
     * 
     * @return string|null L'email de l'inspecteur
     */
    public function getEmailI(): ?string
    {
        return $this->emailI;
    }

    /**
     * Définit l'email professionnel de l'inspecteur.
     * 
     * @param string $emailI L'email de l'inspecteur
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setEmailI(string $emailI): static
    {
        $this->emailI = $emailI;

        return $this;
    }

    /**
     * Récupère le numéro de téléphone de l'inspecteur.
     * 
     * @return int|null Le numéro de téléphone
     */
    public function getTelI(): ?int
    {
        return $this->telI;
    }

    /**
     * Définit le numéro de téléphone de l'inspecteur.
     * 
     * @param int $telI Le numéro de téléphone
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function setTelI(int $telI): static
    {
        $this->telI = $telI;

        return $this;
    }
    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: Chantier::class)]
    private Collection $chantiers;

    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: Documents::class)]
    private Collection $documents;

    #[ORM\OneToMany(mappedBy: 'inspecteur', targetEntity: DevisEntrepreneur::class)]
    private Collection $devisEntrepreneurs;

    /**
     * Constructeur de l'entité Inspecteur.
     * 
     * Initialise les collections vides pour les relations OneToMany.
     */
    public function __construct()
    {
        $this->chantiers = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->devisEntrepreneurs = new ArrayCollection();
    }
    
    /**
     * Récupère tous les chantiers assignés à cet inspecteur.
     * 
     * @return Collection<int, Chantier> Collection des chantiers
     */
    public function getChantiers(): Collection
    {
        return $this->chantiers;
    }

    /**
     * Ajoute un chantier à la liste des chantiers de l'inspecteur.
     * 
     * @param Chantier $chantier Le chantier à ajouter
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function addChantier(Chantier $chantier): static
    {
        if (!$this->chantiers->contains($chantier)) {
            $this->chantiers->add($chantier);
            $chantier->setInspecteur($this);
        }
        return $this;
    }

    /**
     * Retire un chantier de la liste des chantiers de l'inspecteur.
     * 
     * @param Chantier $chantier Le chantier à retirer
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function removeChantier(Chantier $chantier): static
    {
        if ($this->chantiers->removeElement($chantier)) {
            if ($chantier->getInspecteur() === $this) {
                $chantier->setInspecteur(null);
            }
        }
        return $this;
    }

    /**
     * Récupère tous les documents associés à cet inspecteur.
     * 
     * @return Collection<int, Documents> Collection des documents
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    /**
     * Ajoute un document à la liste des documents de l'inspecteur.
     * 
     * @param Documents $document Le document à ajouter
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function addDocument(Documents $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setInspecteur($this);
        }
        return $this;
    }

    /**
     * Retire un document de la liste des documents de l'inspecteur.
     * 
     * @param Documents $document Le document à retirer
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function removeDocument(Documents $document): static
    {
        if ($this->documents->removeElement($document)) {
            if ($document->getInspecteur() === $this) {
                $document->setInspecteur(null);
            }
        }
        return $this;
    }

    /**
     * Récupère tous les devis d'entrepreneurs gérés par cet inspecteur.
     * 
     * @return Collection<int, DevisEntrepreneur> Collection des devis entrepreneurs
     */
    public function getDevisEntrepreneurs(): Collection
    {
        return $this->devisEntrepreneurs;
    }

    /**
     * Ajoute un devis entrepreneur à la liste des devis de l'inspecteur.
     * 
     * @param DevisEntrepreneur $devisEntrepreneur Le devis entrepreneur à ajouter
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function addDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if (!$this->devisEntrepreneurs->contains($devisEntrepreneur)) {
            $this->devisEntrepreneurs->add($devisEntrepreneur);
            $devisEntrepreneur->setInspecteur($this);
        }
        return $this;
    }

    /**
     * Retire un devis entrepreneur de la liste des devis de l'inspecteur.
     * 
     * @param DevisEntrepreneur $devisEntrepreneur Le devis entrepreneur à retirer
     * @return static L'instance courante pour le chaînage de méthodes
     */
    public function removeDevisEntrepreneur(DevisEntrepreneur $devisEntrepreneur): static
    {
        if ($this->devisEntrepreneurs->removeElement($devisEntrepreneur)) {
            if ($devisEntrepreneur->getInspecteur() === $this) {
                $devisEntrepreneur->setInspecteur(null);
            }
        }
        return $this;
    }
}
