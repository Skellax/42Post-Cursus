<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Post;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use WebSocket\Client;

final class PostController extends AbstractController
{
    #[Route('{_locale}/', name: 'app', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $_locale = $request->getlocale();
        if (!in_array($_locale, ['en', 'fr'])) {
            $_locale = 'en';
        }

        $all_posts = $entityManager->getRepository(Post::class)->findAll();
        
        return $this->render('post/index.html.twig', [
            'posts' => $all_posts,
        ]);
    }

    #[Route('{_locale}/post/create', name: 'app_post_create', methods: ['POST'])]
    public function addPost(Request $request, EntityManagerInterface $entityManager, TranslatorInterface $translator): JsonResponse
    {
        if (!$request->getSession()->has('user_id')) {
            return new JsonResponse(['error' => $translator->trans('unauthorizedError')], JsonResponse::HTTP_UNAUTHORIZED);
        }
        $title = $request->request->get('title');
        $content = $request->request->get('content');

        $post = new Post();
        $post->setTitle($title);
        $post->setContent($content);

        $existsTitle = $entityManager->getRepository(Post::class)->findOneBy(['title' => $title]);
        if ($existsTitle) {
            return new JsonResponse(['error' => $translator->trans('existingTitleError')], JsonResponse::HTTP_CONFLICT);
        }

        $entityManager->persist($post);
        $entityManager->flush();

        // Notify WebSocket server about the new post
        $wsData = [
            'type' => 'new_post',
            'id' => $post->getId(),
            'title' => $post->getTitle(),
            'created' => $post->getCreated()->format('Y-m-d'),
        ];
        try {
            $wsClient = new Client("ws://localhost:8080/posts", [
                'headers' => [
                    'Origin' => 'http://localhost'
                ]
            ]);
            $wsClient->send(json_encode($wsData));
            $wsClient->close();
        } catch (\Exception $e) {
            // Log the error or handle it as needed

        }
        return new JsonResponse(
            ['success' => $translator->trans('successMessage'),
             'id' => $post->getId(),
             'created' => $post->getCreated()->format('Y-m-d'),
             'title' => $post->getTitle(),
            ]);
    }

    #[Route('{_locale}/view/{id}', name: 'app_show_details', methods: ['GET'])]
    public function viewDetails(int $id, Request $request, TranslatorInterface $translator, EntityManagerInterface $entityManager): JsonResponse
    {
        $post = $entityManager->getRepository(Post::class)->find($id);

        if (!$post) {
            return new JsonResponse(['error' => $translator->trans('postNotFoundError')], JsonResponse::HTTP_NOT_FOUND);
        }

        return new JsonResponse([
            'title' => $post->getTitle(),
            'content' => $post->getContent(),
            'created' => $post->getCreated()->format('Y-m-d'),
            'canDelete' => $request->getSession()->has('user_id'),
        ]);
    }

    #[Route('{_locale}/delete/{id}', name: 'app_post_delete', methods: ['DELETE'])]
    public function deletePost(int $id, Request $request, EntityManagerInterface $entityManager, TranslatorInterface $translator): JsonResponse
    {
        if (!$request->getSession()->has('user_id')) {
            return new JsonResponse(['error' => $translator->trans('unauthorizedError')], JsonResponse::HTTP_UNAUTHORIZED);
        }

        $post = $entityManager->getRepository(Post::class)->find($id);

        if (!$post) {
            return new JsonResponse(['error' => $translator->trans('postNotFoundError')], JsonResponse::HTTP_NOT_FOUND);
        }

        $postId = $post->getId();

        $entityManager->remove($post);
        $entityManager->flush();

        // Notify WebSocket server about the deleted post
        $wsData = [
            'type' => 'delete_post',
            'id' => $postId,
        ];
        try {
            $wsClient = new Client("ws://localhost:8080/posts", [
                'headers' => [
                    'Origin' => 'http://localhost'
                ]
            ]);
            $wsClient->send(json_encode($wsData));
            $wsClient->close();
        } catch (\Exception $e) {
            // Log the error or handle it as needed
        }
        return new JsonResponse(
            ['success' => $translator->trans('deleteSuccessMessage'),
                'id' => $postId,
            ]);
    }
}
