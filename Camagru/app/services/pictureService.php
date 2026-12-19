<?php
    require_once __DIR__ . '/../models/repository/pictureRepository.php';

    class PictureService {
        private PictureRepository $pictureRepository;

        public function __construct() {
            $this->pictureRepository = new PictureRepository();
        }



        /**
         * Retourne un tableau des chemins de fichiers de filtres.
         * @param int $limit Le nombre maximum de filtres à retourner.
         * @param int $offset Le nombre de filtres à ignorer.
         * @return array Le tableau des chemins de fichiers de filtres.
         */
        public function getFilters(int $limit, int $offset = 0): array {
            $directory = $_SERVER['DOCUMENT_ROOT'] . '/filters/';
            Logger::log(LoggerStatus::DEBUG, "directory: " . $directory);
            $images = [];
            if (is_dir($directory)) {
                Logger::log(LoggerStatus::DEBUG, "Loading filters from directory: " . $directory);
                $files = glob($directory . '*.png');
                if ($files !== false) {
                    $slice = array_slice($files, $offset, $limit);
                    $images =  array_map(function($file) {
                        return 'filters/' . basename($file);
                    }, $slice);
                    Logger::log(LoggerStatus::DEBUG, "Loaded " . count($images) . " filters from directory: " . $directory);
                }

            }
            return $images;
        }


        /**
         * Retourne le nombre total de fichiers de filtres.
         * @return int Le nombre total de fichiers de filtres.
         */
        public function countFilters(): int {
            $directory = __DIR__ . '/../../html/filters/';
            if (is_dir($directory)) {
                $files = glob($directory . '*.png');
                if ($files !== false) {
                    return count($files);
                }
            }
            return 0;
        }


        /**
         * Retourne un tableau des images pour un utilisateur spécifique.
         * @param int $user_id L'ID de l'utilisateur dont récupérer les images.
         * @param int $limit Le nombre maximum d'images à retourner.
         * @param int $offset Le nombre d'images à ignorer.
         * @return array Le tableau des images de l'utilisateur.
         */
        public function getPicturesForUserId(int $user_id, int $limit, int $offset = 0): array {
            return $this->pictureRepository->galleryPicturesByUserId($user_id, $limit, $offset);
        }



        /**
         * Retourne le nombre total d'images dans la galerie.
         * @return int Le nombre total d'images dans la galerie.
         */
        public function countGalleryPictures(): int {
            return $this->pictureRepository->countPictures();
        }

        /**
         * Retourne un tableau des images de la galerie.
         * @param int $limit Le nombre maximum d'images à retourner.
         * @param int $offset Le nombre d'images à ignorer.
         * @return array Le tableau des images de la galerie.
         */
        public function getGalleryPictures(int $user_id, int $limit, int $offset = 0): array {
            return $this->pictureRepository->galleryPictures($user_id, $limit, $offset);
        }

        /**
         * Retourne le nombre total d'images pour un utilisateur spécifique.
         * @param int $user_id L'ID de l'utilisateur dont compter les images.
         * @return int Le nombre total d'images de l'utilisateur.
         */
        public function countPicturesForUserId(int $user_id): int {
            return $this->pictureRepository->countGalleryPicturesByUserId($user_id);
        }


        /**
         * Récupère une image spécifique par son ID.
         * @param int $pictureId L'ID de l'image à récupérer.
         * @return Picture|null L'image correspondante ou null si elle n'existe pas.
         */
        public function getPictureById(int $pictureId): ?Picture {
            return $this->pictureRepository->getPictureById($pictureId);
        }


        /**
         * Montage de l'image finale avec les stickers appliqués.
         */
        private function composeFinalImage(array $payload): string {
            $background = $payload["imageData"]['background'] ?? null;
            $width = round($payload["imageData"]['width'] ?? null);
            $height = round($payload["imageData"]['height'] ?? null);
            $stickers = $payload["imageData"]['stickers'] ?? [];
            if (!$background) {
                throw new MyException(MyExceptionCase::NotFound, "No background image provided");
            } if (empty($stickers) || !is_array($stickers)) {
                throw new MyException(MyExceptionCase::InvalidProperty, "No stickers provided");
            }
            if (!$width || !$height) {
                throw new MyException(MyExceptionCase::InvalidProperty, "Invalid background dimensions");
            } else if ($width > 2000 || $height > 2000) {
                throw new MyException(MyExceptionCase::InvalidProperty, "Background dimensions too large");
            }
            $canvas = imagecreatefromstring(base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $background)));
            if (!$canvas) {
                throw new MyException(MyExceptionCase::InvalidProperty, "Failed to create canvas from background image");
            }
            // Le background envoyé par le JS est déjà rendu aux bonnes dimensions (cover crop inclus).
            // On crée le canvas final à la taille du background reçu, sans rééchantillonnage.
            $bgWidth  = imagesx($canvas);
            $bgHeight = imagesy($canvas);
            $new_canvas = imagecreatetruecolor($bgWidth, $bgHeight);
            imagecopy($new_canvas, $canvas, 0, 0, 0, 0, $bgWidth, $bgHeight);
            Logger::log(LoggerStatus::INFO, "Canvas created at background dimensions: " . $bgWidth . "x" . $bgHeight);
            // Mettre à jour width/height pour le placement correct des stickers
            $width  = $bgWidth;
            $height = $bgHeight;
            $canvas = $new_canvas;
            foreach ($stickers as $sticker) {
                $stickerSrc = parse_url($sticker['src'], PHP_URL_PATH);
                $stickerPath = $_SERVER['DOCUMENT_ROOT'] . $stickerSrc;
                if (!file_exists($stickerPath)) {
                    throw new MyException(MyExceptionCase::NotFound, "Sticker file does not exist: " . $stickerPath);
                }
                $stickerImg = imagecreatefrompng($stickerPath);
                if ($stickerImg) {
                    $x = round($sticker['x'] ?? 0);
                    $y = round($sticker['y'] ?? 0);
                    $width = round($sticker['width'] ?? imagesx($stickerImg));
                    $height = round($sticker['height'] ?? imagesy($stickerImg));
                    imagecopyresampled($canvas, $stickerImg, $x, $y, 0, 0, $width, $height, imagesx($stickerImg), imagesy($stickerImg));
                }
            }
            ob_start();
            imagepng($canvas);
            $finalImageData = ob_get_clean();
            return $finalImageData;
        }

        /**
         * Sauvegarde une image capturée.
         * @return Picture L'objet Picture représentant l'image sauvegardée.
         */

        public function saveCapturedImage(array $payload): Picture {
            $id_user = $_SESSION['user_id'] ?? 0;
            if ($id_user === 0) {
                throw  new MyException(MyExceptionCase::NotFound, "User not found");
            }
            $finalImageData = $this->composeFinalImage($payload);
            $serverDir = $_SERVER['DOCUMENT_ROOT'] . '/gallery/';
            if (!is_dir($serverDir)) {
                mkdir($serverDir, 0777, true);
            }
            $filename = 'img_'. $id_user . '_' . bin2hex(random_bytes(8)) . '.png';
            $serverFilePath = $serverDir . $filename;
            $webFilePath = '/gallery/' . $filename;
            if (empty($finalImageData)) {
                throw new MyException(MyExceptionCase::NotFound, "No image data provided");
            }
            if (file_put_contents($serverFilePath, $finalImageData) === false) {
                throw new MyException(MyExceptionCase::InvalidProperty, "Failed to save image");
            }
            $pictureSaved = new Picture($id_user, $webFilePath);
            $this->pictureRepository->addPicture($pictureSaved);
            return $pictureSaved;
        }


        public function deletePicture(int $pictureId): void {
            $picture = $this->pictureRepository->getPictureById($pictureId);
            if ($picture === null) {
                throw new MyException(MyExceptionCase::NotFound, "Picture not found");
            }       
            $serverFilePath = __DIR__ . '/../../html' . $picture->getFilePath(); 
            if (file_exists($serverFilePath)) {
                unlink($serverFilePath);
            }
            $this->pictureRepository->removePicture($picture);
        }

        /**
         * Recupere une image par son chemin web.
         * @param string $webFilePath Le chemin web de l'image.
         * @return Picture|null L'objet Picture correspondant ou null si non trouvé.
         */
        public function getPictureByPath(string $webFilePath): ?Picture {
            return $this->pictureRepository->getPictureByPath($webFilePath);
        }

        /**
         * Vérifie si une image appartient à un utilisateur spécifique.
         * @param int $pictureId L'ID de l'image à vérifier.
         * @param int $userId L'ID de l'utilisateur à vérifier.
         * @return bool True si l'image appartient à l'utilisateur, sinon false.
         */
        public function isPictureOwnedByUser(int $pictureId, int $userId): bool {
            return $this->pictureRepository->isPictureOwnedByUser($pictureId, $userId);
        }
    }