<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261008111426 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ai_insight (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, content CLOB NOT NULL, suggested_template CLOB DEFAULT NULL, suggestion_adopted BOOLEAN DEFAULT 0 NOT NULL, stats_snapshot CLOB DEFAULT NULL, active BOOLEAN DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE customer (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, company VARCHAR(255) NOT NULL, contact_name VARCHAR(255) DEFAULT NULL, contact_email VARCHAR(255) DEFAULT NULL, phone VARCHAR(100) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, street VARCHAR(255) DEFAULT NULL, zip VARCHAR(20) DEFAULT NULL, city VARCHAR(150) DEFAULT NULL, country VARCHAR(100) DEFAULT NULL, industry VARCHAR(150) DEFAULT NULL, employee_count INTEGER DEFAULT NULL, seats INTEGER DEFAULT NULL, description CLOB DEFAULT NULL, digitalization_rate INTEGER DEFAULT NULL, lead_score INTEGER DEFAULT 0 NOT NULL, status VARCHAR(20) NOT NULL, source VARCHAR(150) DEFAULT NULL, notes CLOB DEFAULT NULL, opt_out BOOLEAN DEFAULT 0 NOT NULL, follow_up_count INTEGER DEFAULT 0 NOT NULL, last_contacted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE INDEX IDX_81398E097B00651C ON customer (status)');
        $this->addSql('CREATE TABLE email_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, direction VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, type VARCHAR(20) NOT NULL, subject VARCHAR(500) NOT NULL, body CLOB NOT NULL, from_address VARCHAR(255) DEFAULT NULL, to_address VARCHAR(255) DEFAULT NULL, message_id VARCHAR(255) DEFAULT NULL, in_reply_to VARCHAR(255) DEFAULT NULL, variant VARCHAR(150) DEFAULT NULL, follow_up_number INTEGER DEFAULT 0 NOT NULL, ai_generated BOOLEAN DEFAULT 0 NOT NULL, sentiment VARCHAR(30) DEFAULT NULL, ai_summary CLOB DEFAULT NULL, created_at DATETIME NOT NULL, sent_at DATETIME DEFAULT NULL, received_at DATETIME DEFAULT NULL, read_at DATETIME DEFAULT NULL, customer_id INTEGER DEFAULT NULL, CONSTRAINT FK_B7D58B09395C3F3 FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_B7D58B0537A1329 ON email_message (message_id)');
        $this->addSql('CREATE INDEX IDX_B7D58B07B00651C3E4AD1B3 ON email_message (status, direction)');
        $this->addSql('CREATE INDEX IDX_B7D58B09395C3F3 ON email_message (customer_id)');
        $this->addSql('CREATE TABLE email_template (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(150) NOT NULL, type VARCHAR(20) NOT NULL, subject VARCHAR(255) NOT NULL, body CLOB NOT NULL, instructions CLOB DEFAULT NULL, active BOOLEAN DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9C0600CA5E237E06 ON email_template (name)');
        $this->addSql('CREATE TABLE product_knowledge (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content CLOB NOT NULL, pinned BOOLEAN DEFAULT 0 NOT NULL, updated_at DATETIME NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE ai_insight');
        $this->addSql('DROP TABLE customer');
        $this->addSql('DROP TABLE email_message');
        $this->addSql('DROP TABLE email_template');
        $this->addSql('DROP TABLE product_knowledge');
    }
}
