<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Process\Process;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\PersonsEx09;
use App\Entity\AdressEx09;
use App\Entity\BankAccountEx09;
use App\Repository\PersonsEx09Repository;

final class UpdateController extends AbstractController
{
    #[Route('/ex12', name: 'app_update')]
    public function homePage(EntityManagerInterface $entityManager): Response
    {
        try {
            //afficher le tableau des personnes avec leurs adresses et leurs comptes bancaires
            $persons = $entityManager->getRepository(PersonsEx09::class)
                ->findAllWithRelations();

            return $this->render('update/index.html.twig', [
                'persons' => $persons
            ]);
        } catch (\Exception $e) {
            return $this->render('update/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }


    #[Route('/ex12/updateTables', name: 'app_update_tables')]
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

            //truncate les tables avant d'ajouter des données

            //desactive les contraintes de clés étrangères pour pouvoir tronquer les tables sans erreurs
            $connection = $entityManager->getConnection();
            $platform = $connection->getDatabasePlatform();
            $connection->executeStatement('SET FOREIGN_KEY_CHECKS=0');
            $connection->executeStatement($platform->getTruncateTableSQL('bank_account_ex09', true));
            $connection->executeStatement($platform->getTruncateTableSQL('adress_ex09', true));
            $connection->executeStatement($platform->getTruncateTableSQL('persons_ex09', true));
            $connection->executeStatement('SET FOREIGN_KEY_CHECKS=1');


            //ajouter des données dans les tables avec orm person, address et bank_account
            $person = new PersonsEx09();
            $person->setUserName('Twilson');
            $person->setName('Tom Wilson');
            $person->setEmail('twilson@example.com');
            $person->setEnable(true);
            $person->setBirthdate(new \DateTime('1985-07-20'));
            $person->setMartialStatus('married');
            $entityManager->persist($person);

            $person2 = new PersonsEx09();
            $person2->setUserName('cjohnson');
            $person2->setName('Carol Johnson');
            $person2->setEmail('cjohnson@example.com');
            $person2->setEnable(true);
            $person2->setBirthdate(new \DateTime('1990-03-15'));
            $person2->setMartialStatus('single');
            $entityManager->persist($person2);

            $person3 = new PersonsEx09();
            $person3->setUserName('dlee');
            $person3->setName('David Lee');
            $person3->setEmail('dlee@example.com');
            $person3->setEnable(true);
            $person3->setBirthdate(new \DateTime('1988-11-05'));
            $person3->setMartialStatus('single');
            $entityManager->persist($person3);

            //ajouter des adresses
            $address1 = new AdressEx09();
            $address1->setCity('Paris');
            $address1->setStreet('10 Rue de la Paix');
            $address1->setPostalCode('75001');
            $address1->setCountry('France');
            $address1->setPerson($person);
            $entityManager->persist($address1);

            $address2 = new AdressEx09();
            $address2->setCity('Lyon');
            $address2->setStreet('5 Avenue Victor Hugo');
            $address2->setPostalCode('69002');
            $address2->setCountry('France');
            $address2->setPerson($person2);
            $entityManager->persist($address2);


            $adress3 = new AdressEx09();
            $adress3->setCity('Marseille');
            $adress3->setStreet('20 Boulevard Longchamp');
            $adress3->setPostalCode('13001');
            $adress3->setCountry('France');
            $adress3->setPerson($person2);
            $entityManager->persist($adress3);



            $adrress4 = new AdressEx09();
            $adrress4->setCity('Nice');
            $adrress4->setStreet('15 Promenade des Anglais');
            $adrress4->setPostalCode('06000');
            $adrress4->setCountry('France');
            $adrress4->setPerson($person3);
            $entityManager->persist($adrress4);

            $person->addAddress($address1);
            $person2->addAddress($address2);
            $person2->addAddress($adress3);
            $person3->addAddress($adrress4);

            //ajouter des comptes bancaires
            $bankAccount1 = new BankAccountEx09();
            $bankAccount1->setAccountNumber('FR1234567890');
            $bankAccount1->setAccountHolder('Bob Wilson');
            $bankAccount1->setBalance(5000.50);
            $bankAccount1->setCreatedAt(new \DateTimeImmutable("2020-01-01 00:00:00"));
            $bankAccount1->setIdPerson($person);
            $entityManager->persist($bankAccount1);

            $bankAccount2 = new BankAccountEx09();
            $bankAccount2->setAccountNumber('FR0987654321');
            $bankAccount2->setAccountHolder('Carol Johnson');
            $bankAccount2->setBalance(12000.00);
            $bankAccount2->setCreatedAt(new \DatetimeImmutable("2021-06-15 00:00:00"));
            $bankAccount2->setIdPerson($person2);
            $entityManager->persist($bankAccount2);

            $person->setBankAccountEx09($bankAccount1);
            $person2->setBankAccountEx09($bankAccount2);

            $entityManager->flush();

            //afficher les donnes dans les tables avec orm
            $persons = $entityManager->getRepository(PersonsEx09::class)->findAllWithRelations();


            return $this->render('update/index.html.twig', [
                'message' => 'Tables updated successfully with Doctrine ORM.',
                'persons' => $persons
            ]);

        } catch (\Exception $e) {
            return $this->render('update/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    #[Route('/ex12/sort_by_name', name: 'app_sort_by_name')]
    public function sortByName(EntityManagerInterface $entityManager): Response
    {
       try {
            $persons = $entityManager->getRepository(PersonsEx09::class)
                ->findBySortedByName();

            return $this->render('update/index.html.twig', [
                'message' => 'Persons sorted by name successfully.',
                'persons' => $persons
            ]);
       } catch (\Exception $e) {
            return $this->render('update/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
       }
    }

    #[Route('/ex12/filter_by_birthdate', name: 'app_filter_by_birthdate')]
    public function filterByBirthdate(Request $request, EntityManagerInterface $entityManager): Response
    {
        try {
            $birthdate = $request->query->get('birthdate');
            if (!$birthdate) {
                throw new \Exception('Birthdate is required for filtering.');
            }

            $persons = $entityManager->getRepository(PersonsEx09::class)
                ->findByBirthdateWithRelations($birthdate);

            return $this->render('update/index.html.twig', [
                'message' => 'Persons filtered by birthdate successfully.',
                'persons' => $persons
            ]);
       } catch (\Exception $e) {
            return $this->render('update/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
       }
    }
}
