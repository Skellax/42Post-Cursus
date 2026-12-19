<?php
    require_once __DIR__ . '/../models/repository/userRepository.php';


    class AuthService {

        private UserRepository $userRepository;

        public function __construct() {
            $this->userRepository = new UserRepository();
        }




        /**
         * Vérifie si les champs de connexion sont vides.
         * @param string $username Le nom d'utilisateur à vérifier.
         * @param string $password Le mot de passe à vérifier.
         * @throws MyException
         * @return bool
         */
        public function isLoginFieldsEmpty(string $username, string $password): bool {
            if (trim($username) === "" || trim($password) === "") {
                addToastNotification("Username and password are required", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Username and password are required");
            }
            return true;
        }


        /**
        * Vérifie les informations de connexion de l'utilisateur donné.
         * @param User $user L'utilisateur à vérifier.
         * @param string $password Le mot de passe à vérifier.
         * @throws MyException
         * @return bool
         */
        public function loginVerification(User $user, string $password): bool {
            if (!password_verify($password, $user->getPassword())) {
                addToastNotification("Unable to login: please check your credentials or activate your account", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Invalid password");
            } if (!$user->getIsValid()) {
                addToastNotification("Unable to login: please check your credentials or activate your account", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "User account is not validated");
            }
            return true;
        }

        /**
         * Vérifie si le mot de passe fourni correspond au mot de passe actuel de l'utilisateur.
         * @param User $user L'utilisateur dont vérifier le mot de passe.
         * @param string $password Le mot de passe à vérifier.
         * @throws MyException
         * @return bool
         */
        public function verifyPassword(User $user, string $password): bool {
            if (!password_verify($password, $user->getPassword())) {
                addToastNotification("Actual password is incorrect", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Actual password is incorrect");
            }
            return true;
        }



        /**
         * Enregistre un nouvel utilisateur avec le nom d'utilisateur, le mot de passe et l'email fournis.
         * @param string $username Le nom d'utilisateur de l'utilisateur à enregistrer.
         * @param string $password Le mot de passe de l'utilisateur à enregistrer.
         * @param string $email L'email de l'utilisateur à enregistrer.
         * @return User|null
         */
        public function register(string $username, string $password, string $email): ?User {
            $user = new User($username, $email, $password);
            if ($this->userRepository->registerUser($user)) {
                return $user;
            }
            return null;
        }

        /**
         * Met à jour les informations du profil de l'utilisateur donné.
         * @param User $user L'utilisateur dont mettre à jour le profil.
         * @return void
         */
        public function updateProfile(User $user): void {
            $this->userRepository->updateUser($user);
        }

        /**
         * Supprime le token d'un utilisateur donné.
         * @param User $user L'utilisateur dont le token doit être supprimé.
         * @return void
         */
        public function removeTokenUser(User $user): void {
            $this->userRepository->removeUserToken($user);
        }


       /**
        * Récupère un utilisateur par son ID.
        * @param int $user_id L'ID de l'utilisateur à récupérer.
        * @return User|null
        */
       public function getUserById(int $user_id): ?User {
           return $this->userRepository->getUserById($user_id);
       }

       public function getUserByEmail(string $email): ?User {
           return $this->userRepository->findUserByEmail($email);
       }

       /**
        * Récupère un utilisateur par son nom d'utilisateur.
        * @param string $username Le nom d'utilisateur de l'utilisateur à récupérer.
        * @return User|null
        */
       public function getUserByUsername(string $username): ?User {
           return $this->userRepository->findUserByUsername($username);
       }

       /**
        * Récupère un utilisateur par son token.
        * @param string $token Le token de l'utilisateur à récupérer.
        * @return User|null
        */
       public function getUserByToken(string $token): ?User {
           return $this->userRepository->findUserByToken($token);
       }



         /**
         * Vérifie la robustesse du mot de passe fourni. S'assure qu'il contient au moins 8 caractères, dont au moins une lettre majuscule, un chiffre et un caractère spécial.
         * @param string $password Le mot de passe à vérifier.
         * @throws MyException
         * @return bool
        */
         public function checkPasswordStrength(string $password): bool {
            if (strlen(trim($password)) < 8) {
                addToastNotification("Password must be at least 8 characters long", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Password must be at least 8 characters long !");
            }
            if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W]/', $password)) {
                addToastNotification("Password must contain at least one uppercase letter, one number and one special character", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Password must contain at least one uppercase letter, one number and one special character !");
            }
            return true;
        }

        public function checkPasswordConfirmation(string $password, string $confirm_password): bool {
            if ($password !== $confirm_password) {
                addToastNotification("Passwords do not match", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Passwords do not match !");
            }
            return true;
        }



        /**
        * Vérifie la validité de l'email fourni. S'assure qu'il est au format valide et qu'il n'est pas déjà utilisé.
         * @param string $email L'email à vérifier.
         * @throws MyException
         * @return bool
         */
        public function checkEmailValidity(string $email): bool {
            if (trim($email) === "") {
                addToastNotification("Email cannot be empty", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Email cannot be empty !");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                addToastNotification("Invalid email format", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Invalid email format !");
            }
            if ($this->userRepository->isEmailExist($email)) {
                addToastNotification("Email is already in use", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Email is already in use !");
            }
            return true;
        }
        
        /**
         * Vérifie la validité du nom d'utilisateur fourni. S'assure qu'il contient au moins 3 caractères et qu'il n'est pas déjà utilisé.
         * @param string $username Le nom d'utilisateur à vérifier.
         * @throws MyException
         * @return bool
         */
        public function checkUsernameValidity(string $username): bool {
            if (trim($username) === "") {
                addToastNotification("Username cannot be empty", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Username cannot be empty !");
            }
            if (strlen(trim($username)) < 3) {
                addToastNotification("Username must be at least 3 characters long", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Username must be at least 3 characters long !");
            }
            if ($this->userRepository->isUsernameExist($username)) {
                addToastNotification("Username is already in use", "error");
                throw new MyException(MyExceptionCase::InvalidProperty, "Username is already in use !");
            }
            return true;
        }

        /**
         * creer un token pour la réinitialisation du mot de passe.
         * @param int $user_id L'ID de l'utilisateur pour lequel créer le token.
         * @param string $token Le token de réinitialisation.
         * @param string $expires_at La date d'expiration du token.
         * @return ResetPasswordToken|null
         */
        public function createResetPasswordToken(int $user_id, string $token, string $expires_at): ?ResetPasswordToken {
            $resetPasswordToken = new ResetPasswordToken($user_id, $token, $expires_at);
            if ($this->userRepository->createResetPasswordToken($resetPasswordToken)) {
                return $resetPasswordToken;
            } else {
                return null;
            }
        }

        /**
         * Récupère le token de réinitialisation du mot de passe pour un utilisateur donné.
         * @param string $token Le token de réinitialisation du mot de passe à récupérer.
         * @return ResetPasswordToken|null
         */
        public function getResetPasswordToken(string $token): ?ResetPasswordToken {
            return $this->userRepository->getResetPasswordToken($token);
        }

        /**
         * Supprime le token de réinitialisation du mot de passe pour un utilisateur donné.
         * @param int $user_id L'ID de l'utilisateur pour lequel supprimer le token de réinitialisation du mot de passe.
         * @return bool
         */
        public function deleteResetPasswordToken(int $user_id): bool {
            return $this->userRepository->deleteResetPasswordToken($user_id);
        }

        /**
         * Vérifie si un token de réinitialisation du mot de passe existe pour un utilisateur donné.
         * @param int $user_id L'ID de l'utilisateur pour lequel vérifier l'existence du token.
         * @return bool
         */
        public function isResetPasswordTokenExist(int $user_id): bool {
            return $this->userRepository->isResetPasswordTokenExist($user_id);
        }

        /**
         * Vérifie si le token de réinitialisation du mot de passe est valide pour un utilisateur donné.
         * @param ResetPasswordToken $resetPasswordToken L'objet ResetPasswordToken contenant les informations du token à vérifier.
         * @return bool
         */
        public function isResetPasswordTokenIsValid(ResetPasswordToken $resetPasswordToken): bool {
            return $this->userRepository->isResetPasswordTokenIsValid($resetPasswordToken);
        }

        /**
         * Réinitialise le mot de passe de l'utilisateur donné.
         * @param User $user L'utilisateur dont réinitialiser le mot de passe.
         * @param string $new_password Le nouveau mot de passe.
         * @return bool
         */
        public  function resetPassword(User $user, string $new_password): bool {
            $this->checkPasswordStrength($new_password);
            $user->setPassword($new_password);
            $this->userRepository->updateUser($user);
            $this->deleteResetPasswordToken($user->getUserId());
            return true;
        }


        /**
         * Valide l'inscription de l'utilisateur donné en définissant son compte comme valide.
         * @param User $user L'utilisateur à valider.
         * @return bool
         */
        public function validateInscription(User $user): bool {
            $user->setIsValid(true);
            $this->userRepository->updateValidationStatus($user);
            return true;
        }

}