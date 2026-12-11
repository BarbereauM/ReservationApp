<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204084456 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE activite ADD type VARCHAR(30) NOT NULL');
        $this->addSql('ALTER TABLE activite DROP id_activite');
        $this->addSql('ALTER TABLE activite ALTER description TYPE TEXT');
        $this->addSql('ALTER TABLE activite ALTER niveau TYPE VARCHAR(30)');
        $this->addSql('ALTER TABLE activite ALTER duree TYPE INT USING (EXTRACT(EPOCH FROM duree) / 60)::int');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE activite ADD id_activite INT NOT NULL');
        $this->addSql('ALTER TABLE activite DROP type');
        $this->addSql('ALTER TABLE activite ALTER description TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE activite ALTER niveau TYPE INT');
        $this->addSql('ALTER TABLE activite ALTER duree TYPE TIME(0) WITHOUT TIME ZONE');
    }
}
