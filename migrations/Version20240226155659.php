<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240226155659 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create order table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE "order" (
            id UUID NOT NULL,
            legal_entity_id UUID NOT NULL REFERENCES legal_entity ON DELETE CASCADE,
            loading_place_id UUID NOT NULL REFERENCES place,
            unloading_place_id UUID NOT NULL REFERENCES place,
            shipper_id UUID NOT NULL REFERENCES shipper,
            consignee_id UUID NOT NULL REFERENCES consignee,
            number VARCHAR(255) NOT NULL,
            data JSONB NOT NULL,
            status VARCHAR(255) NOT NULL,
            progress VARCHAR(3),
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE "order"');
    }
}
