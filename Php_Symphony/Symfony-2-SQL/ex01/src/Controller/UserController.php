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
    #[Route('/ex01', name: 'app_user')]
    public function index(): Response
    {
        return $this->render('user/index.html.twig');
    }

    #[Route('/ex01/table/creator', name: 'app_table_create')]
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
            $stmt = $connection->executeQuery('DESCRIBE usersEx01');
            $columns = $stmt->fetchAllAssociative();

            return $this->render('user/index.html.twig', [
                'message' => 'Table "usersEx01" created successfully with Doctrine ORM.',
                'columns' => $columns
            ]);

        } catch (\Exception $e) {
            return $this->render('user/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}