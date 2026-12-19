<?php

class Picture implements JsonSerializable {
    // BD (Base de Données)
    private int $picture_id;
    private int $user_id;
    private string $file_path;
    private string $created_at;

    // STATISTICS 
    private string $username; 
    private int $total_likes;
    private int $total_comments;
    private bool $is_liked;

    public function __construct( int $user_id, string $file_path) {
        $this->user_id = $user_id;
        $this->file_path = $file_path;
        $this->total_likes = 0;
        $this->total_comments = 0;
        $this->is_liked = false;
    }

    //HYDRATOR
    public static function fromArray(array $data): Picture {
        $picture = new Picture(
            $data['user_id'],
            $data['file_path']
        );
        $picture->picture_id = (int) $data['picture_id'];
        $picture->created_at = $data['created_at'];
        $picture->total_likes = (int) ($data['total_likes'] ?? 0);
        $picture->total_comments = (int) ($data['total_comments'] ?? 0);
        $picture->is_liked = (bool)($data['is_liked'] ?? false);
        $picture->username = $data['username'] ?? '';
        return $picture;
    }

    // JSON SERIALIZATION
    public function jsonSerialize(): array {
        return [
            'picture_id' => $this->picture_id,
            'user_id' => $this->user_id,
            'file_path' => $this->file_path,
            'created_at' => $this->created_at,
            'total_likes' => $this->total_likes,
            'total_comments' => $this->total_comments,
            'is_liked' => $this->is_liked,
            'username' => $this->username
        ];
    }


    //GETTERS
    public function getPictureId(): int {return $this->picture_id;}
    public function getUserId(): int {return $this->user_id;}
    public function getFilePath(): string {return $this->file_path;}
    public function getCreatedAt(): string {return $this->created_at;}
    public function getTotalLikes(): int {return $this->total_likes;}
    public function getTotalComments(): int {return $this->total_comments;}
    public function isLiked(): bool {return $this->is_liked;}
    public function getUsername(): string {return $this->username;}

    //SETTERS
    public function setPictureId(int $picture_id): void {$this->picture_id = $picture_id;}
    public function setUserId(int $user_id): void {$this->user_id = $user_id;}
    public function setFilePath(string $file_path): void {$this->file_path = $file_path;}
    public function setCreatedAt(string $created_at): void {$this->created_at = $created_at;}
    public function setUsername(string $username): void {$this->username = $username;}
}