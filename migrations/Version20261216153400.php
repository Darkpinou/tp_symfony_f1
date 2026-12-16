<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216153400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Renomme driver.name en driver.last_name';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE driver RENAME COLUMN name TO last_name');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE driver RENAME COLUMN last_name TO name');
    }
}
