<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240514150023 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create payment table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE payment (
            id UUID NOT NULL,
            order_id UUID REFERENCES "order" ON DELETE CASCADE, 
            order_response_id UUID REFERENCES order_response ON DELETE CASCADE,
            number varchar(32) NOT NULL,
            amount varchar(32) NOT NULL,
            date TIMESTAMP(0) WITH TIME ZONE NOT NULL,
            status VARCHAR(255) NOT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE payment');
    }
}
