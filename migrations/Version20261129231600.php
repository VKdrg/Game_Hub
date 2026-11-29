<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261129231600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add an optional text description to parties.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE party ADD description LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE party DROP description');
    }
}
