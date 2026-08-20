<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AddNewColumnsController extends AbstractController
{
    #[Route('/ex08/addColumnsToPersons', name: 'app_add_columns_persons')]
    public function addColumnPersons (): Response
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

            //verifier si table persons existe avant d'ajouter les colonnes
            $stmt = $pdo->query("SHOW TABLES LIKE 'persons'");
            $tableExists = $stmt->rowCount() > 0;
            if (!$tableExists) {
                throw new \Exception('Table "persons" does not exist. Please create the table before adding columns.');
            }

            $sql = "ALTER TABLE persons
                    ADD COLUMN martial_status ENUM('single', 'married', 'divorced', 'widowed') NOT NULL,
                    ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
            $pdo->exec($sql);

            $stmt = $pdo->query("DESCRIBE persons");
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->render('persons/index.html.twig', [
                'message' => 'Columns "martial_status" and "created_at" added successfully to the "persons" table.',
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
