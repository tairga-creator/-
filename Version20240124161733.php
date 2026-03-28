<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240124161733 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create place table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE place (
            id UUID NOT NULL,
            inn VARCHAR(150) NOT NULL UNIQUE,
            ogrn VARCHAR(150) NOT NULL UNIQUE,
            kpp VARCHAR(150) NOT NULL UNIQUE,
            type VARCHAR(24) NOT NULL,
            name VARCHAR(255) NOT NULL,
            address_yur TEXT NOT NULL,
            address_fact TEXT NOT NULL,
            working_hours_from VARCHAR(5) NOT NULL,
            working_hours_to VARCHAR(5) NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE place');
    }
}
