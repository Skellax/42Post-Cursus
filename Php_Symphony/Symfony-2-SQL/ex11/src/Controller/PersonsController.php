<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PersonsController extends AbstractController
{
    #[Route('/ex11', name: 'homePage')]
    public function homepage(): Response
    {
        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try {
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT p.id, p.name, p.email, p.username, p.enable, p.birthdate, 
            a.street, a.city, a.postal_code, a.country,
            b.account_number, b.account_holder, b.balance, b.created_at
            FROM persons AS p
            LEFT JOIN addresses AS a ON p.id = a.person_id
            LEFT JOIN bank_accounts AS b ON p.id = b.person_id";
            $stmt = $pdo->query($sql);
            $persons = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'controller_name' => 'PersonsController',
                'persons' => $persons
            ]);
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'controller_name' => 'PersonsController',
                'error' => 'Database error: ' . $e->getMessage()
            ]);
        }


    }
  
    #[Route('/ex11/tablePersonsCreated', name: 'app_persons')]
    public function createTablePersons(): Response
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

            $sql = "CREATE TABLE IF NOT EXISTS persons (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                username VARCHAR(255) NOT NULL UNIQUE,
                enable BOOLEAN NOT NULL DEFAULT 0,
                birthdate DATE NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $pdo->exec($sql);

            // Désactiver temporairement les contraintes de clés étrangères
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
            
            // Vider la table
            $sql = "TRUNCATE TABLE persons";
            $pdo->exec($sql);
            
            // Réactiver les contraintes de clés étrangères
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

            $sql = "INSERT INTO persons(username, name, email, enable, birthdate, martial_status) VALUES
                    ('bwilson', 'Bob Wilson', 'bob@example.com', 0, '1992-03-10', 'Divorced'),
                    ('cjones', 'Carol Jones', 'carol@example.com', 1, '1988-11-25', 'Married'),
                    ('dwhite', 'David White', 'david@example.com', 1, '1995-02-14', 'Single'),
                    ('jdoe', 'John Doe', 'john@example.com', 1, '1990-05-15', 'Married'),
                    ('asmith', 'Alice Smith', 'alice@example.com', 1, '1985-08-20', 'Single')";
            $pdo->exec($sql);
            return $this->render('persons/index.html.twig', [
                'message' => 'Table "persons" created successfully.',
            ]);

            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
            
        }
    }

    #[Route('/ex11/sort_by_name', name: 'app_sort_by_name')]
    public function sortByName(): Response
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

             $sql = "SELECT p.id, p.name, p.email, p.username, p.enable, p.birthdate, 
            a.street, a.city, a.postal_code, a.country,
            b.account_number, b.account_holder, b.balance, b.created_at
            FROM persons AS p
            LEFT JOIN addresses AS a ON p.id = a.person_id
            LEFT JOIN bank_accounts AS b ON p.id = b.person_id
            ORDER BY p.name ASC";
            $stmt = $pdo->query($sql);
            $persons = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Persons sorted by name successfully.',
                'persons' => $persons
            ]);
            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex11/filter_by_birthdate', name: 'app_filter_by_birthdate')]
    public function filterByBirthdate(): Response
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
            $birthdate = $_GET['birthdate'] ?? null;
            if (!$birthdate) {
                throw new \Exception('Birthdate is required for filtering.');
            }
            $sql = "SELECT p.id, p.name, p.email, p.username, p.enable, p.birthdate, 
            a.street, a.city, a.postal_code, a.country,
            b.account_number, b.account_holder, b.balance, b.created_at
            FROM persons AS p
            LEFT JOIN addresses AS a ON p.id = a.person_id
            LEFT JOIN bank_accounts AS b ON p.id = b.person_id
            WHERE p.birthdate = :birthdate";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':birthdate', $birthdate);
            $stmt->execute();
            $persons = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Persons filtered by birthdate successfully.',
                'persons' => $persons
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
