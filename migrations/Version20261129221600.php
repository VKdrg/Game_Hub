<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261129221600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add game and category references to the existing game_category table without changing its ids.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game_category ADD game_id INT DEFAULT NULL, ADD category_id INT DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_GAME_CATEGORY_PAIR ON game_category (game_id, category_id)');
        $this->addSql('CREATE INDEX IDX_GAME_CATEGORY_CATEGORY ON game_category (category_id)');
        $this->addSql('ALTER TABLE game_category ADD CONSTRAINT FK_GAME_CATEGORY_GAME FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE game_category ADD CONSTRAINT FK_GAME_CATEGORY_CATEGORY FOREIGN KEY (category_id) REFERENCES category (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE game_category DROP FOREIGN KEY FK_GAME_CATEGORY_GAME');
        $this->addSql('ALTER TABLE game_category DROP FOREIGN KEY FK_GAME_CATEGORY_CATEGORY');
        $this->addSql('DROP INDEX UNIQ_GAME_CATEGORY_PAIR ON game_category');
        $this->addSql('DROP INDEX IDX_GAME_CATEGORY_CATEGORY ON game_category');
        $this->addSql('ALTER TABLE game_category DROP game_id, DROP category_id');
    }
}
