<?php

class Like implements JsonSerializable {
    private int $like_id;
    private int $picture_id;
    private int $user_id;

    public function __construct() {
    }

    public static function fromArray(array $data): Like {
        $like = new Like();
        $like->setPictureId($data['picture_id']);
        $like->setUserId($data['user_id']);
        $like->setLikeId($data['like_id']);
        return $like;
    }

    //GETTERS
    public function getLikeId(): int {return $this->like_id;}
    public function getPictureId(): int {return $this->picture_id;}
    public function getUserId(): int {return $this->user_id;}

    //SETTERS
    public function setLikeId(int $like_id): void {$this->like_id = $like_id;}
    public function setPictureId(int $picture_id): void {$this->picture_id = $picture_id;}
    public function setUserId(int $user_id): void {$this->user_id = $user_id;}

    // JSON SERIALIZATION
    public function jsonSerialize(): array {
        return [
            'like_id' => $this->like_id,
            'picture_id' => $this->picture_id,
            'user_id' => $this->user_id
        ];
    }
}