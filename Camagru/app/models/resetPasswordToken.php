<?php

class ResetPasswordToken {

    private int $token_id;
    private int $user_id;
    private string $token;
    private string $expires_at;

    public function __construct(int $userId, string $token, string $expiresAt)
    {
        $this->user_id = $userId;
        $this->token = $token;
        $this->expires_at = $expiresAt;
    }

    //----- Hydrator ---- 
    public static function fromArray(array $data): ResetPasswordToken {
        $resetToken = new ResetPasswordToken(
            $data['user_id'],
            $data['token'],
            $data['expires_at']
        );
        $resetToken->token_id = $data['token_id'];
        return $resetToken;
    }

    //----- Getters ----
    public function getTokenId(): int { return $this->token_id; }
    public function getUserId(): int { return $this->user_id; }
    public function getToken(): string { return $this->token; }
    public function getExpiresAt(): string { return $this->expires_at; }

    //Pas de setters pour cette classe
}

