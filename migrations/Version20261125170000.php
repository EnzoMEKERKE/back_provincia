<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261125170000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store hashed, expiring API access tokens';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE access_token (token_hash CHAR(64) NOT NULL, user_id INT NOT NULL, created_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, INDEX idx_access_token_user (user_id), PRIMARY KEY(token_hash)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE access_token ADD CONSTRAINT fk_access_token_user FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE access_token');
    }
}
