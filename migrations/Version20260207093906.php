<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260207093906 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE devis_type DROP FOREIGN KEY FK_C30C36F62285CEAF');
        $this->addSql('ALTER TABLE devis_type CHANGE id_documents id_documents INT DEFAULT NULL');
        $this->addSql('ALTER TABLE devis_type ADD CONSTRAINT FK_C30C36F62285CEAF FOREIGN KEY (id_documents) REFERENCES documents (id_documents) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE devis_type DROP FOREIGN KEY FK_C30C36F62285CEAF');
        $this->addSql('ALTER TABLE devis_type CHANGE id_documents id_documents INT NOT NULL');
        $this->addSql('ALTER TABLE devis_type ADD CONSTRAINT FK_C30C36F62285CEAF FOREIGN KEY (id_documents) REFERENCES documents (id_documents)');
    }
}
