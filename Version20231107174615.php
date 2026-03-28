<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231107174615 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create legal entity table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE legal_entity (
            id UUID NOT NULL,  
            user_id UUID NOT NULL REFERENCES "user" ON DELETE CASCADE,
            inn VARCHAR(150) NOT NULL UNIQUE,
            ogrn VARCHAR(150) NOT NULL UNIQUE,
            kpp VARCHAR(150) NOT NULL UNIQUE,
            type VARCHAR(24) NOT NULL,
            name VARCHAR(255) NOT NULL,
            director VARCHAR(255) NOT NULL,
            nds VARCHAR(24) NOT NULL,
            okved JSONB NOT NULL,  
            address JSONB NOT NULL,
            bank_account JSONB NOT NULL, 
            founders JSONB NOT NULL, 
            moderation_status VARCHAR(150) NOT NULL,
            moderation_decline_reason TEXT,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE legal_entity');
    }
}
