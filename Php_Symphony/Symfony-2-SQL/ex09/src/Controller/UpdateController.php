<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Process\Process;
use Doctrine\ORM\EntityManagerInterface;

final class UpdateController extends AbstractController
{
    #[Route('/ex09', name: 'app_update')]
    public function homePage(): Response
    {
        return $this->render('update/index.html.twig');
    }


    #[Route('/ex09/updateTables', name: 'app_update_tables')]
    public function updateTables(entityManagerInterface $entityManager): Response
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

            //migrations automatiques
            $process = Process::fromShellCommandline(
                'php bin/console doctrine:migration:migrate --no-interaction',
                $this->getParameter('kernel.project_dir')
            );
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            // Récupérer la structure de la table persons
            $connection = $entityManager->getConnection();
            $stmt = $connection->executeQuery('DESCRIBE persons_ex09');
            $columnsOne = $stmt->fetchAllAssociative();

            // recuperer la structur de la table bank account
            $stmt = $connection->executeQuery('DESCRIBE bank_account_ex09');
            $columnsTwo = $stmt->fetchAllAssociative();

            //recupere la structure de la table adress
            $stmt = $connection->executeQuery('DESCRIBE adress_ex09');
            $columnsThree = $stmt->fetchAllAssociative();



            return $this->render('update/index.html.twig', [
                'message' => 'Tables updated successfully with Doctrine ORM.',
                'columnsPersons' => $columnsOne,
                'columnsBankAccount' => $columnsTwo,
                'columnsAddress' => $columnsThree,
            ]);

        } catch (\Exception $e) {
            return $this->render('update/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }

    }
}
