<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226192649 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE voice_session (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, status VARCHAR(20) NOT NULL, audio_file VARCHAR(100) DEFAULT NULL, mime_type VARCHAR(50) DEFAULT NULL, transcript CLOB DEFAULT NULL, created_at DATETIME NOT NULL, transcribed_at DATETIME DEFAULT NULL, meeting_id INTEGER NOT NULL, CONSTRAINT FK_89302E4767433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_89302E4767433D9C7B00651C ON voice_session (meeting_id, status)');
        $this->addSql('CREATE INDEX IDX_89302E4767433D9C ON voice_session (meeting_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE voice_session');
    }
}
