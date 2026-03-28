<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240229162126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create order response table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE order_response (
            id UUID NOT NULL,
            order_id UUID REFERENCES "order" ON DELETE CASCADE,
            legal_entity_id UUID REFERENCES legal_entity ON DELETE CASCADE,
            type VARCHAR(255) NOT NULL,
            data JSONB NOT NULL,
            status VARCHAR(255) NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE order_response');
    }
}
