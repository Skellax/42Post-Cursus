<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class UserController extends AbstractController
{

    #[Route('/create_user', name: 'app_register_user', methods: ['POST'])]
    public function createUser(EntityManagerInterface $entityManager, Request $request): Response
    {
       $username = trim((string) $request->request->get('username', '')) ?: null;
       $password = trim((string) $request->request->get('password', '')) ?: null;
       $isAdmin = $request->request->get('is_admin', false) === 'on';
       if (!$username || !$password) {
            $this->addFlash('ERROR', 'Username and password are required.');
            return $this->redirectToRoute('app_register');
       }
        $existingUser = $entityManager->getRepository(User::class)->findOneBy(['username' => $username]);
        if ($existingUser) {
            $this->addFlash('ERROR', 'Username already exists. Please choose a different one.');
            return $this->redirectToRoute('app_register');
        }
        $user = new User();
        $user->setUsername($username);
        $user->setPassword(password_hash($password, PASSWORD_BCRYPT));
        $user->setIsAdmin($isAdmin);
        $entityManager->persist($user);
        $entityManager->flush();
        $this->addFlash('SUCCESS', 'User registered successfully. You can now log in.');
        return $this->redirectToRoute('app_connexion');
    }

    #[Route('/delete_user/{id}', name: 'app_delete_user', methods: ['POST'])]
    public function deleteUser(EntityManagerInterface $entityManager, Request $request, int $id): Response
    {
        $session  = $request->getSession();
        if (!$session->has('user_id')) {
            $this->addFlash('ERROR', 'You must be logged in to delete a user.');
            return $this->redirectToRoute('app_connexion');
        }
        $currentUserId = $session->get('user_id');
        $currentUser = $entityManager->getRepository(User::class)->find($currentUserId);
        if (!$currentUser || !$currentUser->isAdmin()) {
            $this->addFlash('ERROR', 'You do not have permission to delete users.');
            return $this->redirectToRoute('app_admin');
        }
        $userToDelete = $entityManager->getRepository(User::class)->find($id);
        if (!$userToDelete) {
            $this->addFlash('ERROR', 'User not found.');
            return $this->redirectToRoute('app_admin');
        }
        if ($userToDelete->getId() === $currentUserId) {
            $this->addFlash('ERROR', 'You cannot delete your own account.');
            return $this->redirectToRoute('app_admin');
        }
        $entityManager->remove($userToDelete);
        $entityManager->flush();
        $this->addFlash('SUCCESS', 'User deleted successfully.');
        return $this->redirectToRoute('app_admin');
    }

    #[Route('/login', name: 'app_login', methods: ['POST'])]
    public function login(EntityManagerInterface $entityManager, Request $request): Response {
        $username = trim((string) $request->request->get('username', '')) ?: null;
        $password = trim((string) $request->request->get('password', '')) ?: null;
        if (!$username || !$password) {
            $this->addFlash('ERROR', 'Username and password are required.');
            return $this->redirectToRoute('app_connexion');
        }
        $user = $entityManager->getRepository(User::class)->findOneBy(['username' => $username]);
        if (!$user || !password_verify($password, $user->getPassword())) {
            $this->addFlash('ERROR', 'Invalid username or password.');
            return $this->redirectToRoute('app_connexion');
        }
        $session = $request->getSession();
        $session->set('user_id', $user->getId());
        $session->set('username', $user->getUsername());
        $session->set('is_admin', $user->isAdmin() ?? false);
        $session->migrate(true);
        $user_connected = $entityManager->getRepository(User::class)->find($session->get('user_id'));
        return $this->redirectToRoute('app_home', ['user_connected' => $user_connected]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(Request $request): Response
    {
        $session = $request->getSession();
        $session->clear();
        $session->invalidate();
        return $this->redirectToRoute('app_connexion');
    }
    
}
