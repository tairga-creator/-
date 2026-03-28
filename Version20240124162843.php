<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240124162843 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create edo_document table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE edo_document (
            id UUID NOT NULL,
            side1_id UUID DEFAULT NULL,
            side2_id UUID DEFAULT NULL,
            order_id UUID DEFAULT NULL,
            edo_number VARCHAR(255) DEFAULT NULL,
            document_number VARCHAR(255) DEFAULT NULL, 
            document_date TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL,
            type VARCHAR(255) NOT NULL,
            status VARCHAR(255) DEFAULT NULL,
            side1_status VARCHAR(255) DEFAULT NULL,
            side2_status VARCHAR(255) DEFAULT NULL,
            side1_sign_date TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL,
            side2_sign_date TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL,
            created_at TIMESTAMP(0) WITH TIME ZONE NOT NULL, 
            updated_at TIMESTAMP(0) WITH TIME ZONE DEFAULT NULL, 
            PRIMARY KEY(id))'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE edo_document');
    }
}
