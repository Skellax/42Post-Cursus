<?php

require_once  __DIR__ ."/../services/authService.php";

// Contrôleur pour l'enregistrement, la suppression et la mise à jour des utilisateurs
class UserController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * Enregistre un nouvel utilisateur
     * @throws MyException
     * @return void
     */
    public function register()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Validate CSRF token
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $username = trim($_POST['username'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = trim($_POST['password'] ?? '');
                $this->authService->checkEmailValidity($email);
                $this->authService->checkUsernameValidity($username);
                $this->authService->checkPasswordStrength($password);
                $user = $this->authService->register($username, $password, $email);        
                if ($user) {
                    get_mail($user);
                    addToastNotification("Registration successful. Please check your email for validation.", "success");
                    SecurityUtils::redirectAction("inscription");
                    exit();
                } else {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Registration failed");
                }
            }
        } catch (MyException $e) {
            $errors[] = $e->getMessage();
            Logger::log(LoggerStatus::ERROR, implode(", ", $errors), $e->getCode());
        }
        SecurityUtils::redirectAction("inscription");
    }


    /**
     * Met à jour le profil de l'utilisateur actuel
     * @throws MyException
     * @return void
     */
    public function updateProfile() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }  
                $user = $this->authService->getUserById($_SESSION['user_id']);
                if ($user === null) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "User not found");
                }
                $username = $_POST["username"] ?? "";
                $email = $_POST["email"] ?? "";

                if ($email !== $user->getEmail()) {
                    $this->authService->checkEmailValidity($email);
                    $user->setEmail($email);
                }
                if ($username !== $user->getUsername()) {
                    $this->authService->checkUsernameValidity($username);
                    $user->setUsername($username);
                }  
                $this->authService->updateProfile($user);
                Logger::log(LoggerStatus::INFO, "Updated profile for user: " . $user->getUsername());
                addToastNotification("Profile updated successfully", "success");
                SecurityUtils::redirectAction("profile");
                exit();
            }
        } catch (MyException $e) {
            addToastNotification("Failed to update profile", "error");
            $errors[] = $e->getMessage();
            Logger::log(LoggerStatus::ERROR, implode(", ", $errors), $e->getCode());
            SecurityUtils::redirectAction("profile");
        }           
    }

    /**
     * Met à jour le mot de passe de l'utilisateur actuel.
     * @throws MyException
     * @return void
     */
    public function updatePassword() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $current_password = $_POST["current_password"] ?? "";
                $new_password = $_POST["new_password"] ?? "";
                $confirm_password = $_POST["confirm_password"] ?? "";

                $user = $this->authService->getUserById($_SESSION['user_id']);
                if ($user === null) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "User not found");
                }

                if (!$this->authService->verifyPassword($user, $current_password)) {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Current password is incorrect");
                }

                if ($this->authService->checkPasswordStrength($new_password) && $this->authService->checkPasswordConfirmation($new_password, $confirm_password)) {
                    $user->setPassword($new_password);
                    $this->authService->updateProfile($user);
                } else {
                    throw new MyException(MyExceptionCase::InvalidProperty, "New password does not meet the required criteria or confirmation does not match");
                }

                addToastNotification("Password updated successfully", "success");
                SecurityUtils::redirectAction("profile");
                exit();
            }
        } catch (MyException $e) {
            addToastNotification("Failed to update password", "error");
            $errors[] = $e->getMessage();
            Logger::log(LoggerStatus::ERROR, implode(", ", $errors), $e->getCode());
            SecurityUtils::redirectAction("profile");
        }
    }

    /**
     * Met à jour les préférences de notification de l'utilisateur actuel.
     * @throws MyException
     * @return void
     */
    public function updateNotifications() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $notifications = isset($_POST["notifications"]) ? 1 : 0;
                $user = $this->authService->getUserById($_SESSION['user_id']);
                if ($user === null) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "User not found");
                }
                $user->setNotifications($notifications);
                $this->authService->updateProfile($user);
                addToastNotification("Notifications updated successfully", "success");
                SecurityUtils::redirectAction("profile");
                exit();
            }
        } catch (MyException $e) {
            addToastNotification("Failed to update notifications", "error");
            $errors[] = $e->getMessage();
            Logger::log(LoggerStatus::ERROR, implode(", ", $errors), $e->getCode());
            SecurityUtils::redirectAction("profile");
            exit();
        }
    }

    /**
     * Permet de reinitialiser le mot de passe de l'utilisateur actuel.
     * @throws MyException
     * @return void
     */
    public function resetPassword() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!SecurityUtils::validateCsrfToken($_POST['csrf_token'] ?? '')) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid CSRF token");
                }
                $password = $_POST["password"] ?? "";
                $confirm_password = $_POST["confirm_password"] ?? "";
                $token = $_POST["token"] ?? "";


                $resetPasswordToken = $this->authService->getResetPasswordToken($token);
                if ($resetPasswordToken === null) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid or expired reset token");
                }
                if (!$this->authService->isResetPasswordTokenIsValid($resetPasswordToken)) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "Invalid or expired reset token");
                }
                $user = $this->authService->getUserById($resetPasswordToken->getUserId());
                if ($user === null) {
                    throw new MyException(MyExceptionCase::InvalidMethod, "User not found");
                }
                if ($this->authService->checkPasswordStrength($password) && $this->authService->checkPasswordConfirmation($password, $confirm_password)) {
                    $this->authService->resetPassword($user, $password);
                } else {
                    throw new MyException(MyExceptionCase::InvalidProperty, "Password does not meet the required criteria or confirmation does not match");
                }
                addToastNotification("Password reset successfully", "success");
                SecurityUtils::redirectAction("login");
                exit();
            }
        } catch (MyException $e) {
            $errors[] = $e->getMessage();
            addToastNotification("Failed to reset password: " . $e->getMessage(), "error");
            Logger::log(LoggerStatus::ERROR, implode(", ", $errors), $e->getCode());
            SecurityUtils::redirectAction("login");
        }
    }
}
