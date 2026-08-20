<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260213134438 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE employee (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(255) NOT NULL, lastname VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, birthdate DATETIME NOT NULL, active TINYINT NOT NULL, employed_since DATETIME NOT NULL, employed_until DATETIME NOT NULL, hours INT NOT NULL, salary INT NOT NULL, position VARCHAR(255) NOT NULL, employee_id INT DEFAULT NULL, INDEX IDX_5D9F75A18C03F15C (employee_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE employee ADD CONSTRAINT FK_5D9F75A18C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE adress_ex09 DROP FOREIGN KEY `FK_58A37473217BBB47`');
        $this->addSql('ALTER TABLE bank_account_ex09 DROP FOREIGN KEY `FK_BB163F8FA14E0760`');
        $this->addSql('DROP TABLE adress_ex09');
        $this->addSql('DROP TABLE bank_account_ex09');
        $this->addSql('DROP TABLE persons_ex09');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adress_ex09 (id INT AUTO_INCREMENT NOT NULL, city VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, street VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, postal_code VARCHAR(20) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, country VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, person_id INT DEFAULT NULL, INDEX IDX_58A37473217BBB47 (person_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE bank_account_ex09 (id INT AUTO_INCREMENT NOT NULL, account_number VARCHAR(20) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, account_holder VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, balance NUMERIC(15, 2) NOT NULL, created_at DATETIME NOT NULL, id_person_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_BB163F8FA14E0760 (id_person_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE persons_ex09 (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL UNIQUE COLLATE `utf8mb4_unicode_ci`, enable TINYINT NOT NULL, birthdate DATETIME NOT NULL, martial_status VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_7660F5ACE7927C74 (email), UNIQUE INDEX UNIQ_7660F5ACF85E0677 (username), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE adress_ex09 ADD CONSTRAINT `FK_58A37473217BBB47` FOREIGN KEY (person_id) REFERENCES persons_ex09 (id)');
        $this->addSql('ALTER TABLE bank_account_ex09 ADD CONSTRAINT `FK_BB163F8FA14E0760` FOREIGN KEY (id_person_id) REFERENCES persons_ex09 (id)');
        $this->addSql('ALTER TABLE employee DROP FOREIGN KEY FK_5D9F75A18C03F15C');
        $this->addSql('DROP TABLE employee');
    }
}
