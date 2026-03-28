<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231019131521 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create user kep table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE user_kep (
            id UUID NOT NULL,  
            user_id UUID NOT NULL REFERENCES "user" ON DELETE CASCADE,  
            name VARCHAR(255) NOT NULL UNIQUE,  
            status VARCHAR(255) DEFAULT NULL,
            date TIMESTAMP(0) WITH TIME ZONE NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE user_kep');
    }
}
