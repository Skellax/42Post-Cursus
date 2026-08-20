<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Employee;
use App\Repository\EmployeeRepository;
use App\Enum\Hours;
use App\Enum\Position;
use Doctrine\ORM\EntityManagerInterface;

final class EmployeesController extends AbstractController
{
    #[Route('/employees', name: 'app_employees')]
    public function index(): Response
    {
        return $this->render('employees/index.html.twig', [
            'controller_name' => 'EmployeesController',
        ]);
    }

    #[Route('/employees/list', name: 'app_employees_list')]
    public function showEmployees(EntityManagerInterface $entityManager): Response
    {
        $employees = $entityManager->getRepository(Employee::class)->findAll();
        $error_message = $this->get('session')->getFlashBag()->get('error_message', []);
        $success_message = $this->get('session')->getFlashBag()->get('success_message', []);
        return $this->render('employees/list.html.twig', [
            'controller_name' => 'EmployeesController',
            'employees' => $employees,
            'error_message' => $error_message ? $error_message[0] : null,
            'success_message' => $success_message ? $success_message[0] : null,
        ]);
    }

    #[Route('/employees/addForm', name: 'app_employees_addForm')]
    public function showAddForm(EmployeeRepository $employeeRepository): Response
    {
        $superiors = $employeeRepository->findManagerEmployeesByPosition([Position::MANAGER, Position::A_MANAGER, Position::QA_MANAGER, Position::DEV_MANAGER, Position::CEO, Position::COO]);
        $hours = Hours::cases();
        $positions = Position::cases();
        return $this->render('employees/add.html.twig', [
            'controller_name' => 'EmployeesController',
            'superiors' => $superiors,
            'hours' => $hours,
            'positions' => $positions,
        ]);
    }

