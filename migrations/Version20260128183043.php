<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260128183043 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // Removed: CREATE TABLE messenger_messages (already exists)
        $this->addSql('ALTER TABLE bien CHANGE surface surface NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE devis_type CHANGE total_estime total_estime NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e LONGTEXT NOT NULL, CHANGE prenom_e prenom_e LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE prestation CHANGE prix_reference prix_reference NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p LONGTEXT NOT NULL, CHANGE prenom_p prenom_p LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        // Removed: DROP TABLE messenger_messages
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p TINYTEXT NOT NULL, CHANGE prenom_p prenom_p TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE bien CHANGE surface surface NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE prestation CHANGE prix_reference prix_reference NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e TINYTEXT NOT NULL, CHANGE prenom_e prenom_e TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE devis_type CHANGE total_estime total_estime NUMERIC(10, 2) NOT NULL');
    }
}
