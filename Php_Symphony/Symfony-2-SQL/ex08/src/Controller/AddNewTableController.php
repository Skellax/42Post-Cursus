<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AddNewTableController extends AbstractController
{
    #[Route('/ex08/createTableAddresses', name: 'app_create_addresses')]
    public function createTableAdresses (): Response
    {
        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);


            $sql = "CREATE TABLE IF NOT EXISTS addresses (
                id INT AUTO_INCREMENT PRIMARY KEY,
                street VARCHAR(255) NOT NULL,
                city VARCHAR(255) NOT NULL,
                postal_code VARCHAR(20) NOT NULL,
                country VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $pdo->exec($sql);

            $sql = "TRUNCATE TABLE addresses";
            $pdo->exec($sql);

            $sql  = "DESCRIBE addresses";
            $stmt = $pdo->query($sql);
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Table "addresses" created successfully.',
                'columns' => $columns
            ]);
            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex08/createTableBankAccounts', name: 'app_create_bank_accounts')]
    public function createTableBankAccounts (): Response
    {
        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            $sql = "CREATE TABLE IF NOT EXISTS bank_accounts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                account_number VARCHAR(20) NOT NULL UNIQUE,
                account_holder VARCHAR(255) NOT NULL,
                balance DECIMAL(15, 2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $pdo->exec($sql);

            $sql = "TRUNCATE TABLE bank_accounts";
            $pdo->exec($sql);

            $sql  = "DESCRIBE bank_accounts";
            $stmt = $pdo->query($sql);
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Table "bank_accounts" created successfully.',
                'columns' => $columns
            ]);
            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    //One to one relationship between persons and bank_accounts
    #[Route('/ex08/addForeignKeyToBankAccounts', name: 'app_add_foreign_key_bank_accounts')]
    public function addForeignKeyToBankAccounts (): Response{

        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            //verifier si table bank_accounts existe avant d'ajouter la clé étrangère
            $stmt = $pdo->query("SHOW TABLES LIKE 'bank_accounts'");
            $tableExists = $stmt->rowCount() > 0;
            if (!$tableExists) {
                throw new \Exception('Table "bank_accounts" does not exist. Please create the table before adding the foreign key.');
            }

            //verifier si table persons existe avant d'ajouter la clé étrangère
            $stmt = $pdo->query("SHOW TABLES LIKE 'persons'");
            $tableExists = $stmt->rowCount() > 0;
            if (!$tableExists) {
                throw new \Exception('Table "persons" does not exist. Please create the table before adding the foreign key.');
            }

            $sql = "ALTER TABLE bank_accounts
                    ADD COLUMN person_id  INT UNIQUE,
                    ADD CONSTRAINT fk_bank_account_person FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE SET NULL";
            $pdo->exec($sql);

            $sql  = "DESCRIBE bank_accounts";
            $stmt = $pdo->query($sql);
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Foreign key "person_id" added successfully to the "bank_accounts" table.',
                'columns' => $columns
            ]);
            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        } catch (\Exception $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    //One to many relationship between persons and adresses
    #[Route('/ex08/addForeignKeyToAddresses', name: 'app_add_foreign_key_addresses')]
    public function addForeignKeyToAddresses (): Response{

        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            //verifier si table addresses existe avant d'ajouter la clé étrangère
            $stmt = $pdo->query("SHOW TABLES LIKE 'addresses'");
            $tableExists = $stmt->rowCount() > 0;
            if (!$tableExists) {
                throw new \Exception('Table "addresses" does not exist. Please create the table before adding the foreign key.');
            }

            //verifier si table persons existe avant d'ajouter la clé étrangère
            $stmt = $pdo->query("SHOW TABLES LIKE 'persons'");
            $tableExists = $stmt->rowCount() > 0;
            if (!$tableExists) {
                throw new \Exception('Table "persons" does not exist. Please create the table before adding the foreign key.');
            }

            $sql = "ALTER TABLE addresses
                    ADD COLUMN person_id INT,
                    ADD CONSTRAINT fk_address_person FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE SET NULL";
            $pdo->exec($sql);

            $sql  = "DESCRIBE addresses";
            $stmt = $pdo->query($sql);
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Foreign key "person_id" added successfully to the "addresses" table.',
                'columns' => $columns
            ]);
            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        } catch (\Exception $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
