<?php

require_once  __DIR__ ."/../services/authService.php";


// Controller for user authentication (login, logout)
// Handles user login and session management
class AuthController {

    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * Permet à un utilisateur de se connecter avec ses identifiants.
     * @throws MyException
     * @return void
     */
    public function login() {
        try {
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $username = trim($_POST['username']) ?? '';
                $password = trim($_POST['password']) ?? '';

                $this->authService->isLoginFieldsEmpty($username, $password);

                $user = $this->authService->getUserByUsername($username);
                if (!$user) {
                    addToastNotification("Unable to login: please check your credentials or activate your account", "error");
                    throw new MyException(MyExceptionCase::NotFound, "User not found");
                }
                $this->authService->loginVerification($user, $password);
                // User is successfully authenticated
                $_SESSION['user_id'] = $user->getUserId();
                $_SESSION['username'] = $user->getUsername();
                // Redirect to the dashboard or home page after successful login
                addToastNotification("Successfully logged in", "success");
                SecurityUtils::redirectAction("home");
                exit();
            }
        } catch (MyException $e) {
            Logger::log(LoggerStatus::ERROR, $e->getMessage(), $e->getCode());  
        }
        SecurityUtils::redirectAction("login");
    }

    /**
     * Permet à un utilisateur de valider son inscription via un token.
     * @return void
     */
    public function validateInscription() {
        try {
            $token = $_GET['token'] ?? '';
            $user  = $this->authService->getUserByToken($token);
            if (!$user) {
                Logger::log(LoggerStatus::ERROR, "Invalid token: User not found", 0);
                throw new MyException(MyExceptionCase::NotFound, "Invalid token: User not found");             
            }
            $this->authService->validateInscription($user);
            $user->setToken('');
            $this->authService->removeTokenUser($user);
            $_SESSION['validated'] = true;
            SecurityUtils::redirectAction("validation");
            exit();

        } catch (MyException $e) {
            Logger::log(LoggerStatus::ERROR, $e->getMessage(), $e->getCode());
        }
        SecurityUtils::redirectAction("home");
    }

    /**
     * Envoi un email de réinitialisation du mot de passe à l'utilisateur.
     */
    public function sendResetPasswordEmail() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $email = trim($_POST['email']) ?? '';
                $user = $this->authService->getUserByEmail($email);
                if (!$user) {
                    addToastNotification("Reset password email sent", "success");
                    SecurityUtils::redirectAction("login");
                    exit();
                }
                if ($this->authService->isResetPasswordTokenExist($user->getUserId())) {
                     if (!$this->authService->deleteResetPasswordToken($user->getUserId())) {
                         throw new MyException(MyExceptionCase::InvalidProperty, "Failed to delete existing reset password token");
                     }
                }
                $token = bin2hex(random_bytes(32));
                $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $resetPasswordToken = $this->authService->createResetPasswordToken($user->getUserId(), $token, $expires_at);
                if (!$resetPasswordToken) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Failed to create reset password token");
                }
                addToastNotification("Reset password email sent", "success");
                send_reset_password_email($resetPasswordToken, $user);
                SecurityUtils::redirectAction("login");
                exit();
            }
        } catch (MyException $e) {
            Logger::log(LoggerStatus::ERROR, $e->getMessage(), $e->getCode());
        }
        SecurityUtils::redirectAction("forgot_password");
    }

    public function verifyToken(): bool {
        $token = $_GET['token'] ?? '';
        $resetPasswordToken = $this->authService->getResetPasswordToken($token);
        if ($resetPasswordToken === null) {
            return false;
        }
        return $this->authService->isResetPasswordTokenIsValid($resetPasswordToken);
    }

    /**
     * Permet à un utilisateur de se déconnecter et détruit la session.
     * @return void
     */
    public function logout(): void {
        session_unset();
        session_destroy();
        SecurityUtils::redirectAction("home");
        exit();
    }
}


