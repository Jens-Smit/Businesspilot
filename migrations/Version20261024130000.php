<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Marketing Pilot: Themen-Vorschlaege (Beitragsplan) und Marketing-Beitraege.
 */
final class Version20261024130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Marketing Pilot: Tabellen marketing_topic und marketing_post anlegen.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE marketing_topic (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description CLOB NOT NULL, audience VARCHAR(255) DEFAULT NULL, keywords VARCHAR(255) DEFAULT NULL, timing VARCHAR(100) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE marketing_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, channel VARCHAR(20) NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, image_prompt CLOB DEFAULT NULL, image_url VARCHAR(255) DEFAULT NULL, planned_at DATETIME DEFAULT NULL, status VARCHAR(20) NOT NULL, published_at DATETIME DEFAULT NULL, error_message CLOB DEFAULT NULL, published_url VARCHAR(500) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, topic_id INTEGER DEFAULT NULL, CONSTRAINT FK_D02897DEDBB1F64 FOREIGN KEY (topic_id) REFERENCES marketing_topic (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_D02897DE7B00651C ON marketing_post (status)');
        $this->addSql('CREATE INDEX IDX_D02897DE74C3A5A ON marketing_post (planned_at)');
        $this->addSql('CREATE INDEX IDX_D02897DEDBB1F64 ON marketing_post (topic_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE marketing_post');
        $this->addSql('DROP TABLE marketing_topic');
    }
}
