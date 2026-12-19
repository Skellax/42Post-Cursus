<?php

class SecurityUtils {
    /**
     * Génère un token sécurisé aléatoire.
    * @return string
    */
    public static function generate_token(): string
    {
        return bin2hex(random_bytes(32));
    }


    /**
     * Génère un token CSRF et le stocke dans la session s'il n'est pas déjà défini.
     * @return string
     */
    public static function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = SecurityUtils::generate_token();
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Valide le token CSRF fourni par rapport à celui stocké dans la session.
     * @param string $token Le token CSRF à valider.
     * @return bool
     */
    public static function validateCsrfToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Vérifie si l'utilisateur est actuellement connecté (connecté).
     * @return bool
     */
    public static function isConnected(): bool
    {
        return !empty($_SESSION['user_id']);
    }


    /**
     * Redirige l'utilisateur vers l'URL spécifiée avec un code de statut HTTP optionnel.
     * @param string $url L'URL vers laquelle rediriger l'utilisateur.
     * @param int $code Le code de statut HTTP à utiliser pour la redirection.
     * @return void
     */
    public static function redirect(string $url, int $code = 302): void
    {
        $saveurl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        http_response_code($code);
        header("Location: $saveurl");  
        exit;
    }

    /**
     * Redirige l'utilisateur vers l'action spécifiée au sein de l'application.
     * @param string $action L'action vers laquelle rediriger l'utilisateur.
     * @param int $code Le code de statut HTTP à utiliser pour la redirection.
     * @return void
     */
    public static function redirectAction(string $action, int $code = 302): void
    {
        SecurityUtils::redirect("/$action", $code);
    }

    /**
     * End of SecurityUtils class
     */
}


    







