<?php

require_once __DIR__ . '/../services/pictureService.php';

class PictureController {
    private PictureService $pictureService;

    public function __construct() {
        $this->pictureService = new PictureService();
    }

    /**
     * Récupère la liste des filtres disponibles avec pagination.
     * @return void
     */
    public function getFilters():  void {
        try {
            $limit = intval($_GET['limit'] ?? 5);
            $offset = intval($_GET['offset'] ?? 0);
            
            $filters = $this->pictureService->getFilters($limit, $offset);
            $count = $this->pictureService->countFilters();
            header('Content-Type: application/json');
            echo json_encode([
                'filters' => $filters,
                'count' => $count
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to retrieve filters',
                'message' => $e->getMessage()
            ]);
        }
    }
    /**
     * Récupère les images pour un utilisateur spécifique avec pagination.
     * @return void
     */
    public function getPicturesForUserId(): void {
        try {
            $limit = intval($_GET['limit'] ?? 15);
            $offset = intval($_GET['offset'] ?? 0);

            if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
                header('Content-Type: application/json', true, 401);
                echo json_encode([
                    'error' => 'unauthorized',
                    'message' => 'Invalid or missing user ID'
                ]);
                return;
            }
            $pictures = $this->pictureService->getPicturesForUserId($_SESSION['user_id'], $limit, $offset);
            $pictures = array_map(fn($picture) => $picture->jsonSerialize(), $pictures);
            Logger::log(LoggerStatus::DEBUG, "list of pictures " . json_encode($pictures));
            $count = $this->pictureService->countPicturesForUserId($_SESSION['user_id']);
            header('Content-Type: application/json');
            echo json_encode([
                'pictures' => $pictures,
                'count' => $count
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to retrieve pictures',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Récupère toutes les images de la galerie avec le nombre total de likes et de commentaires.
     * @return void
     */
    public function getGalleryPictures(): void {
        try {
            $limit = intval($_GET['limit'] ?? 5);
            $offset = intval($_GET['offset'] ?? 0);
            $isConnected = SecurityUtils::isConnected();
            $user_id = $_SESSION['user_id'] ?? 0;

            $pictures = $this->pictureService->getGalleryPictures($user_id, $limit, $offset);
            $pictures = array_map(fn($picture) => $picture->jsonSerialize(), $pictures);
            $count = $this->pictureService->countGalleryPictures();
            $totalPages = ceil($count / $limit);
            header('Content-Type: application/json', true, 200);
            echo json_encode([
                'pictures' => $pictures,
                'count' => $count,
                'page' => $offset + 1,
                'totalPages' => $totalPages,
                'isConnected' => $isConnected,
                'user_id' => $user_id
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to retrieve gallery pictures',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Récupère une image spécifique par son ID.
     * @return void
     */
    public function getPictureById(): void {
        try {
            $pictureId = intval($_GET['picture_id'] ?? 0);
            $user_id = $_SESSION['user_id'] ?? 0;
            $isConnected = SecurityUtils::isConnected();
            if ($pictureId <= 0) {
                header('Content-Type: application/json', true, 400);
                echo json_encode([
                    'error' => 'Invalid picture ID',
                    'message' => 'The picture ID must be a positive integer'
                ]);
                return;
            }
            $picture = $this->pictureService->getPictureById($pictureId);
            if (!$picture) {
                header('Content-Type: application/json', true, 404);
                echo json_encode([
                    'error' => 'Picture not found',
                    'message' => 'The requested picture does not exist'
                ]);
                return;
            }
            header('Content-Type: application/json', true, 200);
            echo json_encode([
                'picture' => $picture->jsonSerialize(),
                'isConnected' => $isConnected,
                'user_id' => $user_id
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to retrieve picture',
                'message' => $e->getMessage()
            ]);
        }
    }




    /**
     * Supprime une image spécifique.
     * @return void
     */
    public function deletePicture(): void {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Invalid CSRF token");
                }
                $data = json_decode(file_get_contents('php://input'), true);
                $pictureId = intval($data['picture_id'] ?? 0);
                if ($this->pictureService->isPictureOwnedByUser($pictureId, $_SESSION['user_id'] ?? 0) === false) {
                    header('Content-Type: application/json', true, 403);
                    echo json_encode([
                        'error' => 'Forbidden',
                        'message' => 'You do not have permission to delete this picture'
                    ]);
                    return;
                }
                $this->pictureService->deletePicture($pictureId);
                header('Content-Type: application/json', true, 200);
                echo json_encode(['success' => true]);
            }
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to delete picture',
                'message' => $e->getMessage()
            ]);
        }
    }
    /**
     * Sauvegarde une image capturée.
     * @return void
     */
    public function saveCapturedImage(): void {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Invalid CSRF token");
                }
                $payload = json_decode(file_get_contents('php://input'), true);
                $picture = $this->pictureService->saveCapturedImage($payload);
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'imagePath' => $picture->getFilePath(), 'id' => $picture->getPictureId()]);
            }
        } catch (Exception $e) {
            Logger::log(LoggerStatus::DEBUG, "Failed to save captured image: " . $e->getMessage());
            header('Content-Type: application/json', true, 500);
            echo json_encode([
                'error' => 'Failed to save captured image',
                'message' => $e->getMessage()
            ]);
        }
    }
}