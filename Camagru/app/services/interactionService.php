<?php
    require_once __DIR__ . '/../models/repository/likeRepository.php';
    require_once __DIR__ . '/../models/repository/commentRepository.php';


    class InteractionService {
        private LikesRepository $likesRepository;
        private CommentRepository $commentsRepository;

        public function __construct() {
            $this->likesRepository = new LikesRepository();
            $this->commentsRepository = new CommentRepository();
        }


        /**
         * Vérifie si le contenu d'un commentaire est valide.
         * @param string $content Le contenu du commentaire.
         * @return bool
         */
        private function checkCommentContent(string $content): bool {
            if (empty($content)) {
                return false;
            } else if (strlen($content) > 100) {
                return false;
            }
            return true;
        }

        /**
         * Ajoute un commentaire à une image.
         * @param int $pictureId L'ID de l'image.
         * @param int $userId L'ID de l'utilisateur.
         * @param string $content Le contenu du commentaire.
         * @return bool
         */
        public function addComment(int $pictureId, int $userId, string $content): bool {
            if (!$this->checkCommentContent($content)) {
                return false;
            }
            $comment = new Comment($pictureId, $userId, $content);
            return $this->commentsRepository->addComment($comment);
        }


        /**
         * Met à jour le statut "like" d'une image pour un utilisateur donné.
         * @param int $pictureId L'ID de l'image.
         * @param int $userId L'ID de l'utilisateur.
         * @return bool
         */
        public function updateLikeStatus(int $pictureId, int  $userId) {
            if ($this->likesRepository->isLikedByUser($pictureId, $userId)) {
                $like = new Like();
                $like->setPictureId($pictureId);
                $like->setUserId($userId);
                return $this->likesRepository->removeLike($like);
            } else {
                $like = new Like();
                $like->setPictureId($pictureId);
                $like->setUserId($userId);
                return $this->likesRepository->addLike($like);
            }
        }


        public function getComments(int $pictureId): array {
            return $this->commentsRepository->getCommentsByPictureId($pictureId);
        }
    }