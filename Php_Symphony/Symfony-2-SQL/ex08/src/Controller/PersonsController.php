<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PersonsController extends AbstractController
{
    #[Route('/ex08', name: 'homePage')]
    public function homepage(): Response
    {
        return $this->render('persons/index.html.twig');
    }
  
    #[Route('/ex08/tablePersonsCreated', name: 'app_persons')]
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

            $stmt = $pdo->query("DESCRIBE persons");
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $this->render('persons/index.html.twig', [
                'message' => 'Table "persons" created successfully.',
                'columns' => $columns
            ]);

            
        } catch (\PDOException $e) {
            return $this->render('persons/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
            
        }
    }
}
