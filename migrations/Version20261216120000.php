<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add contenu (TEXT) to cours';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cours ADD contenu LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cours DROP contenu');
    }
}
