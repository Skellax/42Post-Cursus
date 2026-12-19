<?php

class User 
{
    private int $user_id;
    private string $username;
    private string $email;
    private string $password;
    private ?string $token = null;
    private bool $isValid = false;
    private bool $notifications = true;

    public function __construct(string $username, string $email, string $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }


    //----- Hydrator -----
    public static function fromArray(array $data): User
    {
        $user = new User($data['username'], $data['email'], '');
        $user->password = $data['password'];
        $user->user_id = (int)$data['user_id'];
        $user->token = $data['token'];
        $user->isValid = (bool)$data['isValid'];
        $user->notifications = (bool)$data['notifications'];
        return $user;
    }

    //----- Getters -----
    public function getUserId(): int { return $this->user_id; }
    public function getUsername(): string { return $this->username; }
    public function getEmail(): string { return $this->email; }
    public function getPassword(): string { return $this->password; }
    public function getToken(): ?string { return $this->token; }
    public function getIsValid(): bool { return $this->isValid; }
    public function getNotifications(): bool { return $this->notifications; }

    //----- Setters -----
    public function setUsername(string $username): void { $this->username = $username; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setPassword(string $password): void { $this->password = password_hash($password, PASSWORD_DEFAULT); }
    public function setToken(?string $token): void { $this->token = $token; }
    public function setIsValid(bool $isValid): void { $this->isValid = $isValid; }
    public function setNotifications(bool $notifications): void { $this->notifications = $notifications; }
}

