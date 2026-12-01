<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261127095631 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE activite ADD id_activite INT NOT NULL');
        $this->addSql('ALTER TABLE entraineur ADD id_entraineur INT NOT NULL');
        $this->addSql('ALTER TABLE entraineur ADD encadrer VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE seance ALTER date_debut TYPE DATE');
        $this->addSql('ALTER TABLE seance ALTER date_fin TYPE DATE');
        $this->addSql('ALTER TABLE seance ALTER motif_annulation SET NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1D1C63B3E7927C74 ON utilisateur (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE activite DROP id_activite');
        $this->addSql('ALTER TABLE entraineur DROP id_entraineur');
        $this->addSql('ALTER TABLE entraineur DROP encadrer');
        $this->addSql('ALTER TABLE seance ALTER date_debut TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE seance ALTER date_fin TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE seance ALTER motif_annulation DROP NOT NULL');
        $this->addSql('DROP INDEX UNIQ_1D1C63B3E7927C74');
    }
}
