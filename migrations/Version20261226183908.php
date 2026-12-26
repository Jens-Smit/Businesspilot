<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226183908 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE agent_event (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, sequence INTEGER NOT NULL, event_type VARCHAR(100) NOT NULL, payload CLOB NOT NULL, occurred_at DATETIME NOT NULL, meeting_id INTEGER NOT NULL, CONSTRAINT FK_20022DF67433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_20022DF67433D9C5286D72B ON agent_event (meeting_id, sequence)');
        $this->addSql('CREATE INDEX IDX_20022DF67433D9C ON agent_event (meeting_id)');
        $this->addSql('CREATE TABLE meeting (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, goal CLOB NOT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, started_at DATETIME DEFAULT NULL, completed_at DATETIME DEFAULT NULL, settings CLOB DEFAULT NULL, created_by_id INTEGER NOT NULL, CONSTRAINT FK_F515E139B03A8386 FOREIGN KEY (created_by_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_F515E1397B00651C ON meeting (status)');
        $this->addSql('CREATE INDEX IDX_F515E139B03A8386 ON meeting (created_by_id)');
        $this->addSql('CREATE TABLE meeting_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, message_type VARCHAR(20) NOT NULL, content CLOB NOT NULL, created_at DATETIME NOT NULL, metadata CLOB DEFAULT NULL, meeting_id INTEGER NOT NULL, participant_id INTEGER DEFAULT NULL, reply_to_id INTEGER DEFAULT NULL, CONSTRAINT FK_2E6F78F267433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2E6F78F29D1C3019 FOREIGN KEY (participant_id) REFERENCES meeting_participant (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2E6F78F2FFDF7169 FOREIGN KEY (reply_to_id) REFERENCES meeting_message (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_2E6F78F267433D9C8B8E8428 ON meeting_message (meeting_id, created_at)');
        $this->addSql('CREATE INDEX IDX_2E6F78F267433D9C ON meeting_message (meeting_id)');
        $this->addSql('CREATE INDEX IDX_2E6F78F29D1C3019 ON meeting_message (participant_id)');
        $this->addSql('CREATE INDEX IDX_2E6F78F2FFDF7169 ON meeting_message (reply_to_id)');
        $this->addSql('CREATE TABLE meeting_participant (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, participant_key VARCHAR(100) NOT NULL, participant_type VARCHAR(20) NOT NULL, display_name VARCHAR(150) NOT NULL, role VARCHAR(100) NOT NULL, joined_at DATETIME NOT NULL, left_at DATETIME DEFAULT NULL, meeting_id INTEGER NOT NULL, CONSTRAINT FK_FBFF656467433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_FBFF656467433D9C85B277CA ON meeting_participant (meeting_id, participant_key)');
        $this->addSql('CREATE INDEX IDX_FBFF656467433D9C ON meeting_participant (meeting_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE agent_event');
        $this->addSql('DROP TABLE meeting');
        $this->addSql('DROP TABLE meeting_message');
        $this->addSql('DROP TABLE meeting_participant');
    }
}
