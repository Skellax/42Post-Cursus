<?php

require_once __DIR__ . '/../services/interactionService.php';
require_once __DIR__ . '/../services/pictureService.php';
require_once __DIR__ . '/../services/authService.php';

class InteractionController {
    private InteractionService $interactionService;
    private AuthService $authService;
    private PictureService $pictureService;

    public function __construct() {
        $this->interactionService = new InteractionService();
        $this->authService = new AuthService();
        $this->pictureService = new PictureService();
    }

    /**
     * Met à jour le statut de like pour une image.
     */
    public function updateLike() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Invalid CSRF token");
                }
                Logger::log(LoggerStatus::INFO, "Starting updateLike method");
                $data = json_decode(file_get_contents('php://input'), true);
                Logger::log(LoggerStatus::INFO, "Received data for updating like status: " . json_encode($data));
                $pictureId = intval($data['picture_id'] ?? 0);
                if ($pictureId <= 0) {
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'error' => 'Invalid picture ID',
                        'message' => 'The picture ID is invalid'
                    ]);
                    return;
                }
                $userId = intval($_SESSION['user_id'] ?? 0);
                if ($userId <= 0) {
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'error' => 'Invalid user ID',
                        'message' => 'The user ID is invalid'
                    ]);
                    return;
                }
                $result = $this->interactionService->updateLikeStatus($pictureId, $userId);
                if (!$result) {
                    header('Content-Type: application/json', true, 500);
                    echo json_encode([
                        'error' => 'Failed to update like status',
                        'message' => 'The like status could not be updated'
                    ]);
                    return;
                }
                header('Content-Type: application/json', true, 200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Like status updated successfully',
                ]);
            }
        } catch (MyException $e) {
            // Handle the exception (e.g., log it, return an error response, etc.)
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to update like',
                'message' => $e->getMessage()
            ]);
        }    
    }

    /**
     * Ajoute un commentaire à une image.
     */
    public function addComment() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Invalid CSRF token");
                }
                Logger::log(LoggerStatus::INFO, "Starting addComment method");
                $data = json_decode(file_get_contents('php://input'), true);
                Logger::log(LoggerStatus::INFO, "Received data for adding comment: " . json_encode($data));
                $pictureId = intval($data['picture_id'] ?? 0);
                $comment = trim($data['comment'] ?? '');
                $userId = intval($_SESSION['user_id'] ?? 0);
                if ($pictureId <= 0) {
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'error' => 'Invalid picture ID',
                        'message' => 'The picture ID is invalid'
                    ]);
                    return;
                } if ($comment === '') {
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'error' => 'Invalid comment',
                        'message' => 'The comment cannot be empty'
                    ]);
                    return;
                }
                if ($userId <= 0) {
                    header('Content-Type: application/json', true, 401);
                    echo json_encode([
                        'error' => 'User not authenticated',
                        'message' => 'You must be logged in to add a comment'
                    ]);
                    return;
                }
                $result = $this->interactionService->addComment($pictureId, $userId, $comment);
                if (!$result) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Failed to add comment");
                }
                $pictureTarget = $this->pictureService->getPictureById($pictureId);
                $userTarget = $this->authService->getUserById($pictureTarget->getUserId());
                if ($userTarget && $pictureTarget) {
                    if ($userTarget->getNotifications())
                        notifications_comments($userTarget, $pictureTarget);
                }
                header('Content-Type: application/json', true, 200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Comment added successfully',
                ]);
            }
        } catch (MyException $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to add comment',
                'message' => $e->getMessage()
            ]);
        }    
    }

    /**
     * Récupère les commentaires d'une image.
     */
    public function getComments() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $pictureId = intval($_GET['picture_id'] ?? 0);
                if ($pictureId <= 0) {
                    header('Content-Type: application/json', true, 400);
                    echo json_encode([
                        'error' => 'Invalid picture ID',
                        'message' => 'The picture ID is invalid'
                    ]);
                    return;
                }
                $comments = $this->interactionService->getComments($pictureId);
                header('Content-Type: application/json', true, 200);
                echo json_encode([
                    'success' => true,
                    'comments' => $comments
                ]);
            }
        } catch (MyException $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to get comments',
                'message' => $e->getMessage()
            ]);
        }
    }
}
