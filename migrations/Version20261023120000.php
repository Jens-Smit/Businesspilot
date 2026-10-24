<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Support Pilot: Tickets, Nachrichten, GitHub-Issue-Entwuerfe und Support-Wissensbasis.
 */
final class Version20261023120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Support Pilot: Tabellen support_ticket, support_message, support_issue_draft und support_knowledge anlegen.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE support_ticket (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, subject VARCHAR(500) NOT NULL, requester_email VARCHAR(255) NOT NULL, requester_name VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, priority VARCHAR(20) NOT NULL, assignee VARCHAR(100) DEFAULT NULL, ai_category VARCHAR(100) DEFAULT NULL, ai_summary CLOB DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, closed_at DATETIME DEFAULT NULL, customer_id INTEGER DEFAULT NULL, CONSTRAINT FK_A5026AA39395C3F3 FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_A5026AA37B00651C ON support_ticket (status)');
        $this->addSql('CREATE INDEX IDX_A5026AA3F5B6117B ON support_ticket (requester_email)');
        $this->addSql('CREATE INDEX IDX_A5026AA39395C3F3 ON support_ticket (customer_id)');
        $this->addSql('CREATE TABLE support_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, direction VARCHAR(20) NOT NULL, status VARCHAR(30) NOT NULL, subject VARCHAR(500) NOT NULL, body CLOB NOT NULL, from_address VARCHAR(255) DEFAULT NULL, to_address VARCHAR(255) DEFAULT NULL, message_id VARCHAR(255) DEFAULT NULL, in_reply_to VARCHAR(255) DEFAULT NULL, ai_generated BOOLEAN DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, sent_at DATETIME DEFAULT NULL, read_at DATETIME DEFAULT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_E9A6A5177000040C FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_E9A6A51537A1329 ON support_message (message_id)');
        $this->addSql('CREATE INDEX IDX_E9A6A517B00651C3E4AD1B3 ON support_message (status, direction)');
        $this->addSql('CREATE INDEX IDX_E9A6A5177000040C ON support_message (ticket_id)');
        $this->addSql('CREATE TABLE support_issue_draft (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, body CLOB NOT NULL, labels CLOB NOT NULL, issue_type VARCHAR(30) DEFAULT NULL, status VARCHAR(30) NOT NULL, github_url VARCHAR(255) DEFAULT NULL, github_number INTEGER DEFAULT NULL, created_at DATETIME NOT NULL, decided_at DATETIME DEFAULT NULL, ticket_id INTEGER NOT NULL, CONSTRAINT FK_C742E1B1700040C FOREIGN KEY (ticket_id) REFERENCES support_ticket (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_C742E1B1700040C ON support_issue_draft (ticket_id)');
        $this->addSql('CREATE TABLE support_knowledge (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, category VARCHAR(150) DEFAULT NULL, content CLOB NOT NULL, pinned BOOLEAN DEFAULT 0 NOT NULL, source VARCHAR(30) DEFAULT \'manual\' NOT NULL, external_id VARCHAR(255) DEFAULT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1D8D864F652AA10C ON support_knowledge (external_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE support_ticket');
        $this->addSql('DROP TABLE support_message');
        $this->addSql('DROP TABLE support_issue_draft');
        $this->addSql('DROP TABLE support_knowledge');
    }
}
