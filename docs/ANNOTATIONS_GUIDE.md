# Guide des Annotations PHPDoc - IMMOSYNC

Ce document récapitule les annotations ajoutées dans le projet et fournit des patterns pour les entités restantes.

## ✅ Fichiers Complètement Annotés

### Controllers
- ✅ `HomeController.php` - Page d'accueil avec choix des rôles
- ✅ `InspectorController.php` - Tableau de bord et détails des chantiers
- ✅ `RegistrationController.php` - Inscription des nouveaux utilisateurs
- ✅ `SecurityController.php` - Connexion et déconnexion

### Entities
- ✅ `Utilisateur.php` - Gestion des comptes utilisateurs avec authentification
- ✅ `Inspecteur.php` - Profils des inspecteurs et relations

### Repositories
- ✅ `UtilisateurRepository.php` - Requêtes utilisateurs avec upgrade automatique des mots de passe
- ✅ `InspecteurRepository.php` - Requêtes pour trouver les inspecteurs
- ✅ `ChantierRepository.php` - Requêtes sur les chantiers

### Templates
- ✅ `base.html.twig` - Template de base avec blocs réutilisables
- ✅ `home/index.html.twig` - Page d'accueil avec cartes des rôles
- ✅ `inspector/inspector.html.twig` - Liste des chantiers de l'inspecteur
- ✅ `security/login.html.twig` - Formulaire de connexion sécurisée
- ✅ `registration/register.html.twig` - Formulaire d'inscription

---

## 📋 Patterns d'Annotations PHPDoc

### Pour les Getters (Accesseurs)
```php
/**
 * Récupère [description de la propriété].
 * 
 * @return Type|null [Description du retour]
 */
public function getNomPropriete(): ?Type
{
    return $this->nomPropriete;
}
```

### Pour les Setters (Mutateurs)
```php
/**
 * Définit [description de la propriété].
 * 
 * @param Type $nomPropriete [Description du paramètre]
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function setNomPropriete(Type $nomPropriete): static
{
    $this->nomPropriete = $nomPropriete;
    return $this;
}
```

### Pour les Relations OneToMany (Collections)
```php
/**
 * Récupère tous les [entité liée] associés à [entité courante].
 * 
 * @return Collection<int, EntiteLiee> Collection des [entité liée]
 */
public function getEntitesLiees(): Collection
{
    return $this->entitesLiees;
}

/**
 * Ajoute un(e) [entité liée] à la liste.
 * 
 * @param EntiteLiee $entiteLiee L'entité à ajouter
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function addEntiteLiee(EntiteLiee $entiteLiee): static
{
    if (!$this->entitesLiees->contains($entiteLiee)) {
        $this->entitesLiees->add($entiteLiee);
        $entiteLiee->setEntiteParente($this);
    }
    return $this;
}

/**
 * Retire un(e) [entité liée] de la liste.
 * 
 * @param EntiteLiee $entiteLiee L'entité à retirer
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function removeEntiteLiee(EntiteLiee $entiteLiee): static
{
    if ($this->entitesLiees->removeElement($entiteLiee)) {
        if ($entiteLiee->getEntiteParente() === $this) {
            $entiteLiee->setEntiteParente(null);
        }
    }
    return $this;
}
```

### Pour les Relations ManyToOne
```php
/**
 * Récupère l'entité parente associée.
 * 
 * @return EntiteParente|null L'entité parente ou null
 */
public function getEntiteParente(): ?EntiteParente
{
    return $this->entiteParente;
}

/**
 * Définit l'entité parente.
 * 
 * @param EntiteParente|null $entiteParente L'entité parente à associer
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function setEntiteParente(?EntiteParente $entiteParente): static
{
    $this->entiteParente = $entiteParente;
    return $this;
}
```

### Pour les Constructeurs
```php
/**
 * Constructeur de l'entité [Nom].
 * 
 * Initialise les collections vides pour les relations OneToMany.
 */
public function __construct()
{
    $this->collection1 = new ArrayCollection();
    $this->collection2 = new ArrayCollection();
}
```

---

## 🔧 Entités à Annoter

Voici la liste des entités restantes à annoter en suivant les patterns ci-dessus :

