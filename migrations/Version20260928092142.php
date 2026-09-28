<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260928092142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE riddle ADD treasure_hunt_id INT NOT NULL');
        $this->addSql('ALTER TABLE riddle ADD CONSTRAINT FK_6C00AA819E2B9CCD FOREIGN KEY (treasure_hunt_id) REFERENCES treasure_hunt (id) NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_6C00AA819E2B9CCD ON riddle (treasure_hunt_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE riddle DROP CONSTRAINT FK_6C00AA819E2B9CCD');
        $this->addSql('DROP INDEX IDX_6C00AA819E2B9CCD');
        $this->addSql('ALTER TABLE riddle DROP treasure_hunt_id');
    }
}
