<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240119181724 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create increment table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE increment (
            id UUID NOT NULL,   
            name VARCHAR(255) NOT NULL,
            value BIGINT NOT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE increment');
    }
}
