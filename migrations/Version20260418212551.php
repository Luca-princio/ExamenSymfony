<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260418212551 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE demande ADD COLUMN nom VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE demande ADD COLUMN description CLOB NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__demande AS SELECT id, fauteuil, accompagnant, rampe, date_heure FROM demande');
        $this->addSql('DROP TABLE demande');
        $this->addSql('CREATE TABLE demande (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, fauteuil BOOLEAN NOT NULL, accompagnant BOOLEAN NOT NULL, rampe BOOLEAN NOT NULL, date_heure DATETIME NOT NULL)');
        $this->addSql('INSERT INTO demande (id, fauteuil, accompagnant, rampe, date_heure) SELECT id, fauteuil, accompagnant, rampe, date_heure FROM __temp__demande');
        $this->addSql('DROP TABLE __temp__demande');
    }
}
