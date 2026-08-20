<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260211093822 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adress_ex09 (id INT AUTO_INCREMENT NOT NULL, city VARCHAR(255) NOT NULL, street VARCHAR(255) NOT NULL, postal_code VARCHAR(20) NOT NULL, country VARCHAR(255) NOT NULL, person_id INT DEFAULT NULL, INDEX IDX_58A37473217BBB47 (person_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE bank_account_ex09 (id INT AUTO_INCREMENT NOT NULL, account_number VARCHAR(20) NOT NULL, account_holder VARCHAR(255) NOT NULL, balance NUMERIC(15, 2) NOT NULL, created_at DATETIME NOT NULL, id_person_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_BB163F8FA14E0760 (id_person_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE persons_ex09 (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, enable TINYINT NOT NULL, birthdate DATETIME NOT NULL, martial_status VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_7660F5ACF85E0677 (username), UNIQUE INDEX UNIQ_7660F5ACE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE adress_ex09 ADD CONSTRAINT FK_58A37473217BBB47 FOREIGN KEY (person_id) REFERENCES persons_ex09 (id)');
        $this->addSql('ALTER TABLE bank_account_ex09 ADD CONSTRAINT FK_BB163F8FA14E0760 FOREIGN KEY (id_person_id) REFERENCES persons_ex09 (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adress_ex09 DROP FOREIGN KEY FK_58A37473217BBB47');
        $this->addSql('ALTER TABLE bank_account_ex09 DROP FOREIGN KEY FK_BB163F8FA14E0760');
        $this->addSql('DROP TABLE adress_ex09');
        $this->addSql('DROP TABLE bank_account_ex09');
        $this->addSql('DROP TABLE persons_ex09');
    }
}
