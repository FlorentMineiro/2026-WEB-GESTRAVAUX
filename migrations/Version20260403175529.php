<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403175529 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avancement_chantier (id_avancement INT AUTO_INCREMENT NOT NULL, id_chantier INT NOT NULL, id_entrepreneur INT NOT NULL, pourcentage INT NOT NULL, date_mise_a_jour DATETIME NOT NULL, description LONGTEXT DEFAULT NULL, statut VARCHAR(50) DEFAULT \'En cours\' NOT NULL, INDEX IDX_B8479DA533B4CB63 (id_chantier), INDEX IDX_B8479DA5D14DE5D1 (id_entrepreneur), PRIMARY KEY(id_avancement)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE photo_avancement (id_photo INT AUTO_INCREMENT NOT NULL, id_avancement INT NOT NULL, nom_fichier VARCHAR(255) DEFAULT NULL, date_upload DATETIME NOT NULL, description LONGTEXT DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_214E9422C8A0FAFD (id_avancement), PRIMARY KEY(id_photo)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reception_chantier (id_reception INT AUTO_INCREMENT NOT NULL, id_chantier INT NOT NULL, id_inspecteur INT NOT NULL, date_reception DATETIME NOT NULL, statut VARCHAR(50) DEFAULT \'En attente\' NOT NULL, signature_base64 LONGTEXT DEFAULT NULL, observations LONGTEXT DEFAULT NULL, validation_date DATETIME DEFAULT NULL, INDEX IDX_CFA19AD233B4CB63 (id_chantier), INDEX IDX_CFA19AD2F14DEBA2 (id_inspecteur), PRIMARY KEY(id_reception)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reserve (id_reserve INT AUTO_INCREMENT NOT NULL, id_reception INT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, gravite VARCHAR(20) DEFAULT \'Mineure\' NOT NULL, statut VARCHAR(50) DEFAULT \'Ouverte\' NOT NULL, date_creation DATETIME NOT NULL, INDEX IDX_1FE0EA22D0E33908 (id_reception), PRIMARY KEY(id_reserve)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE avancement_chantier ADD CONSTRAINT FK_B8479DA533B4CB63 FOREIGN KEY (id_chantier) REFERENCES chantier (id_chantier)');
        $this->addSql('ALTER TABLE avancement_chantier ADD CONSTRAINT FK_B8479DA5D14DE5D1 FOREIGN KEY (id_entrepreneur) REFERENCES entrepreneur (id_entrepreneur)');
        $this->addSql('ALTER TABLE photo_avancement ADD CONSTRAINT FK_214E9422C8A0FAFD FOREIGN KEY (id_avancement) REFERENCES avancement_chantier (id_avancement)');
        $this->addSql('ALTER TABLE reception_chantier ADD CONSTRAINT FK_CFA19AD233B4CB63 FOREIGN KEY (id_chantier) REFERENCES chantier (id_chantier)');
        $this->addSql('ALTER TABLE reception_chantier ADD CONSTRAINT FK_CFA19AD2F14DEBA2 FOREIGN KEY (id_inspecteur) REFERENCES inspecteur (id_inspecteur)');
        $this->addSql('ALTER TABLE reserve ADD CONSTRAINT FK_1FE0EA22D0E33908 FOREIGN KEY (id_reception) REFERENCES reception_chantier (id_reception)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avancement_chantier DROP FOREIGN KEY FK_B8479DA533B4CB63');
        $this->addSql('ALTER TABLE avancement_chantier DROP FOREIGN KEY FK_B8479DA5D14DE5D1');
        $this->addSql('ALTER TABLE photo_avancement DROP FOREIGN KEY FK_214E9422C8A0FAFD');
        $this->addSql('ALTER TABLE reception_chantier DROP FOREIGN KEY FK_CFA19AD233B4CB63');
        $this->addSql('ALTER TABLE reception_chantier DROP FOREIGN KEY FK_CFA19AD2F14DEBA2');
        $this->addSql('ALTER TABLE reserve DROP FOREIGN KEY FK_1FE0EA22D0E33908');
        $this->addSql('DROP TABLE avancement_chantier');
        $this->addSql('DROP TABLE photo_avancement');
        $this->addSql('DROP TABLE reception_chantier');
        $this->addSql('DROP TABLE reserve');
    }
}
