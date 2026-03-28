<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240225155511 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create consignee table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE consignee (
            id UUID NOT NULL,
            inn VARCHAR(150) NOT NULL,
            ogrn VARCHAR(150) NOT NULL,
            kpp VARCHAR(150) NOT NULL,
            type VARCHAR(24) NOT NULL,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(35) NOT NULL,
            phone_add VARCHAR(35) DEFAULT NULL,
            email VARCHAR(150) NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE consignee');
    }
}