### 1. Chantier.php
- Getters/Setters : `dateCreation`, `estTermine`
- Relations ManyToOne : `proprietaire`, `bien`, `documents`, `inspecteur`
- Relations OneToMany : `devisEntrepreneurs`
- Méthode métier : `getDisplayName()` (format nom d'affichage du chantier)

### 2. Bien.php
- Getters/Setters : `surface`, `adresseB`, `villeB`, `codePostalB`
- Relations ManyToOne : `proprietaire`
- Relations OneToMany : `chantiers`

### 3. Proprietaire.php
- Getters/Setters : `nomP`, `prenomP`, `emailP`, `telP`
- Relations OneToMany : `chantiers`, `biens`

### 4. Entrepreneur.php
- Getters/Setters : `nomE`, `prenomE`, `emailE`, `adresseE`, `telE`, `codePostal_E`
- Relations ManyToOne : `categorie`
- Relations OneToMany : `devisEntrepreneurs`

### 5. Documents.php
- Getters/Setters : `nomFichier`, `typeFichier`, `date_upload`, `chemin_stockage`
- Relations ManyToOne : `inspecteur`
- Relations OneToMany : `chantiers`

### 6. DevisEntrepreneur.php
- Getters/Setters : `montant_total`, `date_debut_travaux`, `date_proposition`, `estValide`
- Relations ManyToOne : `entrepreneur`, `inspecteur`, `documents`, `chantier`

### 7. CategorieE.php
- Getters/Setters : `libelle`
- Relations OneToMany : `entrepreneurs`, `prestations`

### 8. Prestation.php
- Getters/Setters : `libellePresta`, `prixReference`
- Relations ManyToOne : `categorieEntrepreneur`
- Relations OneToMany : `devisTypePrestations`, `devisEntrepreneurPrestations`

### 9. DevisType.php
- Getters/Setters : `total_estime`
- Relations ManyToOne : `inspecteur`, `documents`, `chantier`
- Relations OneToMany : `devisTypePrestations`

### 10. DevisTypePrestation.php
- Getters/Setters : `quantiteP`
- Relations ManyToOne (clés composites) : `categorieEntrepreneur`, `prestation`, `devisType`

### 11. DevisEntrepreneurPrestation.php
- Getters/Setters : `quantite`, `prix_unitaire`
- Relations ManyToOne (clés composites) : `categorieEntrepreneur`, `prestation`, `devisEntrepreneur`

---

## 📝 Exemples Concrets d'Annotations par Entité

### Exemple pour Chantier
```php
/**
 * Récupère la date de création du chantier.
 * 
 * @return \DateTime|null La date de création
 */
public function getDateCreation(): ?\DateTime
{
    return $this->date_creation;
}

/**
 * Définit la date de création du chantier.
 * 
 * @param \DateTime $date_creation La date de création
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function setDateCreation(\DateTime $date_creation): static
{
    $this->date_creation = $date_creation;
    return $this;
}

/**
 * Vérifie si le chantier est terminé.
 * 
 * @return bool|null True si le chantier est terminé, false sinon
 */
public function isEstTermine(): ?bool
{
    return $this->estTermine;
}

/**
 * Définit si le chantier est terminé.
 * 
 * @param bool $estTermine True pour marquer le chantier comme terminé
 * @return static L'instance courante pour le chaînage de méthodes
 */
public function setEstTermine(bool $estTermine): static
{
    $this->estTermine = $estTermine;
    return $this;
}

/**
 * Génère un nom d'affichage lisible pour le chantier.
 * 
 * Combine la ville du bien et le nom du propriétaire pour créer
 * un identifiant unique et compréhensible (ex: "Chantier Paris - Dupont").
 * 
 * @return string Le nom d'affichage formaté du chantier
 */
public function getDisplayName(): string
{
    return sprintf("Chantier %s - %s",
        $this->getBien()->getVilleB(),
        $this->getProprietaire()->getNomP()
    );
}
```

### Exemple pour Proprietaire
```php
/**
 * Récupère le nom de famille du propriétaire.
 * 
 * @return string|null Le nom du propriétaire
 */
public function getNomP(): ?string
{
    return $this->nomP;
}

/**
 * Récupère le numéro de téléphone du propriétaire.
 * 
 * @return int|null Le numéro de téléphone
 */
public function getTelP(): ?int
{
    return $this->telP;
}

/**
 * Récupère tous les biens immobiliers du propriétaire.
 * 
 * @return Collection<int, Bien> Collection des biens
 */
public function getBiens(): Collection
{
    return $this->biens;
}
```

---

## 🎨 Commentaires Twig

Pour les templates Twig, utilisez la syntaxe `{# commentaire #}` :

```twig
{# 
   Description générale du template sur plusieurs lignes
   Explique le rôle et le contexte
#}

{# Commentaire court sur une seule ligne #}

{# Section importante : description de la section #}
<div class="container">
    {# Boucle sur les éléments #}
    {% for item in items %}
        {# Affichage de chaque élément #}
        {{ item.name }}
    {% endfor %}
</div>
```

---

## ✨ Bonnes Pratiques

1. **Cohérence** : Utilisez toujours le même format pour les mêmes types de méthodes
2. **Clarté** : Expliquez le rôle métier, pas seulement le code
3. **Concision** : Soyez précis sans être verbeux
4. **PHPDoc** : Respectez le format @param, @return, @throws
5. **Français** : Toutes les annotations sont en français pour ce projet
6. **Relations** : Précisez toujours le type de relation (OneToMany, ManyToOne)
7. **Collections** : Utilisez la notation `Collection<int, EntiteName>`

---

## 📚 Références

- [Documentation Symfony Doctrine](https://symfony.com/doc/current/doctrine.html)
- [PHPDoc Documentation](https://docs.phpdoc.org/)
- [Twig Documentation](https://twig.symfony.com/)

---

## ⚡ Résumé des Tâches Complétées

✅ **Controllers** : 4/4 annotés (100%)
✅ **Repositories** : 3 principaux annotés
✅ **Entities** : 2/13 complètement annotés (Utilisateur, Inspecteur)
✅ **Templates** : 5/5 annotés (100%)

📝 **Restant** : 11 entités à annoter selon les patterns ci-dessus
