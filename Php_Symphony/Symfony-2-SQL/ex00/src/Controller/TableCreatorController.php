<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TableCreatorController extends AbstractController
{
    #[Route('/ex00', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('table_creator/index.html.twig');
    }

    #[Route('/ex00/table/creator', name: 'app_table_creator')]
    public function createTable(): Response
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

            $sql = "CREATE TABLE IF NOT EXISTS usersEx00 (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(255) UNIQUE  NOT NULL,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                enable BOOLEAN NOT NULL DEFAULT 1,
                birthdate DATETIME NOT NULL,
                address TEXT NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

            $pdo->exec($sql);

            // Récupérer les informations sur les colonnes de la table
            $stmt = $pdo->query("DESCRIBE usersEx00");
            $columns = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            //si succes afficher  la table créée
            return $this->render('table_creator/index.html.twig', [
                'message' => 'Table "usersEx00" created successfully.',
                'columns' => $columns
            ]);
        } catch (\PDOException $e) {
            return $this->render('table_creator/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }

    }
}
