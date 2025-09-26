<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250926063957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE project ADD status VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD start_date DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD completion_date DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD team_size INT DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD role VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD results TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD lessons_learned TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD demo_link VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE project DROP status');
        $this->addSql('ALTER TABLE project DROP start_date');
        $this->addSql('ALTER TABLE project DROP completion_date');
        $this->addSql('ALTER TABLE project DROP team_size');
        $this->addSql('ALTER TABLE project DROP role');
        $this->addSql('ALTER TABLE project DROP results');
        $this->addSql('ALTER TABLE project DROP lessons_learned');
        $this->addSql('ALTER TABLE project DROP demo_link');
    }
}
