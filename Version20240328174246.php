<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240328174246 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create order response trip table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE order_response_trip (
            id UUID NOT NULL,
            order_response_id UUID REFERENCES order_response ON DELETE CASCADE,
            user_id UUID REFERENCES "user" ON DELETE CASCADE,
            truck_id UUID REFERENCES vehicle ON DELETE CASCADE,
            trailer_id UUID REFERENCES vehicle ON DELETE CASCADE,
            serial_number varchar(32) DEFAULT NULL,
            data JSONB NOT NULL,
            status VARCHAR(255) NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE order_response_trip');
    }
}
