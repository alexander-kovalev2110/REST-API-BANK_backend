<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261210120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store transaction amounts with exact two-decimal precision.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE transactions MODIFY amount DECIMAL(14, 2) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE transactions MODIFY amount DOUBLE PRECISION NOT NULL');
    }
}
