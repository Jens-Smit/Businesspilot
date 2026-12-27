<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226181900 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        if ($this->connection->getDatabasePlatform() instanceof PostgreSQLPlatform) {
            $this->addSql('ALTER INDEX IDX_D02897DE7B00651C RENAME TO IDX_D8AD8ED57B00651C');
            $this->addSql('ALTER INDEX IDX_D02897DE74C3A5A RENAME TO IDX_D8AD8ED5F35A78CE');
            $this->addSql('ALTER INDEX IDX_D02897DEDBB1F64 RENAME TO IDX_D8AD8ED51F55203D');
            $this->addSql('ALTER INDEX IDX_C742E1B1700040C RENAME TO IDX_1B40AE7700047D2');
            $this->addSql('ALTER INDEX UNIQ_1D8D864F652AA10C RENAME TO UNIQ_28D5B5AB9F75D7B0');
            $this->addSql('ALTER INDEX IDX_E9A6A51537A1329 RENAME TO IDX_B883883537A1329');
            $this->addSql('ALTER INDEX IDX_E9A6A517B00651C3E4AD1B3 RENAME TO IDX_B8838837B00651C3E4AD1B3');
            $this->addSql('ALTER INDEX IDX_E9A6A5177000040C RENAME TO IDX_B883883700047D2');
            $this->addSql('ALTER INDEX IDX_A5026AA37B00651C RENAME TO IDX_1F5A4D537B00651C');
            $this->addSql('ALTER INDEX IDX_A5026AA3F5B6117B RENAME TO IDX_1F5A4D534DA12D5');
            $this->addSql('ALTER INDEX IDX_A5026AA39395C3F3 RENAME TO IDX_1F5A4D539395C3F3');
            $this->addSql('ALTER TABLE marketing_post RENAME CONSTRAINT FK_D02897DEDBB1F64 TO FK_D8AD8ED51F55203D');
            $this->addSql('ALTER TABLE support_issue_draft RENAME CONSTRAINT FK_C742E1B1700040C TO FK_1B40AE7700047D2');
            $this->addSql('ALTER TABLE support_message RENAME CONSTRAINT FK_E9A6A5177000040C TO FK_B883883700047D2');
            $this->addSql('ALTER TABLE support_ticket RENAME CONSTRAINT FK_A5026AA39395C3F3 TO FK_1F5A4D539395C3F3');
            return;
        }

        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__marketing_post AS SELECT id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id FROM marketing_post');
        $this->addSql('DROP TABLE marketing_post');
        $this->addSql('CREATE TABLE marketing_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, channel VARCHAR(20) NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, image_prompt CLOB DEFAULT NULL, image_url VARCHAR(255) DEFAULT NULL, planned_at DATETIME DEFAULT NULL, status VARCHAR(20) NOT NULL, published_at DATETIME DEFAULT NULL, error_message CLOB DEFAULT NULL, published_url VARCHAR(500) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, topic_id INTEGER DEFAULT NULL, CONSTRAINT FK_D02897DEDBB1F64 FOREIGN KEY (topic_id) REFERENCES marketing_topic (id) ON UPDATE NO ACTION ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO marketing_post (id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id) SELECT id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id FROM __temp__marketing_post');
        $this->addSql('DROP TABLE __temp__marketing_post');
        $this->addSql('CREATE INDEX IDX_D8AD8ED57B00651C ON marketing_post (status)');
        $this->addSql('CREATE INDEX IDX_D8AD8ED5F35A78CE ON marketing_post (planned_at)');
        $this->addSql('CREATE INDEX IDX_D8AD8ED51F55203D ON marketing_post (topic_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_issue_draft AS SELECT id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id FROM support_issue_draft');
        $this->addSql('DROP TABLE support_issue_draft');
        $this->addSql('CREATE TABLE support_issue_draft (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, body CLOB NOT NULL, labels CLOB NOT NULL, issue_type VARCHAR(30) DEFAULT NULL, status VARCHAR(30) NOT NULL, github_url VARCHAR(255) DEFAULT NULL, github_number INTEGER DEFAULT NULL, created_at DATETIME NOT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_C742E1B1700040C FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_issue_draft (id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id) SELECT id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id FROM __temp__support_issue_draft');
        $this->addSql('DROP TABLE __temp__support_issue_draft');
        $this->addSql('CREATE INDEX IDX_1B40AE7700047D2 ON support_issue_draft (ticket_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_knowledge AS SELECT id, title, category, content, pinned, source, external_id, updated_at FROM support_knowledge');
        $this->addSql('DROP TABLE support_knowledge');
        $this->addSql('CREATE TABLE support_knowledge (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, category VARCHAR(150) DEFAULT NULL, content CLOB NOT NULL, pinned BOOLEAN DEFAULT 0 NOT NULL, source VARCHAR(30) DEFAULT \'manual\' NOT NULL, external_id VARCHAR(255) DEFAULT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO support_knowledge (id, title, category, content, pinned, source, external_id, updated_at) SELECT id, title, category, content, pinned, source, external_id, updated_at FROM __temp__support_knowledge');
        $this->addSql('DROP TABLE __temp__support_knowledge');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_28D5B5AB9F75D7B0 ON support_knowledge (external_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_message AS SELECT id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id FROM support_message');
        $this->addSql('DROP TABLE support_message');
        $this->addSql('CREATE TABLE support_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, direction VARCHAR(20) NOT NULL, status VARCHAR(30) NOT NULL, subject VARCHAR(500) NOT NULL, body CLOB NOT NULL, from_address VARCHAR(255) DEFAULT NULL, to_address VARCHAR(255) DEFAULT NULL, message_id VARCHAR(255) DEFAULT NULL, in_reply_to VARCHAR(255) DEFAULT NULL, ai_generated BOOLEAN DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, sent_at DATETIME DEFAULT NULL, read_at DATETIME DEFAULT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_E9A6A5177000040C FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_message (id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id) SELECT id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id FROM __temp__support_message');
        $this->addSql('DROP TABLE __temp__support_message');
        $this->addSql('CREATE INDEX IDX_B883883537A1329 ON support_message (message_id)');
        $this->addSql('CREATE INDEX IDX_B8838837B00651C3E4AD1B3 ON support_message (status, direction)');
        $this->addSql('CREATE INDEX IDX_B883883700047D2 ON support_message (ticket_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_ticket AS SELECT id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id FROM support_ticket');
        $this->addSql('DROP TABLE support_ticket');
        $this->addSql('CREATE TABLE support_ticket (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, subject VARCHAR(500) NOT NULL, requester_email VARCHAR(255) NOT NULL, requester_name VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, priority VARCHAR(20) NOT NULL, assignee VARCHAR(100) DEFAULT NULL, ai_category VARCHAR(100) DEFAULT NULL, ai_summary CLOB DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, closed_at DATETIME DEFAULT NULL, customer_id INTEGER DEFAULT NULL, CONSTRAINT FK_A5026AA39395C3F3 FOREIGN KEY (customer_id) REFERENCES customer (id) ON UPDATE NO ACTION ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_ticket (id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id) SELECT id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id FROM __temp__support_ticket');
        $this->addSql('DROP TABLE __temp__support_ticket');
        $this->addSql('CREATE INDEX IDX_1F5A4D537B00651C ON support_ticket (status)');
        $this->addSql('CREATE INDEX IDX_1F5A4D534DA12D5 ON support_ticket (requester_email)');
        $this->addSql('CREATE INDEX IDX_1F5A4D539395C3F3 ON support_ticket (customer_id)');
    }

    public function down(Schema $schema): void
    {
        if ($this->connection->getDatabasePlatform() instanceof PostgreSQLPlatform) {
            $this->addSql('ALTER INDEX IDX_D8AD8ED57B00651C RENAME TO IDX_D02897DE7B00651C');
            $this->addSql('ALTER INDEX IDX_D8AD8ED5F35A78CE RENAME TO IDX_D02897DE74C3A5A');
            $this->addSql('ALTER INDEX IDX_D8AD8ED51F55203D RENAME TO IDX_D02897DEDBB1F64');
            $this->addSql('ALTER INDEX IDX_1B40AE7700047D2 RENAME TO IDX_C742E1B1700040C');
            $this->addSql('ALTER INDEX UNIQ_28D5B5AB9F75D7B0 RENAME TO UNIQ_1D8D864F652AA10C');
            $this->addSql('ALTER INDEX IDX_B883883537A1329 RENAME TO IDX_E9A6A51537A1329');
            $this->addSql('ALTER INDEX IDX_B8838837B00651C3E4AD1B3 RENAME TO IDX_E9A6A517B00651C3E4AD1B3');
            $this->addSql('ALTER INDEX IDX_B883883700047D2 RENAME TO IDX_E9A6A5177000040C');
            $this->addSql('ALTER INDEX IDX_1F5A4D537B00651C RENAME TO IDX_A5026AA37B00651C');
            $this->addSql('ALTER INDEX IDX_1F5A4D534DA12D5 RENAME TO IDX_A5026AA3F5B6117B');
            $this->addSql('ALTER INDEX IDX_1F5A4D539395C3F3 RENAME TO IDX_A5026AA39395C3F3');
            $this->addSql('ALTER TABLE marketing_post RENAME CONSTRAINT FK_D8AD8ED51F55203D TO FK_D02897DEDBB1F64');
            $this->addSql('ALTER TABLE support_issue_draft RENAME CONSTRAINT FK_1B40AE7700047D2 TO FK_C742E1B1700040C');
            $this->addSql('ALTER TABLE support_message RENAME CONSTRAINT FK_B883883700047D2 TO FK_E9A6A5177000040C');
            $this->addSql('ALTER TABLE support_ticket RENAME CONSTRAINT FK_1F5A4D539395C3F3 TO FK_A5026AA39395C3F3');
            return;
        }

        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__marketing_post AS SELECT id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id FROM marketing_post');
        $this->addSql('DROP TABLE marketing_post');
        $this->addSql('CREATE TABLE marketing_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, channel VARCHAR(20) NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, image_prompt CLOB DEFAULT NULL, image_url VARCHAR(255) DEFAULT NULL, planned_at DATETIME DEFAULT NULL, status VARCHAR(20) NOT NULL, published_at DATETIME DEFAULT NULL, error_message CLOB DEFAULT NULL, published_url VARCHAR(500) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, topic_id INTEGER DEFAULT NULL, CONSTRAINT FK_D8AD8ED51F55203D FOREIGN KEY (topic_id) REFERENCES marketing_topic (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO marketing_post (id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id) SELECT id, channel, title, content, image_prompt, image_url, planned_at, status, published_at, error_message, published_url, created_at, updated_at, topic_id FROM __temp__marketing_post');
        $this->addSql('DROP TABLE __temp__marketing_post');
        $this->addSql('CREATE INDEX IDX_D02897DEDBB1F64 ON marketing_post (topic_id)');
        $this->addSql('CREATE INDEX IDX_D02897DE74C3A5A ON marketing_post (planned_at)');
        $this->addSql('CREATE INDEX IDX_D02897DE7B00651C ON marketing_post (status)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_issue_draft AS SELECT id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id FROM support_issue_draft');
        $this->addSql('DROP TABLE support_issue_draft');
        $this->addSql('CREATE TABLE support_issue_draft (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, body CLOB NOT NULL, labels CLOB NOT NULL, issue_type VARCHAR(30) DEFAULT NULL, status VARCHAR(30) NOT NULL, github_url VARCHAR(255) DEFAULT NULL, github_number INTEGER DEFAULT NULL, created_at DATETIME NOT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_1B40AE7700047D2 FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_issue_draft (id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id) SELECT id, title, body, labels, issue_type, status, github_url, github_number, created_at, decided_at, ticket_id FROM __temp__support_issue_draft');
        $this->addSql('DROP TABLE __temp__support_issue_draft');
        $this->addSql('CREATE INDEX IDX_C742E1B1700040C ON support_issue_draft (ticket_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_knowledge AS SELECT id, title, category, content, pinned, source, external_id, updated_at FROM support_knowledge');
        $this->addSql('DROP TABLE support_knowledge');
        $this->addSql('CREATE TABLE support_knowledge (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, category VARCHAR(150) DEFAULT NULL, content CLOB NOT NULL, pinned BOOLEAN DEFAULT 0 NOT NULL, source VARCHAR(30) DEFAULT \'manual\' NOT NULL, external_id VARCHAR(255) DEFAULT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO support_knowledge (id, title, category, content, pinned, source, external_id, updated_at) SELECT id, title, category, content, pinned, source, external_id, updated_at FROM __temp__support_knowledge');
        $this->addSql('DROP TABLE __temp__support_knowledge');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1D8D864F652AA10C ON support_knowledge (external_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_message AS SELECT id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id FROM support_message');
        $this->addSql('DROP TABLE support_message');
        $this->addSql('CREATE TABLE support_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, direction VARCHAR(20) NOT NULL, status VARCHAR(30) NOT NULL, subject VARCHAR(500) NOT NULL, body CLOB NOT NULL, from_address VARCHAR(255) DEFAULT NULL, to_address VARCHAR(255) DEFAULT NULL, message_id VARCHAR(255) DEFAULT NULL, in_reply_to VARCHAR(255) DEFAULT NULL, ai_generated BOOLEAN DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, sent_at DATETIME DEFAULT NULL, read_at DATETIME DEFAULT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_B883883700047D2 FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_message (id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id) SELECT id, direction, status, subject, body, from_address, to_address, message_id, in_reply_to, ai_generated, created_at, sent_at, read_at, decided_at, ticket_id FROM __temp__support_message');
        $this->addSql('DROP TABLE __temp__support_message');
        $this->addSql('CREATE INDEX IDX_E9A6A5177000040C ON support_message (ticket_id)');
        $this->addSql('CREATE INDEX IDX_E9A6A517B00651C3E4AD1B3 ON support_message (status, direction)');
        $this->addSql('CREATE INDEX IDX_E9A6A51537A1329 ON support_message (message_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__support_ticket AS SELECT id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id FROM support_ticket');
        $this->addSql('DROP TABLE support_ticket');
        $this->addSql('CREATE TABLE support_ticket (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, subject VARCHAR(500) NOT NULL, requester_email VARCHAR(255) NOT NULL, requester_name VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, priority VARCHAR(20) NOT NULL, assignee VARCHAR(100) DEFAULT NULL, ai_category VARCHAR(100) DEFAULT NULL, ai_summary CLOB DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, closed_at DATETIME DEFAULT NULL, customer_id INTEGER DEFAULT NULL, CONSTRAINT FK_1F5A4D539395C3F3 FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO support_ticket (id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id) SELECT id, subject, requester_email, requester_name, status, priority, assignee, ai_category, ai_summary, created_at, updated_at, closed_at, customer_id FROM __temp__support_ticket');
        $this->addSql('DROP TABLE __temp__support_ticket');
        $this->addSql('CREATE INDEX IDX_A5026AA39395C3F3 ON support_ticket (customer_id)');
        $this->addSql('CREATE INDEX IDX_A5026AA3F5B6117B ON support_ticket (requester_email)');
        $this->addSql('CREATE INDEX IDX_A5026AA37B00651C ON support_ticket (status)');
    }
}
