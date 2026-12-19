<?php

    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../user.php';
    require_once __DIR__ . '/../resetPasswordToken.php';


    class UserRepository
    {
        private PDO $database;

        public function __construct(){

            $this->database = (new Database())->dbConnect();

        }

        /**
         * Enregistre un nouvel utilisateur dans la base de données.
         * @param User $user L'utilisateur à enregistrer.
         * @return bool
         */
        public function registerUser(User $user): bool
        {
            //Generate token for inscription
            $user->setToken(SecurityUtils::generate_token());

            //SQL REQUEST for adding user
            $query = $this->database->prepare(
                "INSERT INTO users(username, email, password, token, isValid) VALUES(:username, :email, :password, :token, :isValid)"
            );

            return $query->execute([
                ':username' => $user->getUsername(),
                ':email'=> $user->getEmail(),
                ':password' => $user->getPassword(),
                ':token' => $user->getToken(),
                ':isValid' => (int)$user->getIsValid(),
            ]);
        }

        /**
         * Vérifie si un nom d'utilisateur existe déjà dans la base de données. Retourne true s'il existe, sinon false.
         * @param string $username Le nom d'utilisateur à vérifier.
         * @return bool
         */
        public function isUsernameExist(string $username): bool
        {
            $query = $this->database->prepare(
                "SELECT COUNT(*) FROM users WHERE username = :username"
            );

            $query->execute([':username' => $username]);

            return $query->fetchColumn() > 0;
        }


        /**
         * Vérifie si un email existe déjà dans la base de données. Retourne true s'il existe, sinon false.
         * @param string $email L'email à vérifier.
         * @return bool
         */
        public function isEmailExist(string $email): bool
        {
            $query = $this->database->prepare(
                "SELECT COUNT(*) FROM users WHERE email = :email"
            );

            $query->execute([':email' => $email]);

            return $query->fetchColumn() > 0;
        }


        /**
         * Récupère un utilisateur par son token. Retourne l'objet User s'il est trouvé, sinon null.
         * @param string $token Le token de l'utilisateur à rechercher.
         * @return User|null
         */
        public function findUserByToken(string $token): ?User
        {
            $query = $this->database->prepare(
                "SELECT * FROM users WHERE token = :token"
            );

            $query->execute([':token' => $token]);
            $data = $query->fetch();
            if (!$data)
                return null;

            $user = user::fromArray($data);
            return $user;
        }

        /**
         * Récupère un utilisateur par son email. Retourne l'objet User s'il est trouvé, sinon null.
         * @param string $email L'email de l'utilisateur à rechercher.
         * @return User|null
         */
        public function findUserByEmail(string $email): ?User
        {
            $query = $this->database->prepare(
                "SELECT * FROM users WHERE email = :email"
            );

            $query->execute([':email' => $email]);
            $data = $query->fetch();
            if (!$data)
                return null;

            $user = user::fromArray($data);
            return $user;
        }

        /**
         * Récupère un utilisateur par son nom d'utilisateur. Retourne l'objet User s'il est trouvé, sinon null.
         * @param string $username Le nom d'utilisateur de l'utilisateur à rechercher.
         * @return User|null
         */
        public function findUserByUsername(string $username): ?User
        {
            $query = $this->database->prepare(
                "SELECT * FROM users WHERE username = :username"
            );

            $query->execute([':username' => $username]);
            $data = $query->fetch();
            if (!$data)
                return null;

            $user = user::fromArray($data);
            return $user;
        }

        /**
         * Valide un utilisateur en définissant son champ isValid à 1.
         * @param int $user_id L'ID de l'utilisateur à valider.
         * @return void
         */
        public function validateUser(int $user_id): void
        {
            $query = $this->database->prepare(
                "UPDATE users SET isValid = 1 WHERE user_id = :user_id"
            );
            $query->execute(['user_id' => $user_id]);
        }

        /**
         * Récupère un utilisateur par son ID. Retourne l'objet User s'il est trouvé, sinon null.
         * @param int $user_id L'ID de l'utilisateur à récupérer.
         * @return User|null
         */
        public function getUserById(int $user_id): ?User
        {
            $query = $this->database->prepare(
                "SELECT * FROM users WHERE user_id = :user_id"
            );

            $query->execute([':user_id' => $user_id]);
            $data = $query->fetch();
            if (!$data)
                return null;

            $user = user::fromArray($data);
            return $user;
        }


        /**
         * Met à jour le champ isValid dans la base de données pour l'utilisateur donné.
         * @param User $user L'utilisateur dont mettre à jour le statut de validation.
         * @return void
         */
        public function updateValidationStatus(User $user): void {
            $query = $this->database->prepare(
                "UPDATE users SET isValid = :isValid WHERE user_id = :user_id"
            );
            $query->execute([
                'isValid' => $user->getIsValid(),
                'user_id' => $user->getUserId()
            ]);
        }

        /**
         * Met à jour les informations d'un utilisateur dans la base de données.
         * @param User $user L'utilisateur à mettre à jour.
         * @return void
         */
        public function updateUser(User $user): void {
            $query = $this->database->prepare(
                "UPDATE users SET username = :username, email = :email, isValid = :isValid, password = :password, notifications = :notifications WHERE user_id = :user_id"
            );
            $params = [
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'isValid' => $user->getIsValid(),
                'password' => $user->getPassword(),
                'notifications' => $user->getNotifications() ? 1 : 0,
                'user_id' => $user->getUserId()
            ];
            $query->execute($params);
        }

        public function removeUserToken(User $user): void {
            $query = $this->database->prepare(
                "UPDATE users SET token = NULL WHERE user_id = :user_id"
            );
            $query->execute([
                'user_id' => $user->getUserId()
            ]);
        }


        /**
         *  Creer un token pour la réinitialisation du mot de passe.
         * @param ResetPasswordToken $resetPasswordToken L'objet ResetPasswordToken contenant les informations du token.
         * @return bool
         */
        public function createResetPasswordToken(ResetPasswordToken $resetPasswordToken): bool {
            $query = $this->database->prepare(
                "INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)"
            );
            return $query->execute([
                'user_id' => $resetPasswordToken->getUserId(),
                'token' => $resetPasswordToken->getToken(),
                'expires_at' => $resetPasswordToken->getExpiresAt()
            ]);
        }

        /**
         * Récupère un token de réinitialisation du mot de passe pour un utilisateur donné.
         * @param string $token Le token de réinitialisation du mot de passe.
         * @return ResetPasswordToken|null
         */
        public function getResetPasswordToken(string $token): ?ResetPasswordToken {
            $query = $this->database->prepare(
                "SELECT * FROM password_reset_tokens WHERE token = :token"
            );
            $query->execute([':token' => $token]);
            $data = $query->fetch();
            if (!$data)
                return null;

            return ResetPasswordToken::fromArray($data);
        }

        /**
         * Supprime un token de réinitialisation du mot de passe pour un utilisateur donné.
         * @param int $user_id L'ID de l'utilisateur pour lequel supprimer le token de réinitialisation du mot de passe.
         * @return bool
         */
        public function deleteResetPasswordToken(int $user_id): bool {
            $query = $this->database->prepare(
                "DELETE FROM password_reset_tokens WHERE user_id = :user_id"
            );
            return$query->execute([':user_id' => $user_id]);
        }

        /**
         * Vérifie si un token de réinitialisation du mot de passe existe pour un utilisateur donné.
         * @param int $user_id L'ID de l'utilisateur pour lequel vérifier l'existence du token.
         * @return bool
         */
        public function isResetPasswordTokenExist(int $user_id): bool {
            $query = $this->database->prepare(
                "SELECT COUNT(*) FROM password_reset_tokens WHERE user_id = :user_id"
            );
            $query->execute([':user_id' => $user_id]);
            return $query->fetchColumn() > 0;
        }

        /**
         * Vérifie si le token de réinitialisation du mot de passe est valide pour un utilisateur donné.
         * @param ResetPasswordToken $resetPasswordToken L'objet ResetPasswordToken contenant les informations du token à vérifier.
         * @return bool
         */
        public function isResetPasswordTokenIsValid(ResetPasswordToken $resetPasswordToken): bool {
            $query = $this->database->prepare(
                "SELECT COUNT(*) FROM password_reset_tokens WHERE user_id = :user_id AND token = :token AND expires_at > NOW()"
            );
            $query->execute([
                ':user_id' => $resetPasswordToken->getUserId(),
                ':token' => $resetPasswordToken->getToken()
            ]);
            return $query->fetchColumn() > 0;
        }
}