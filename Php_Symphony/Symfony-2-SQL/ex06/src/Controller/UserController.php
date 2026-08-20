<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/ex06/user/createNewUser', name: 'create_user')]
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
            $sql = "SELECT COUNT(*) FROM usersEx06 WHERE username = :username OR email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                throw new \Exception('Username or email already exists.');
            }

            //Insertion de l'utilisqteur dans la base de données
            $sql = "INSERT INTO usersEx06 (username, name, email, enable, birthdate, address) VALUES (:username, :name, :email, :enable, :birthdate, :address)";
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

    #[Route('/ex06/user/delete/{id}', name: 'app_user_delete')]
    public function deleteUsers(int $id): Response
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

            //Vérification de l'existence de l'utilisateur
            $sql = "SELECT COUNT(*) FROM usersEx06 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            if ($count == 0) {
                throw new \Exception('User with id ' . $id . ' does not exist.');
            }

            //Suppression de l'utilisateur de la base de données
            $sql = "DELETE FROM usersEx06 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            //Récupération de tous les utilisateurs après suppression
            $sql = "SELECT * FROM usersEx04";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);


            return $this->render('user/index.html.twig', [
                'message' => 'User deleted successfully!',
                'users' => $users
            ]);

        } catch (\PDOException $e) {
            return $this->render('user/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage(),
                'users' => $users ?? []
            ]);
        } catch (\Exception $e) {
            return $this->render('user/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage(),
                'users' => $users ?? []
            ]);
        }
    }

    #[Route('/ex06/user/show', name: 'app_user_show')]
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
                $sql = "SELECT * FROM usersEx06";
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

    #[Route('/ex06/user/edit/{id}', name: 'app_user_edit')]
    public function getUserEditForm(int $id): Response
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

            //Récupération de l'utilisateur par ID
            $sql = "SELECT * FROM usersEx06 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user) {
                throw new \Exception('User with id ' . $id . ' not found.');
            }

            return $this->render('table_creator/user_form_edit.html.twig', [
                'user' => $user
            ]);
        } catch (\PDOException $e) {
            $sql = "SELECT * FROM usersEx06";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $this->render('user/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage(),
                'users' => $users ?? null
            ]);
        } catch (\Exception $e) {
            $sql = "SELECT * FROM usersEx06";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $this->render('user/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage(),
                'users' => $users ?? null

            ]);
        }
    }

    #[Route('/ex06/user/update/{id}', name: 'app_user_update')]
    public function updateUser(int $id): Response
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

            //Récupération des valeurs du formulaire
            $userName  = $_POST['username'] ?? '';
            $name      = $_POST['name'] ?? '';
            $email     = $_POST['email'] ?? '';
            $enable    = isset($_POST['enable']) ? 1 : 0;
            $birthdate = $_POST['birthdate'] ?? '';
            $address   = $_POST['address'] ?? '';

            //Vérification de l'existence de l'utilisateur
            $sql = "SELECT COUNT(*) FROM usersEx06 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            if ($count == 0) {
                throw new \Exception('User with id ' . $id . ' does not exist.');
            }

            //Vérification des champs uniques (username et email) en excluant l'utilisateur actuel
            $sql = "SELECT COUNT(*) FROM usersEx06 WHERE (username = :username OR email = :email) AND id != :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                throw new \Exception('Username or email already exists.');
            }

            //Mise à jour de l'utilisateur dans la base de données
            $sql = "UPDATE usersEx06 SET username = :username, name = :name, email = :email, enable = :enable, birthdate = :birthdate, address = :address WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $userName);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':enable', $enable, \PDO::PARAM_BOOL);
            $stmt->bindParam(':birthdate', $birthdate);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            //Récupération de tous les utilisateurs après mise à jour
            $sql = "SELECT * FROM usersEx06";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return $this->redirectToRoute('app_user_show', ['message' => "User $id updated successfully", 'users' => $users ?? null]);
        } catch (\PDOException $e) {
            $sql = "SELECT * FROM usersEx06";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $this->render('user/user_form_edit.html.twig', [
                'message' => 'Database error: ' . $e->getMessage(),
                'users' => $users ?? null
            ]);
        } catch (\Exception $e) {
            $sql = "SELECT * FROM usersEx06";
            $stmt = $pdo->query($sql);
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $this->render('user/base.html.twig', [
                'message' => 'Error: ' . $e->getMessage(),
                'users' => $users ?? null

            ]);
        }
    }
}