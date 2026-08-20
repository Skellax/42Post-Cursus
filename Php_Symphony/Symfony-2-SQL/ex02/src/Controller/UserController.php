<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/ex02/user/createNewUser', name: 'create_user')]
    public function createUser(): Response{
        try {
            
            $userName  = $_POST['username'] ?? '';
            $name      = $_POST['name'] ?? '';
            $email     = $_POST['email'] ?? '';
            $enable    = isset($_POST['enable']) ? 1 : 0;
            $birthdate = $_POST['birthdate'] ?? '';
            $address   = $_POST['address'] ?? '';

            //Connexion à la base de données
            $host = $_ENV['DATABASE_HOST'] ?? '';
            $port = $_ENV['DATABASE_PORT'] ?? '';
            $user = $_ENV['DATABASE_USER'] ?? '';
            $password = $_ENV['DATABASE_PASSWORD'] ?? '';
            $dbname = $_ENV['DATABASE_NAME'] ?? '';
            $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            //verification des champs unique (username et email)
            $sql = "SELECT COUNT(*) FROM usersEx02 WHERE username = :username OR email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                throw new \Exception('Username or email already exists.');
            }

            //Insertion de l'utilisqteur dans la base de données
            $sql = "INSERT INTO usersEx02 (username, name, email, enable, birthdate, address) VALUES (:username, :name, :email, :enable, :birthdate, :address)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $userName);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':enable', $enable, \PDO::PARAM_BOOL);
            $stmt->bindParam(':birthdate', $birthdate);
            $stmt->bindParam(':address', $address);
            $stmt->execute();

            return $this->render('table_creator/user_form.html.twig', [
                'message' => 'User created successfully!'
            ]);
        } catch (\PDOException $e) {
            return $this->render('table_creator/user_form.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        } catch (\Exception $e) {
            return $this->render('table_creator/user_form.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('ex02/user/show', name: 'app_user_show')]
    public function showUsers(): Response
        {
            try {
                //Connexion à la base de données
                $host = $_ENV['DATABASE_HOST'] ?? '';
                $port = $_ENV['DATABASE_PORT'] ?? '';
                $user = $_ENV['DATABASE_USER'] ?? '';
                $password = $_ENV['DATABASE_PASSWORD'] ?? '';
                $dbname = $_ENV['DATABASE_NAME'] ?? '';
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
                $pdo = new \PDO($dsn, $user, $password);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

                //Récupération de tous les utilisateurs
                $sql = "SELECT * FROM usersEx02";
                $stmt = $pdo->query($sql);
                $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                return $this->render('user/index.html.twig', [
                    'users' => $users
                ]);
            } catch (\PDOException $e) {
                return $this->render('user/index.html.twig', [
                    'message' => 'Database error: ' . $e->getMessage()
                ]);
            }
        }
}
