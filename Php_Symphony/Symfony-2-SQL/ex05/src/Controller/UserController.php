<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Process\Process;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/ex05', name: 'app_user')]
    public function index(): Response
    {
        return $this->render('user/index.html.twig');
    }

    #[Route('/ex05/user/form', name: 'app_user_form')]
    public function userForm(): Response
    {
        return $this->render('user/user_form.html.twig');
    }

    #[Route('/ex05/table/creator', name: 'app_table_create')]
    public function createTableUser(EntityManagerInterface $entityManager): Response
    {
        try {

           
            $process = Process::fromShellCommandline(
                'php bin/console doctrine:schema:update --force',
                $this->getParameter('kernel.project_dir')
            );
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }
            

            // Récupérer la structure de la table
            $connection = $entityManager->getConnection();
            //effacer les données de la table usersEx03
            $connection->executeStatement('TRUNCATE TABLE usersEx05');
            $stmt = $connection->executeQuery('DESCRIBE usersEx05');
            $columns = $stmt->fetchAllAssociative();

            return $this->render('user/index.html.twig', [
                'message' => 'Table "usersEx05" created successfully with Doctrine ORM.',
                'columns' => $columns
            ]);

        } catch (\Exception $e) {
            return $this->render('user/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex05/user/showUsers', name: 'app_user_show')]
    public function showUsers(EntityManagerInterface $entityManager): Response
    {
        try {
            $users = $entityManager->getRepository(User::class)->findAll();

            return $this->render('user/users.html.twig', [
                'users' => $users
            ]);
        } catch (\Exception $e) {
            return $this->render('user/users.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex05/user/createNewUser', name: 'create_user')]
    public function createUser(EntityManagerInterface $entityManager): Response
    {
        try {
            $userName  = $_POST['username'] ?? '';
            $name      = $_POST['name'] ?? '';
            $email     = $_POST['email'] ?? '';
            $enable    = isset($_POST['enable']) ? 1 : 0;
            $birthdate = $_POST['birthdate'] ?? '';
            $address   = $_POST['address'] ?? '';

            //verification des champs unique (username et email)
            $existingUser = $entityManager->getRepository(User::class)->findOneBy(['username' => $userName]);
            if ($existingUser) {
                throw new \Exception('Username already exists.');
            }
            $existingEmail = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existingEmail) {
                throw new \Exception('Email already exists.');
            }

            $user = new User();
            $user->setUsername($userName)
                ->setName($name)
                ->setEmail($email)
                ->setEnable($enable)
                ->setBirthdate(new \DateTime($birthdate))
                ->setAddress($address);
            $entityManager->persist($user);
            $entityManager->flush();

            return $this->render('user/user_form.html.twig', [
                'message' => 'User created successfully!'
            ]);
        } catch (\Exception $e) {
            return $this->render('user/user_form.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex05/user/delete/{id}', name: 'app_user_delete')]
    public function deletUser(EntityManagerInterface $entityManager, int $id): Response
    {
        try {
            $user = $entityManager->getRepository(User::class)->find($id);
            if (!$user) {
                throw new \Exception('User not found.');
            }

            $entityManager->remove($user);
            $entityManager->flush();

            $users = $entityManager->getRepository(User::class)->findAll();

            return $this->render('user/users.html.twig', [
                'users' => $users,
                'message' => 'User deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return $this->render('user/users.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}