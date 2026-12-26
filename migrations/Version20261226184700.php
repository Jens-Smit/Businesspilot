<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226184700 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE agent_profile (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, agent_key VARCHAR(50) NOT NULL, name VARCHAR(150) NOT NULL, description VARCHAR(500) DEFAULT NULL, enabled BOOLEAN NOT NULL, created_at DATETIME NOT NULL, active_version_id INTEGER DEFAULT NULL, CONSTRAINT FK_5304C8A56A1E45F3 FOREIGN KEY (active_version_id) REFERENCES agent_profile_version (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5304C8A56A1E45F3 ON agent_profile (active_version_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5304C8A576A20EC3 ON agent_profile (agent_key)');
        $this->addSql('CREATE TABLE agent_profile_version (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, version INTEGER NOT NULL, system_prompt CLOB NOT NULL, provider VARCHAR(50) NOT NULL, model VARCHAR(100) NOT NULL, temperature DOUBLE PRECISION DEFAULT NULL, max_steps INTEGER DEFAULT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, approved_at DATETIME DEFAULT NULL, profile_id INTEGER NOT NULL, CONSTRAINT FK_3229FDB7CCFA12B8 FOREIGN KEY (profile_id) REFERENCES agent_profile (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_3229FDB7CCFA12B8 ON agent_profile_version (profile_id)');
        $this->addSql('CREATE TABLE agent_run (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, attempt INTEGER NOT NULL, provider VARCHAR(50) NOT NULL, model VARCHAR(100) NOT NULL, status VARCHAR(20) NOT NULL, started_at DATETIME DEFAULT NULL, finished_at DATETIME DEFAULT NULL, error CLOB DEFAULT NULL, task_id INTEGER NOT NULL, CONSTRAINT FK_AC4401AA8DB60186 FOREIGN KEY (task_id) REFERENCES agent_task (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_AC4401AA8DB6018618EC0266 ON agent_run (task_id, attempt)');
        $this->addSql('CREATE INDEX IDX_AC4401AA8DB60186 ON agent_run (task_id)');
        $this->addSql('CREATE TABLE agent_task (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, task_key VARCHAR(100) NOT NULL, title VARCHAR(255) NOT NULL, instructions CLOB NOT NULL, status VARCHAR(20) NOT NULL, priority INTEGER DEFAULT NULL, result CLOB DEFAULT NULL, error CLOB DEFAULT NULL, created_at DATETIME NOT NULL, execution_key VARCHAR(64) DEFAULT NULL, meeting_id INTEGER NOT NULL, agent_id INTEGER NOT NULL, CONSTRAINT FK_FFE561C667433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FFE561C63414710B FOREIGN KEY (agent_id) REFERENCES agent_profile (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FFE561C667433D9C7B00651C ON agent_task (meeting_id, status)');
        $this->addSql('CREATE INDEX IDX_FFE561C667433D9C ON agent_task (meeting_id)');
        $this->addSql('CREATE INDEX IDX_FFE561C63414710B ON agent_task (agent_id)');
        $this->addSql('CREATE TABLE agent_task_dependency (agent_task_source INTEGER NOT NULL, agent_task_target INTEGER NOT NULL, PRIMARY KEY (agent_task_source, agent_task_target), CONSTRAINT FK_6DC0EE42F4EDA0E0 FOREIGN KEY (agent_task_source) REFERENCES agent_task (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_6DC0EE42ED08F06F FOREIGN KEY (agent_task_target) REFERENCES agent_task (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_6DC0EE42F4EDA0E0 ON agent_task_dependency (agent_task_source)');
        $this->addSql('CREATE INDEX IDX_6DC0EE42ED08F06F ON agent_task_dependency (agent_task_target)');
        $this->addSql('CREATE TABLE agent_tool_grant (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, tool_key VARCHAR(100) NOT NULL, risk_level VARCHAR(30) NOT NULL, approval_required BOOLEAN NOT NULL, enabled BOOLEAN NOT NULL, profile_id INTEGER NOT NULL, CONSTRAINT FK_59966D1BCCFA12B8 FOREIGN KEY (profile_id) REFERENCES agent_profile (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_59966D1BCCFA12B873193683 ON agent_tool_grant (profile_id, tool_key)');
        $this->addSql('CREATE INDEX IDX_59966D1BCCFA12B8 ON agent_tool_grant (profile_id)');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE agent_profile');
        $this->addSql('DROP TABLE agent_profile_version');
        $this->addSql('DROP TABLE agent_run');
        $this->addSql('DROP TABLE agent_task');
        $this->addSql('DROP TABLE agent_task_dependency');
        $this->addSql('DROP TABLE agent_tool_grant');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
