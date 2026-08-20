<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Posts;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Vote;
use App\Enum\Type;

final class PostsController extends AbstractController
{
    #[Route('/post_added', name: 'app_post_added', methods: ['POST'])]
    public function addPost(EntityManagerInterface $entityManager, Request $request): Response
    {
        $title = trim((string) $request->request->get('title', '')) ?: null;
        $content = trim((string) $request->request->get('content', '')) ?: null;
        if (!$title || !$content) {
            $this->addFlash('ERROR', 'Title and content are required to create a post.');
            return $this->redirectToRoute('app_home');
        }
        $authorId = $request->getSession()->get('user_id');
        $author = $entityManager->getRepository(User::class)->find($authorId);
        if (!$author) {
            $this->addFlash('ERROR', 'Invalid user. Please log in again.');
            return $this->redirectToRoute('app_post_form');
        };
        $post = new Posts();
        $post->setTitle($title);
        $post->setContent($content);
        $post->setCreated(new \DateTime());
        $post->setAuthor($author);

        $entityManager->persist($post);
        $entityManager->flush();
        $this->addFlash('SUCCESS', 'Post created successfully.');
        return $this->redirectToRoute('app_home');
    }

    #[Route('/vote/{postId}', name: 'app_vote', methods: ['POST'])]
    public function addVotes(EntityManagerInterface $entityManager, Request $request, int $postId): Response
    {
        $type = $request->request->get('type');
        $userId = $request->getSession()->get('user_id');
        
        $post = $entityManager->getRepository(Posts::class)->find($postId);
        $user = $entityManager->getRepository(User::class)->find($userId);

        if (!$post || !$user) {
            $this->addFlash('ERROR', 'Invalid post or user. Please try again.');
            return $this->redirectToRoute('app_home');
        }

        $hasAlreadyVoted = $entityManager->getRepository(Vote::class)->findOneBy(['post' => $post, 'user' => $user]);
        if ($hasAlreadyVoted) {
            $this->addFlash('ERROR', 'You have already voted on this post.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }

        $vote = new Vote();
        $vote->setPost($post);
        $vote->setUser($user);
        try {
            $vote->setType(Type::from($type));
        } catch (\ValueError $e) {
            $this->addFlash('ERROR', 'Invalid vote type. Please use "like" or "dislike".');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }

        //reputation > 3 you can like or admin can like without reputation
        if ($user->getReputation() < 3 && $vote->getType() === Type::LIKE && !$user->isAdmin()) {
            $this->addFlash('ERROR', 'You need at least 3 reputation points to like a post.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }

         //reputation > 6 you can dislike or admin can dislike without reputation
        if ($user->getReputation() < 6 && $vote->getType() === Type::DISLIKE && !$user->isAdmin()) {
            $this->addFlash('ERROR', 'You need at least 6 reputation points to dislike a post.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }


        $entityManager->persist($vote);
        $entityManager->flush();

        $this->addFlash('SUCCESS', 'Your vote has been recorded.');
        return $this->redirectToRoute('app_post_details', ['id' => $postId]);
    }

    #[Route('/update_post/{postId}', name: 'app_update_post', methods: ['POST'])]
    public function updatePost(EntityManagerInterface $entityManager, Request $request, int $postId): Response
    {
        $post = $entityManager->getRepository(Posts::class)->find($postId);
        if (!$post) {
            $this->addFlash('ERROR', 'Post not found.');
            return $this->redirectToRoute('app_home');
        }
        $title = trim((string) $request->request->get('title', '')) ?: null;
        $content = trim((string) $request->request->get('content', '')) ?: null;
        if (!$title || !$content) {
            $this->addFlash('ERROR', 'Title and content are required to update a post.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }
        $authorId = $request->getSession()->get('user_id');
        $author = $entityManager->getRepository(User::class)->find($authorId);
        if (!$author) {
            $this->addFlash('ERROR', 'Invalid user. Please log in again.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        };
        // can edit all post if reputation >= 9 or admin can edit all post without reputation
        if ($author->getReputation() < 9 && $post->getAuthor()->getId() !== $authorId && !$author->isAdmin()) {
            $this->addFlash('ERROR', 'You need at least 9 reputation points to edit other users\' posts.');
            return $this->redirectToRoute('app_post_details', ['id' => $postId]);
        }
        $post->setTitle($title);
        $post->setContent($content);
        $post->setEditedAt(new \DateTimeImmutable());
        $post->setEditedBy($author->getUsername());

        $entityManager->persist($post);
        $entityManager->flush();
        $this->addFlash('SUCCESS', 'Post updated successfully.');
        return $this->redirectToRoute('app_post_details', ['id' => $postId]);
    }
}
