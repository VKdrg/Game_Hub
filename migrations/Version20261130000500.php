<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261130000500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add an optional text description to games.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game ADD description LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game DROP description');
    }
}
