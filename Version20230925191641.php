<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230925191641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create user table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE "user" (
            id UUID NOT NULL,  
            email VARCHAR(150) NOT NULL UNIQUE, 
            password VARCHAR(64) NOT NULL, 
            roles JSONB NOT NULL, 
            type VARCHAR(255) DEFAULT NULL,
            phone VARCHAR(35) NOT NULL UNIQUE,
            last_name VARCHAR(150) DEFAULT NULL,
            first_name VARCHAR(150) DEFAULT NULL,
            middle_name VARCHAR(150) DEFAULT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE "user"');
    }
}
