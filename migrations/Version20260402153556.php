<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260402153556 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bien DROP latitude, DROP longitude');
        $this->addSql('ALTER TABLE chantier ADD id_devis_type INT DEFAULT NULL');
        $this->addSql('ALTER TABLE chantier ADD CONSTRAINT FK_636F27F66686B621 FOREIGN KEY (id_devis_type) REFERENCES devis_type (id_devistype)');
        $this->addSql('CREATE INDEX IDX_636F27F66686B621 ON chantier (id_devis_type)');
        $this->addSql('ALTER TABLE devis_entrepreneur ADD est_refuse TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation DROP FOREIGN KEY FKimuidr3ltdgwnxvtm31iik12r');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation DROP FOREIGN KEY FKirr8rlv1jy4den2fq950n1j6');
        $this->addSql('DROP INDEX FKimuidr3ltdgwnxvtm31iik12r ON devis_entrepreneur_prestation');
        $this->addSql('DROP INDEX FKirr8rlv1jy4den2fq950n1j6 ON devis_entrepreneur_prestation');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation DROP id_categorie_entrepreneur, DROP id_devisentrepreneur, DROP prix_unitaire');
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e LONGTEXT NOT NULL, CHANGE prenom_e prenom_e LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p LONGTEXT NOT NULL, CHANGE prenom_p prenom_p LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles JSON NOT NULL COMMENT \'(DC2Type:json)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bien ADD latitude DOUBLE PRECISION DEFAULT NULL, ADD longitude DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE chantier DROP FOREIGN KEY FK_636F27F66686B621');
        $this->addSql('DROP INDEX IDX_636F27F66686B621 ON chantier');
        $this->addSql('ALTER TABLE chantier DROP id_devis_type');
        $this->addSql('ALTER TABLE devis_entrepreneur DROP est_refuse');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation ADD id_categorie_entrepreneur INT NOT NULL, ADD id_devisentrepreneur INT NOT NULL, ADD prix_unitaire NUMERIC(2, 2) NOT NULL');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation ADD CONSTRAINT FKimuidr3ltdgwnxvtm31iik12r FOREIGN KEY (id_categorie_entrepreneur) REFERENCES categorie_e (id_categorie_entrepreneur)');
        $this->addSql('ALTER TABLE devis_entrepreneur_prestation ADD CONSTRAINT FKirr8rlv1jy4den2fq950n1j6 FOREIGN KEY (id_devisentrepreneur) REFERENCES devis_entrepreneur (id_devisentrepreneur)');
        $this->addSql('CREATE INDEX FKimuidr3ltdgwnxvtm31iik12r ON devis_entrepreneur_prestation (id_categorie_entrepreneur)');
        $this->addSql('CREATE INDEX FKirr8rlv1jy4den2fq950n1j6 ON devis_entrepreneur_prestation (id_devisentrepreneur)');
        $this->addSql('ALTER TABLE entrepreneur CHANGE nom_e nom_e TINYTEXT NOT NULL, CHANGE prenom_e prenom_e TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE proprietaire CHANGE nom_p nom_p TINYTEXT NOT NULL, CHANGE prenom_p prenom_p TINYTEXT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur CHANGE roles roles TINYTEXT NOT NULL');
    }
}
