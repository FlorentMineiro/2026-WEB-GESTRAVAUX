<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260312090929 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix: Allow NULL values for devis_entrepreneur to avoid truncation error during migration.';
    }

    public function up(Schema $schema): void
    {
        // Supprime les colonnes de géolocalisation inutilisées si elles existent
        if ($schema->hasTable('bien')) {
            $table = $schema->getTable('bien');
            if ($table->hasColumn('latitude')) {
                $this->addSql('ALTER TABLE bien DROP latitude');
            }
            if ($table->hasColumn('longitude')) {
                $this->addSql('ALTER TABLE bien DROP longitude');
            }
        }

        if ($schema->hasTable('chantier')) {
            $table = $schema->getTable('chantier');
            if ($table->hasColumn('id_documents')) {
                $this->addSql('ALTER TABLE chantier DROP id_documents');
            }
        }

        // MODIFICATION ICI : On remplace "NOT NULL" par "DEFAULT NULL" pour éviter l'erreur de tronquage
        $this->addSql('ALTER TABLE devis_entrepreneur
            CHANGE id_inspecteur id_inspecteur INT DEFAULT NULL,
            CHANGE id_documents id_documents INT DEFAULT NULL,
            CHANGE montant_total montant_total NUMERIC(10, 2) DEFAULT NULL,
            CHANGE date_debut_travaux date_debut_travaux DATE DEFAULT NULL,
            CHANGE date_proposition date_proposition DATE DEFAULT NULL');

        $this->addSql('ALTER TABLE devis_entrepreneur_prestation CHANGE prix_unitaire prix_unitaire NUMERIC(10, 2) NOT NULL');

        // Mise à jour de la table entrepreneur pour la liaison utilisateur
        $this->addSql('ALTER TABLE entrepreneur ADD id_utilisateur INT DEFAULT NULL');
        
        if ($schema->hasTable('entrepreneur')) {
            $table = $schema->getTable('entrepreneur');
            if ($table->hasColumn('email_e')) {
                $this->addSql('ALTER TABLE entrepreneur DROP email_e');
            }
            if ($table->hasColumn('latitude')) {
                $this->addSql('ALTER TABLE entrepreneur DROP latitude');
            }
            if ($table->hasColumn('longitude')) {
                $this->addSql('ALTER TABLE entrepreneur DROP longitude');
            }
            if ($table->hasColumn('ville_e')) {
                $this->addSql('ALTER TABLE entrepreneur DROP ville_e');
            }
        }

        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e LONGTEXT NOT NULL, CHANGE prenom_e prenom_e LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE entrepreneur ADD CONSTRAINT FK_F28C90A350EAE44 FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F28C90A350EAE44 ON entrepreneur (id_utilisateur)');

        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p LONGTEXT NOT NULL, CHANGE prenom_p prenom_p LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bien ADD latitude DOUBLE PRECISION DEFAULT NULL, ADD longitude DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE chantier ADD id_documents INT DEFAULT NULL');
        $this->addSql('ALTER TABLE devis_entrepreneur CHANGE id_inspecteur id_inspecteur INT DEFAULT NULL, CHANGE id_documents id_documents INT DEFAULT NULL, CHANGE montant_total montant_total NUMERIC(10, 2) DEFAULT NULL, CHANGE date_debut_travaux date_debut_travaux DATE DEFAULT NULL, CHANGE date_proposition date_proposition DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation CHANGE prix_unitaire prix_unitaire NUMERIC(2, 2) NOT NULL');
        $this->addSql('ALTER TABLE entrepreneur DROP FOREIGN KEY FK_F28C90A350EAE44');
        $this->addSql('DROP INDEX UNIQ_F28C90A350EAE44 ON entrepreneur');
        $this->addSql('ALTER TABLE entrepreneur ADD email_e VARCHAR(150) NOT NULL, ADD latitude DOUBLE PRECISION DEFAULT NULL, ADD longitude DOUBLE PRECISION DEFAULT NULL, ADD ville_e VARCHAR(100) DEFAULT NULL, DROP id_utilisateur, CHANGE nom_e nom_e TINYTEXT NOT NULL, CHANGE prenom_e prenom_e TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p TINYTEXT NOT NULL, CHANGE prenom_p prenom_p TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles TINYTEXT NOT NULL');
    }
}
