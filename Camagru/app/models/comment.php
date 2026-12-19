<?php

class Comment implements JsonSerializable {

    // Propriétés de la classe Comment
    private int $comment_id;
    private int $picture_id;
    private int $user_id;
    private string $content;
    private string $created_at;

    // Nom d'utilisateur de l'auteur du commentaire
    private string $username;


    public function __construct(int $picture_id, int $user_id, string $content) {
        $this->picture_id = $picture_id;
        $this->user_id = $user_id;
        $this->content = $content;
        $this->created_at = date('Y-m-d H:i:s');
        $this->username = '';
    }

    public static function fromArray(array $data): Comment {
        $comment = new Comment(
            $data['picture_id'],
            $data['user_id'],
            $data['content']
        );
        $comment->comment_id = $data['comment_id'];
        $comment->created_at = $data['created_at'];
        $comment->username = $data['username'];
        $comment->username = $data['username'];
        return $comment;
    }

    //GETTERS
    public function getCommentId(): int {return $this->comment_id;}
    public function getPictureId(): int {return $this->picture_id;}
    public function getUserId(): int {return $this->user_id;}
    public function getContent(): string {return $this->content;}
    public function getCreatedAt(): string {return $this->created_at;}
    public function getUsername(): string {return $this->username;}

    //SETTERS
    public function setCommentId(int $comment_id): void {$this->comment_id = $comment_id;}
    public function setPictureId(int $picture_id): void {$this->picture_id = $picture_id;}
    public function setUserId(int $user_id): void {$this->user_id = $user_id;}
    public function setContent(string $content): void {$this->content = $content;}
    public function setCreatedAt(string $created_at): void {$this->created_at = $created_at;}

    // JSON SERIALIZATION
    public function jsonSerialize(): array {
        return [
            'comment_id' => $this->comment_id,
            'picture_id' => $this->picture_id,
            'user_id' => $this->user_id,
            'content' => $this->content,
            'created_at' => $this->created_at,
            'username' => $this->username,
        ];
    }

}