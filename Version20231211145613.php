<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231211145613 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create employee table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE employee (
            id UUID NOT NULL,  
            user_id UUID NOT NULL REFERENCES "user" ON DELETE CASCADE,
            legal_entity_id UUID REFERENCES legal_entity ON DELETE CASCADE,
            signature VARCHAR(150) NOT NULL,
            data JSONB DEFAULT NULL,
            invite_status VARCHAR(150) NOT NULL,
            power_of_attorney VARCHAR(150) DEFAULT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE employee');
    }
}
