<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use App\Entity\Posts;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Vote;
use App\Enum\Type;

final class RouterController extends AbstractController
{
    private function animals(): array
    {
        return ['cat', 'dog', 'hamster', 'rabbit', 'parrot', 'turtle', 'fish', 'lizard', 'snake', 'frog', 'mouse', 'rat', 'guinea pig', 'ferret', 'chinchilla', 'hedgehog', 'tarantula', 'scorpion', 'gecko', 'bearded dragon',
        'bat', 'monkey', 'pig', 'cow', 'sheep', 'goat', 'chicken', 'duck', 'turkey', 'goose', 'peacock', 'swan', 'owl', 'eagle', 'hawk', 'falcon', 'vulture', 'crow', 'raven'];
    }

    private function resetAnonymousSession(Request $request): ?int
{
    $session = $request->getSession();

    // Si l'utilisateur est connecté → on supprime la session anonyme
    if ($session->has('user_id')) {
        $session->remove('anonymous_name');
        $session->remove('timestamp');
        return null;
    }

    // Utilisateur anonyme
    $lastRequestTime = $session->get('timestamp');

    // Si pas de timestamp ou session expirée → on régénère
    if (!$lastRequestTime || time() - $lastRequestTime > 60) {
        $this->generateSessionAnonymous($request);
        return $session->get('timestamp'); // timestamp fraîchement créé
    }

    // Session valide → on met à jour le timestamp
    $session->set('timestamp', time());

    return $lastRequestTime;
}

    private function getRandomAnimal(): string
    {
        $animals = $this->animals();
        return $animals[array_rand($animals)];
    }

    private function generateSessionAnonymous(Request $request): void
    {
        $session = $request->getSession();
        if (!$session->has('user_id')) {
            $randomAnimal = $this->getRandomAnimal();
            $session->set('anonymous_name',  'Anonymous_' . $randomAnimal);
            $session->set('timestamp', time());
        }
    }
   

    #[Route('/connexion', name: 'app_connexion')]
    public function connexion(Request $request): Response
    {
        $session = $request->getSession();
        $timeRequest = $this->resetAnonymousSession($request);
        return $this->render('router/connexion.html.twig');
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request): Response
    {
        $session = $request->getSession();    
        $timeRequest = $this->resetAnonymousSession($request);
        if ($session->has('user_id')) {
            return $this->redirectToRoute('app_home');
        }
        return $this->render('router/register.html.twig');
    }


    #[Route('/home', name: 'app_home')]
    public function homePage(Request $request, EntityManagerInterface $entityManager): Response
    {
        $timeRequest = $this->resetAnonymousSession($request);
        $session = $request->getSession();
        $anonymous_name = $session->get('anonymous_name') ?? null;
        $secondsSinceLastRequest = $timeRequest ? time() - $timeRequest : 0;
        if ($session->has('timestamp')) {
            $session->set('timestamp', time());
        }
        $id_connected_user = $session->get('user_id') ?? null;
        $allPosts = $entityManager->getRepository(Posts::class)->findBy([], ['created' => 'DESC']);
        return $this->render('router/home.html.twig', 
        ['posts' => $allPosts, 'id_connected_user' => $id_connected_user, 'anonymous_name' => $anonymous_name, 
        'seconds_since_last_request' => $secondsSinceLastRequest]);
    }

    // Liste la table des utilisateurs et permet de supprimer un utilisateur (uniquement pour les admins)
    #[Route('/admin', name: 'app_admin')]
    public function adminPage(Request $request, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();
        if (!$session->has('user_id')) {
            $this->addFlash('ERROR', 'You must be logged in to access the admin page.');
            return $this->redirectToRoute('app_connexion');
        }
        $currentUserId = $session->get('user_id');
        $currentUser = $entityManager->getRepository(User::class)->find($currentUserId);
        if (!$currentUser || !$currentUser->isAdmin()) {
            $this->addFlash('ERROR', 'You do not have permission to access the admin page.');
            return $this->redirectToRoute('app_home');
        }
        $users = $entityManager->getRepository(User::class)->getAllUsers($currentUserId);
        return $this->render('router/admin.html.twig', ['users' => $users]);
    }

    #[Route('/post/{id}', name: 'app_post_details')]
    public function showDetailsPost(EntityManagerInterface $entityManager, Request $request, int $id): Response
    {
        $session = $request->getSession();
         if (!$session->has('user_id')) {
            $this->addFlash('ERROR', 'You must be logged in to view post details.');
            return $this->redirectToRoute('app_connexion');
        }
        $id_connected_user = $session->get('user_id');
        $user_connected = $entityManager->getRepository(User::class)->find($id_connected_user);
         if (!$user_connected) {
            $this->addFlash('ERROR', 'Invalid user. Please log in again.');
            return $this->redirectToRoute('app_connexion');
        }
        $post = $entityManager->getRepository(Posts::class)->find($id);
        if (!$post) {
            $this->addFlash('ERROR', 'Post not found.');
            return $this->redirectToRoute('app_home');
        }
        return $this->render('router/detailPost.html.twig', ['post' => $post, 'user_connected' => $user_connected]);
    }

    #[Route('/add_post', name: 'app_add_post_form')]
    public function showAddPostForm(Request $request): Response
    {
        $session = $request->getSession();
        if (!$session->has('user_id')) {
            $this->addFlash('ERROR', 'You must be logged in to add a post.');
            return $this->redirectToRoute('app_connexion');
        }
        return $this->render('router/addPost.html.twig');
    }
}