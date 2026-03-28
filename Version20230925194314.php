<?php

declare(strict_types=1);

namespace OrbitaSiteMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230925194314 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create refresh token table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE refresh_token (
            id BIGINT NOT NULL, 
            refresh_token VARCHAR(128) NOT NULL UNIQUE, 
            username VARCHAR(255) NOT NULL, 
            valid TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, 
            PRIMARY KEY(id))
        ');
        $this->addSql('CREATE SEQUENCE refresh_token_id_seq');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE refresh_token');
        $this->addSql('DROP SEQUENCE refresh_token_id_seq');
    }
}
