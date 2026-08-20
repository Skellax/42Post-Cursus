<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SqlInjectionController extends AbstractController
{
    #[Route('/ex14', name: 'app_sql_injection')]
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

            $sql = "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '$dbname' AND table_name = 'users'";
            $stmt = $pdo->query($sql);
            if ($stmt->fetchColumn() === 1) {
                $status = 'Table "users" exists.';
                $sql = 'SELECT * FROM users';
                $stmt = $pdo->query($sql);
                $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            } else {
                $status = 'Table "users" does not exist.';
            }
            return $this->render('sql_injection/index.html.twig', [
                'status' => $status,
                'users' => $users ?? [],
            ]);
        } catch (\PDOException $e) {
            return $this->render('sql_injection/index.html.twig', [
                'error' => 'Database error: ' . $e->getMessage(),
                'status' => 'Table "users" does not exist.',
            ]);
        } catch (\Exception $e) {
            return $this->render('sql_injection/index.html.twig', [
                'error' => 'General error: ' . $e->getMessage(),
                'status' => 'Table "users" does not exist.',
            ]);
        }
    }

    #[Route('/ex14/insert-user-form', name: 'app_sql_injection_insert_user_form')]
    public function insertUserForm(): Response
    {
        return $this->render('sql_injection/insert_user.html.twig');
    }

    #[Route('/ex14/register', name: 'app_sql_login_form')]
    public function showLoginForm(): Response
    {
        return $this->render('sql_injection/login.html.twig');
    }

    #[Route('/ex14/login', name: 'app_sql_injection_login')]
    public function login(): Response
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

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            $stmt = $pdo->query($sql);
            if ($stmt->fetch()) {
                $sql = "SELECT * FROM users WHERE username = '$username'";
                $stmt = $pdo->query($sql);
                $user = $stmt->fetch(\PDO::FETCH_ASSOC);
                return $this->render('sql_injection/login.html.twig', ['user' => $user]);
            } else {
                throw new \Exception('Invalid username or password.');
            }
        } catch (\PDOException $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'Database error: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'General error: ' . $e->getMessage()]);
        }
    }

    #[Route('/ex14/insert-user', name: 'app_sql_injection_insert_user')]
    public function insertUser(): Response
    {   $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        try {
                $pdo = new \PDO($dsn, $user, $password);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';

                $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
                $stmt = $pdo->query($sql);
                return $this->redirectToRoute('app_sql_injection');
        } catch (\PDOException $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'Database error: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'General error: ' . $e->getMessage()]);
        }
    }

    #[Route('/ex14/create-table', name: 'app_sql_injection_create_table')]
    public function createTableExemple(): Response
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

            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(255) NOT NULL,
                password VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

            $pdo->exec($sql);
            return $this->redirectToRoute('app_sql_injection');
        } catch (\PDOException $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'Database error: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'General error: ' . $e->getMessage()]);
        }
    }

    #[Route('/ex14/drop-table', name: 'app_sql_injection_drop_table')]
    public function dropTableExemple(): Response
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

            $sql = "DROP TABLE IF EXISTS users";
            $pdo->exec($sql);
            return $this->redirectToRoute('app_sql_injection');
        } catch (\PDOException $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'Database error: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_sql_injection', ['error' => 'General error: ' . $e->getMessage()]);
        }
    }

    
}
