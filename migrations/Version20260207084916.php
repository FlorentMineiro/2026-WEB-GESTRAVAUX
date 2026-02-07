<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260207084916 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // Vérifier si la table messenger_messages existe avant de la créer
        if (!$schema->hasTable('messenger_messages')) {
            $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        }
        $this->addSql('ALTER TABLE bien CHANGE surface surface NUMERIC(10, 2) NOT NULL');
        
        // Supprimer la relation documents depuis chantier si elle existe
        $chantierTable = $schema->getTable('chantier');
        if ($chantierTable->hasColumn('id_documents')) {
            if ($chantierTable->hasForeignKey('FK_636F27F62285CEAF')) {
                $this->addSql('ALTER TABLE chantier DROP FOREIGN KEY FK_636F27F62285CEAF');
            }
            if ($chantierTable->hasIndex('IDX_636F27F62285CEAF')) {
                $this->addSql('DROP INDEX IDX_636F27F62285CEAF ON chantier');
            }
            $this->addSql('ALTER TABLE chantier DROP id_documents');
        }
        
        $this->addSql('ALTER TABLE devis_type CHANGE total_estime total_estime NUMERIC(10, 2) NOT NULL');
        
        // Ajouter la relation chantier dans documents si elle n'existe pas
        $documentsTable = $schema->getTable('documents');
        if (!$documentsTable->hasColumn('id_chantier')) {
            $this->addSql('ALTER TABLE documents ADD id_chantier INT NOT NULL');
            $this->addSql('ALTER TABLE documents ADD CONSTRAINT FK_A2B0728833B4CB63 FOREIGN KEY (id_chantier) REFERENCES chantier (id_chantier)');
            $this->addSql('CREATE INDEX IDX_A2B0728833B4CB63 ON documents (id_chantier)');
        }
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e LONGTEXT NOT NULL, CHANGE prenom_e prenom_e LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE prestation CHANGE prix_reference prix_reference NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p LONGTEXT NOT NULL, CHANGE prenom_p prenom_p LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE bien CHANGE surface surface NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE chantier ADD id_documents INT NOT NULL');
        $this->addSql('ALTER TABLE chantier ADD CONSTRAINT FK_636F27F62285CEAF FOREIGN KEY (id_documents) REFERENCES documents (id_documents)');
        $this->addSql('CREATE INDEX IDX_636F27F62285CEAF ON chantier (id_documents)');
        $this->addSql('ALTER TABLE devis_type CHANGE total_estime total_estime NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE documents DROP FOREIGN KEY FK_A2B0728833B4CB63');
        $this->addSql('DROP INDEX IDX_A2B0728833B4CB63 ON documents');
        $this->addSql('ALTER TABLE documents DROP id_chantier');
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e TINYTEXT NOT NULL, CHANGE prenom_e prenom_e TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE prestation CHANGE prix_reference prix_reference NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p TINYTEXT NOT NULL, CHANGE prenom_p prenom_p TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles TINYTEXT NOT NULL');
    }
}