    #[Route('/employees/add', name: 'app_employees_add', methods: ['POST'])]
    public function addEmployee(EntityManagerInterface $entityManager): Response
    {
        try {
            $firstname = $_POST['firstname'] ?? null;
            $lastname = $_POST['lastname'] ?? null;
            $email = $_POST['email'] ?? null;
            $birthdate = $_POST['birthdate'] ?? null;
            $active = $_POST['active'] ?? null;
            $employed_since = $_POST['employed_since'] ?? null;
            $employed_until = $_POST['employed_until'] ?? null;
            $hours = $_POST['hours'] ?? null;
            $salary = $_POST['salary'] ?? null;
            $position = $_POST['position'] ?? null;
            $employee_id = $_POST['employee_id'] ?? null;

            //verifier que les champs requis sont presents
            if ($firstname === null || $lastname === null || $email === null || $birthdate === null || $active === null
            || $employed_since === null || $employed_until === null || $hours === null || $salary === null || $position === null) {
                throw new \Exception('Missing required fields');
            }

            //verifier que l'email est unique
            $existingEmployee = $entityManager->getRepository(Employee::class)->findOneBy(['email' => $email]);
            if ($existingEmployee) {
                throw new \Exception('Email already exists');
            }

            //verifier que l'email est valide
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Invalid email format');
            }

            //verifier que les dates sont valides
            $birthdateDate = \DateTime::createFromFormat('Y-m-d', $birthdate);
            $employedSinceDate = \DateTime::createFromFormat('Y-m-d', $employed_since);
            $employedUntilDate = \DateTime::createFromFormat('Y-m-d', $employed_until);

            if (!$birthdateDate || !$employedSinceDate || !$employedUntilDate) {
                throw new \Exception('Invalid date format');
            }

            //la date de naissance doit etre inferieure a la date d'embauche
            if ($birthdateDate >= $employedSinceDate) {
                throw new \Exception('Birthdate must be before employed since date');
            }

            //la date d'embauche doit etre inferieure a la date de fin d'emploi
            if ($employedSinceDate >= $employedUntilDate) {
                throw new \Exception('Employed since date must be before employed until date');
            }

            //verifier que les heures sont valides
            $hoursValues = array_map(fn (Hours $h) => (string) $h->value, Hours::cases());
            if (!in_array((string) $hours, $hoursValues, true)) {
                throw new \Exception('Invalid hours value');
            }

            //verifier que le poste est valide
            $positionValues = array_map(fn (Position $p) => $p->value, Position::cases());
            if (!in_array($position, $positionValues, true)) {
                throw new \Exception('Invalid position value');
            }

            //verfier que si l'utilisateur est assigne a un manager, ce manager existe
            if ($employee_id) {
                $manager = $entityManager->getRepository(Employee::class)->find($employee_id);
                if (!$manager) {
                    throw new \Exception('Manager not found');
                }
            }

                $employee = new Employee();
                $employee->setFirstname($firstname);
                $employee->setLastname($lastname);
                $employee->setEmail($email);
                $employee->setBirthdate($birthdateDate);
                $employee->setActive($active);
                $employee->setEmployedSince($employedSinceDate);
                $employee->setEmployedUntil($employedUntilDate);
                $employee->setHours(Hours::from((int) $hours));
                $employee->setSalary((int) $salary);
                $employee->setPosition(Position::from($position));
                if ($employee_id) {
                    $employee->setEmployee($manager);
                }
                $entityManager->persist($employee);
                $entityManager->flush();

                return $this->redirectToRoute('app_employees_list', [
                    'controller_name' => 'EmployeesController',
                    'success_message' => 'Employee added successfully',
                ]);

        } catch (\Exception $e) {
            //redirection vers le formulaire avec un message d'erreur
            $superiors = $entityManager->getRepository(Employee::class)->findManagerEmployeesByPosition([Position::MANAGER, Position::A_MANAGER, Position::QA_MANAGER, Position::DEV_MANAGER, Position::CEO, Position::COO]);
            $hours = Hours::cases();
            $positions = Position::cases();
            return $this->render('employees/add.html.twig', [
                'controller_name' => 'EmployeesController',
                'error_message' => $e->getMessage(),
                'superiors' => $superiors,
                'hours' => $hours,
                'positions' => $positions,
            ]);
        }       
    }

    #[Route('/employees/editForm/{id_employee}', name: 'app_employees_editForm')]
    public function showEditForm(EntityManagerInterface $entityManager, int $id_employee): Response
    {
        try {
            $employee = $entityManager->getRepository(Employee::class)->find($id_employee);
            $superiors = $entityManager->getRepository(Employee::class)->findManagerEmployeesByPosition([Position::MANAGER, Position::A_MANAGER, Position::QA_MANAGER, Position::DEV_MANAGER, Position::CEO, Position::COO]);
            $hours = Hours::cases();
            $positions = Position::cases();
            if (!$employee) {
                return new Response('Employee not found', Response::HTTP_NOT_FOUND);
            }
            return $this->render('employees/edit.html.twig', [
                'controller_name' => 'EmployeesController',
                'employee' => $employee,
                'superiors' => $superiors,
                'hours' => $hours,
                'positions' => $positions,
            ]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_employees_list', [
                'controller_name' => 'EmployeesController',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    #[Route('/employees/edit/{id_employee}', name: 'app_employees_edit', methods: ['POST'])]
    public function editEmployee(EntityManagerInterface $entityManager, int $id_employee): Response
    {
        // Similar to addEmployee but with updates instead of creating a new entity
        try {
            $employee = $entityManager->getRepository(Employee::class)->find($id_employee);
            if (!$employee) {
                throw new \Exception('Employee not found');
            }

            $firstname = $_POST['firstname'] ?? null;
            $lastname = $_POST['lastname'] ?? null;
            $email = $_POST['email'] ?? null;
            $birthdate = $_POST['birthdate'] ?? null;
            $active = $_POST['active'] ?? null;
            $employed_since = $_POST['employed_since'] ?? null;
            $employed_until = $_POST['employed_until'] ?? null;
            $hours = $_POST['hours'] ?? null;
            $salary = $_POST['salary'] ?? null;
            $position = $_POST['position'] ?? null;
            $employee_id = $_POST['employee_id'] ?? null;

            //verifier que les champs requis sont presents
            if ($firstname === null || $lastname === null || $email === null || $birthdate === null || $active === null
            || $employed_since === null || $employed_until === null || $hours === null || $salary === null || $position === null) {
                throw new \Exception('Missing required fields');
            }
            //verifier que l'email est unique
            $existingEmployee = $entityManager->getRepository(Employee::class)->findOneBy(['email' => $email]);
            if ($existingEmployee && $existingEmployee->getId() !== $id_employee) {
                throw new \Exception('Email already exists');
            }

            //verifier que l'email est valide
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Invalid email format');
            }

            //verifier que les dates sont valides
            $birthdateDate = \DateTime::createFromFormat('Y-m-d', $birthdate);
            $employedSinceDate = \DateTime::createFromFormat('Y-m-d', $employed_since);
            $employedUntilDate = \DateTime::createFromFormat('Y-m-d', $employed_until);
            if (!$birthdateDate || !$employedSinceDate || !$employedUntilDate) {
                throw new \Exception('Invalid date format');
            }

            //la date de naissance doit etre inferieure a la date d'embauche
            if ($birthdateDate >= $employedSinceDate) {
                throw new \Exception('Birthdate must be before employed since date');
            }

            //la date d'embauche doit etre inferieure a la date de fin d'emploi
            if ($employedSinceDate >= $employedUntilDate) {
                throw new \Exception('Employed since date must be before employed until date');
            }

            //la date d'embauche doit etre inferieure a la date de fin d'emploi
            if ($employedSinceDate >= $employedUntilDate) {
                throw new \Exception('Employed since date must be before employed until date');
            }

            //verifier que les heures sont valides
            $hoursValues = array_map(fn (Hours $h) => (string) $h->value, Hours::cases());
            if (!in_array((string) $hours, $hoursValues, true)) {
                throw new \Exception('Invalid hours value');
            }

            //verifier que le poste est valide
            $positionValues = array_map(fn (Position $p) => $p->value, Position::cases());
            if (!in_array($position, $positionValues, true)) {
                throw new \Exception('Invalid position value');
            }

            //verfier que si l'utilisateur est assigne a un manager, ce manager existe
            if ($employee_id) {
                $manager = $entityManager->getRepository(Employee::class)->find($employee_id);
                if (!$manager) {
                    throw new \Exception('Manager not found');
                }
            }

            $employee->setFirstname($firstname);
            $employee->setLastname($lastname);
            $employee->setEmail($email);
            $employee->setBirthdate($birthdateDate);
            $employee->setActive($active);
            $employee->setEmployedSince($employedSinceDate);
            $employee->setEmployedUntil($employedUntilDate);
            $employee->setHours(Hours::from((int) $hours));
            $employee->setSalary((int) $salary);
            $employee->setPosition(Position::from($position));
            if ($employee_id) {
                $employee->setEmployee($manager);
            }

            $entityManager->flush();
            return $this->redirectToRoute('app_employees_list', [
                'controller_name' => 'EmployeesController',
                'success_message' => 'Employee updated successfully',
            ]);

        } catch (\Exception $e) {
            if (!isset($employee) || !$employee) {
                return $this->redirectToRoute('app_employees_list', [
                    'controller_name' => 'EmployeesController',
                    'error_message' => $e->getMessage(),
                ]);
            }
            $superiors = $entityManager->getRepository(Employee::class)->findManagerEmployeesByPosition([Position::MANAGER, Position::A_MANAGER, Position::QA_MANAGER, Position::DEV_MANAGER, Position::CEO, Position::COO]);
            $hours = Hours::cases();
            $positions = Position::cases();
            return $this->render('employees/edit.html.twig', [
                'controller_name' => 'EmployeesController',
                'employee' => $employee,
                'error_message' => $e->getMessage(),
                'superiors' => $superiors,
                'hours' => $hours,
                'positions' => $positions,
            ]);
        }
    }

    #[Route('/employees/delete/{id_employee}', name: 'app_employees_delete', methods: ['POST'])]
    public function deleteEmployee(EntityManagerInterface $entityManager, int $id_employee): Response
    {   
        try {
            $employee = $entityManager->getRepository(Employee::class)->find($id_employee);
            if (!$employee) {
                throw new \Exception('Employee not found'); 
            }
            //verifier que l'employe n'est pas un manager d'autres employes
            $managedEmployees = $entityManager->getRepository(Employee::class)->findBy(['employee' => $employee]);
            if (count($managedEmployees) > 0) {
                throw new \Exception('Cannot delete employee who is a manager of other employees');
            }
            $entityManager->remove($employee);
            $entityManager->flush();
            return $this->redirectToRoute('app_employees_list', [
                'controller_name' => 'EmployeesController',
                'success_message' => 'Employee deleted successfully',
            ]);
        } catch (\Exception $e) {
            return $this->redirectToRoute('app_employees_list', [
                'controller_name' => 'EmployeesController',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

}