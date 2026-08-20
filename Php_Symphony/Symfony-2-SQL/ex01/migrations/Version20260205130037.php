<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260205130037 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE usersEx01 ADD address LONGTEXT NOT NULL, CHANGE enable enable TINYINT NOT NULL');
        $this->addSql('ALTER TABLE usersEx01 RENAME INDEX username TO UNIQ_1483A5E9F85E0677');
        $this->addSql('ALTER TABLE usersEx01 RENAME INDEX email TO UNIQ_1483A5E9E7927C74');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE usersEx01 DROP address, CHANGE enable enable TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE usersEx01 RENAME INDEX uniq_1483a5e9f85e0677 TO username');
        $this->addSql('ALTER TABLE usersEx01 RENAME INDEX uniq_1483a5e9e7927c74 TO email');
    }
}
