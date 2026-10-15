<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * LinkedIn-Integration: Account (OAuth-Tokens), Beiträge, Kommentare, Nachrichten, Kontaktanfragen.
 */
final class Version20261016100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creates the LinkedIn tables (account, post, comment, message, invitation).';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE linkedin_account (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, member_urn VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, headline VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, access_token CLOB NOT NULL, refresh_token CLOB DEFAULT NULL, expires_at DATETIME DEFAULT NULL, scopes CLOB DEFAULT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_2BE3DCA23BE1C3B4 ON linkedin_account (member_urn)');
        $this->addSql('CREATE TABLE linkedin_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, account_id INTEGER NOT NULL, urn VARCHAR(255) DEFAULT NULL, content CLOB NOT NULL, published BOOLEAN DEFAULT 0 NOT NULL, error CLOB DEFAULT NULL, posted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_6D8C8F059B6B5FBA FOREIGN KEY (account_id) REFERENCES linkedin_account (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6D8C8F059B41B2B5 ON linkedin_post (urn)');
        $this->addSql('CREATE INDEX IDX_6D8C8F059B6B5FBA ON linkedin_post (account_id)');
        $this->addSql('CREATE TABLE linkedin_comment (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, post_id INTEGER NOT NULL, urn VARCHAR(255) DEFAULT NULL, author_name VARCHAR(255) NOT NULL, author_urn VARCHAR(255) DEFAULT NULL, content CLOB NOT NULL, replied BOOLEAN DEFAULT 0 NOT NULL, our_reply CLOB DEFAULT NULL, replied_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_9DBBEF0347B8CFE FOREIGN KEY (post_id) REFERENCES linkedin_post (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_9DBBEF0347B8CFE ON linkedin_comment (post_id)');
        $this->addSql('CREATE TABLE linkedin_message (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, account_id INTEGER NOT NULL, direction VARCHAR(20) NOT NULL, conversation_urn VARCHAR(255) DEFAULT NULL, participant_urn VARCHAR(255) NOT NULL, participant_name VARCHAR(255) DEFAULT NULL, content CLOB NOT NULL, sent_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_75D4B7B29B6B5FBA FOREIGN KEY (account_id) REFERENCES linkedin_account (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_75D4B7B29B6B5FBA ON linkedin_message (account_id)');
        $this->addSql('CREATE TABLE linkedin_invitation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, account_id INTEGER NOT NULL, target_urn VARCHAR(255) NOT NULL, target_name VARCHAR(255) DEFAULT NULL, note CLOB DEFAULT NULL, status VARCHAR(20) NOT NULL, error CLOB DEFAULT NULL, sent_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_A2CBDA0A9B6B5FBA FOREIGN KEY (account_id) REFERENCES linkedin_account (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_A2CBDA0A9B6B5FBA ON linkedin_invitation (account_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE linkedin_invitation');
        $this->addSql('DROP TABLE linkedin_message');
        $this->addSql('DROP TABLE linkedin_comment');
        $this->addSql('DROP TABLE linkedin_post');
        $this->addSql('DROP TABLE linkedin_account');
    }
}
