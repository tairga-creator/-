<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240219141712 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create vehicle table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE vehicle (
            id UUID NOT NULL,
            legal_entity_id UUID NOT NULL REFERENCES legal_entity,
            type VARCHAR(255) NOT NULL,
            register_number VARCHAR(150) NOT NULL UNIQUE,
            load_capacity DOUBLE PRECISION NOT NULL,           
            message TEXT DEFAULT NULL,
            right_possession VARCHAR(150) NOT NULL, 
            moderation_status VARCHAR(150) DEFAULT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE vehicle');
    }
}
