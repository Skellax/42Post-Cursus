<?php
    require_once __DIR__ . '/../picture.php';
    require_once __DIR__ . '/../../config/database.php';
class PictureRepository {
    private PDO $database;

    public function __construct() {
        $this->database = (new Database())->dbConnect();
    }


    /**
     * Ajoute une nouvelle image à la base de données.
     * @param Picture $picture L'image à ajouter à la base de données.
     * @return void
     */
    public function addPicture(Picture $picture): void {
        $query = $this->database->prepare('
            INSERT INTO pictures (user_id, file_path, created_at) 
            VALUES (:user_id, :file_path, NOW())
        ');
         $query->execute([
            ':user_id' => $picture->getUserId(),
            ':file_path' => $picture->getFilePath()
        ]);
        // Récupère l'ID de l'image nouvellement insérée et le définit dans l'objet Picture.
        $picture->setPictureId((int)$this->database->lastInsertId());
    }

    /**
     * Supprime une image de la base de données.
     * @param Picture $picture L'image à supprimer de la base de données.
     * @return bool
     */
    public function removePicture(Picture $picture): bool {
        $query = $this->database->prepare('DELETE FROM pictures WHERE picture_id = :picture_id');
        $query->execute([':picture_id' => $picture->getPictureId()]);
        // Vérifie si une ligne a été affectée pour déterminer si la suppression a réussi.
        return $query->rowCount() > 0;
    }


    /**
     * Récupère une image de la base de données par son ID.
     * @param int $picture_id L'ID de l'image à récupérer.
     * @return Picture|null
     */
    public function getPictureById(int $picture_id): ?Picture {
        $query = $this->database->prepare('SELECT P.*,
        (SELECT U.username FROM users U WHERE U.user_id = P.user_id) AS username,
        (SELECT COUNT(*) FROM likes L WHERE L.picture_id = P.picture_id) AS total_likes,
        (EXISTS(SELECT 1 FROM likes L WHERE L.picture_id = P.picture_id AND L.user_id = :user_id)) AS is_liked
         FROM pictures P
         WHERE picture_id = :picture_id');
        $query->execute([':picture_id' => $picture_id, ':user_id' => $_SESSION['user_id'] ?? 0]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? Picture::fromArray($data) : null;
    }

    /**
     * Récupère une image de la base de données par son chemin web.
     * @param string $webFilePath Le chemin web de l'image.
     * @return Picture|null
     */
    public function getPictureByPath(string $webFilePath): ?Picture {
        $query = $this->database->prepare('SELECT * FROM pictures WHERE file_path = :file_path');
        $query->execute([':file_path' => $webFilePath]);
        $data = $query->fetch(PDO::FETCH_ASSOC);
        return $data ? Picture::fromArray($data) : null;
    }


    /**
     * Récupère toutes les images de la base de données, triées par date de création décroissante.
     * recupere aussi le nombre total de likes et de commentaires
     * @return Picture[] Chaque objet Picture inclut également les propriétés total_likes et total_comments.
     */
    public function galleryPictures(int $user_id, int $limit, int $offset = 0): array {
        $query = $this->database->prepare('Select P.*, 
         (SELECT COUNT(*) FROM likes L WHERE L.picture_id = P.picture_id) AS total_likes,
         (SELECT COUNT(*) FROM comments C WHERE C.picture_id = P.picture_id) AS total_comments,
         (EXISTS(SELECT 1 FROM likes L WHERE L.picture_id = P.picture_id AND L.user_id = :user_id)) AS is_liked
         FROM pictures P ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $query->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($item) => Picture::fromArray($item), $data);
    }

    /**
     * Compte le nombre total d'images dans la base de données.
     * @return int
     */
    public function countPictures(): int {
        $query = $this->database->query('SELECT COUNT(*) FROM pictures');
        return (int) $query->fetchColumn();
    }

    /**
     * Récupère toutes les images de la base de données pour un utilisateur spécifique, triées par date de création décroissante.
     * @param int $user_id L'ID de l'utilisateur dont récupérer les images.
     * @return Picture[]
     */
    public function galleryPicturesByUserId(int $user_id, int $limit, int $offset = 0): array {
        $query = $this->database->prepare('SELECT * FROM pictures WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $query->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($item) => Picture::fromArray($item), $data);
    }


    /**
     * Compte le nombre total d'images dans la base de données pour un utilisateur spécifique.
     * @param int $user_id L'ID de l'utilisateur dont compter les images.
     * @return int
     */
    public function countGalleryPicturesByUserId(int $user_id): int {
        $query = $this->database->prepare('SELECT COUNT(*) FROM pictures WHERE user_id = :user_id');
        $query->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $query->execute();
        return (int) $query->fetchColumn();
    }

    /**
     * Verifie si l'image appartient à l'utilisateur connecté.
     * @param int $picture_id L'ID de l'image à vérifier.
     * @param int $user_id L'ID de l'utilisateur à vérifier.
     * @return bool True si l'image appartient à l'utilisateur connecté, sinon false.
     */
    public function isPictureOwnedByUser(int $picture_id, int $user_id): bool {
        $query = $this->database->prepare('SELECT COUNT(*) FROM pictures WHERE picture_id = :picture_id AND user_id = :user_id');
        $query->bindValue(':picture_id', $picture_id, PDO::PARAM_INT);
        $query->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $query->execute();
        return (int) $query->fetchColumn() > 0;
    }
}
