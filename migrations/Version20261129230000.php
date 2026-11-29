<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261129230000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add an optional Game relation to Party for existing records.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE party ADD game_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_PARTY_GAME ON party (game_id)');
        $this->addSql('ALTER TABLE party ADD CONSTRAINT FK_PARTY_GAME FOREIGN KEY (game_id) REFERENCES game (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE party DROP FOREIGN KEY FK_PARTY_GAME');
        $this->addSql('DROP INDEX IDX_PARTY_GAME ON party');
        $this->addSql('ALTER TABLE party DROP game_id');
    }
}
