<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename cours.contenu to question and add reponses (JSON list)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cours RENAME COLUMN contenu TO question, ADD reponses JSON DEFAULT NULL');
        $this->addSql('UPDATE cours SET reponses = JSON_ARRAY()');
        $this->addSql('ALTER TABLE cours MODIFY reponses JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cours DROP reponses, RENAME COLUMN question TO contenu');
    }
}
