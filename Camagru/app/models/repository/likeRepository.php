<?php

    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../like.php';

class LikesRepository {
    private PDO $database;

    public function __construct() {
        $this->database = (new Database())->dbConnect();
    }
    /**
     * Ajoute un like à la base de données.
     * @param Like $like Le like à ajouter à la base de données.
     * @return bool
     */
    public function addLike(Like $like): bool {
        $query = $this->database->prepare('
            INSERT INTO likes (picture_id, user_id) 
            VALUES (:picture_id, :user_id)
        ');
        return $query->execute([
            ':picture_id' => $like->getPictureId(),
            ':user_id' => $like->getUserId()
        ]);
    }

    /**
     * Supprime un like de la base de données.
     * @param Like $like Le like à supprimer.
     * @return bool
     */
    public function removeLike(Like $like): bool {
        $query = $this->database->prepare('DELETE FROM likes WHERE user_id = :user_id AND picture_id = :picture_id');
        return $query->execute([
            ':user_id' => $like->getUserId(),
            ':picture_id' => $like->getPictureId()
        ]);
    }

    /**
     * Récupère un like de la base de données par son ID.
     * @param int $like_id L'ID du like à récupérer.
     * @return Like|null
     */
    public function getLikeById(int $like_id): ?Like {
        $query = $this->database->prepare('SELECT * FROM likes WHERE like_id = :like_id');
        $query->execute([':like_id' => $like_id]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? Like::fromArray($data) : null;
    }


    /**
     * Vérifie si une image est likée par un utilisateur spécifique.
     * @param int $picture_id L'ID de l'image.
     * @param int $user_id L'ID de l'utilisateur.
     * @return bool
     */
    public function isLikedByUser(int $picture_id, int $user_id): bool {
        $query = $this->database->prepare('SELECT COUNT(*) as like_count FROM likes WHERE picture_id = :picture_id AND user_id = :user_id');
        $query->execute([
            ':picture_id' => $picture_id,
            ':user_id' => $user_id
        ]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? (int)$data['like_count'] > 0 : false;
    }

    /**
     * Compte le nombre de likes pour une image spécifique.
     * @param int $picture_id L'ID de l'image pour laquelle compter les likes.
     * @return int
     */
    public function countLikesByPictureId(int $picture_id): int {
        $query = $this->database->prepare('SELECT COUNT(*) as like_count FROM likes WHERE picture_id = :picture_id');
        $query->execute([':picture_id' => $picture_id]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? (int)$data['like_count'] : 0;
    }
}