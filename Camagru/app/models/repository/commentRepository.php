<?php
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../comment.php';

class CommentRepository {
    private PDO $database;

    // Repository methods for Comment model will go here
    public function __construct() {
        $this->database = (new Database())->dbConnect();
    }


    /**
     * Ajoute un nouveau commentaire à la base de données.
     * @param Comment $comment Le commentaire à ajouter à la base de données.
     * @return bool
     */
    public function addComment(Comment $comment): bool {
        $query = $this->database->prepare('
            INSERT INTO comments (picture_id, user_id, content, created_at) 
            VALUES (:picture_id, :user_id, :content, NOW())
        ');
        return $query->execute([
            ':picture_id' => $comment->getPictureId(),
            ':user_id' => $comment->getUserId(),
            ':content' => $comment->getContent()
        ]);
    }

    /**
     * Récupère tous les commentaires pour une image spécifique, triés par date de création décroissante.
     * @param int $picture_id L'ID de l'image pour laquelle récupérer les commentaires.
     * @return Comment[]
     */
    public function getCommentsByPictureId(int $picture_id): array {
        $query = $this->database->prepare('SELECT c.*, u.username
        FROM comments c
        JOIN users u ON c.user_id = u.user_id
        WHERE c.picture_id = :picture_id ORDER BY c.created_at DESC');
        $query->execute([':picture_id' => $picture_id]);
        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($item) => Comment::fromArray($item), $data);
    }

    /**
     * Supprime un commentaire de la base de données.
     * @param Comment $comment Le commentaire à supprimer.
     * @return bool
     */
    public function removeComment(Comment $comment): bool {
        $query = $this->database->prepare('DELETE FROM comments WHERE comment_id = :comment_id');
        return $query->execute([':comment_id' => $comment->getCommentId()]);
    }

    /**
     * Récupère un commentaire de la base de données par son ID.
     * @param int $comment_id L'ID du commentaire à récupérer.
     * @return Comment|null
     */
    public function getCommentById(int $comment_id): ?Comment {
        $query = $this->database->prepare('SELECT * FROM comments WHERE comment_id = :comment_id');
        $query->execute([':comment_id' => $comment_id]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? Comment::fromArray($data) : null;
    }
}