<?php

// Contrôleur pour le rendu des vues
class ViewController {

    public function __construct() {}

    /**
     * Rend une vue avec les données fournies.
     * @param string $view Le nom de la vue à rendre.
     * @param array $data Les données à passer à la vue (optionnel).
     * @return void
     */
    public function render(string $view, array $data = []) {
        try {
            extract($data);
            require_once(__DIR__ . "/../views/{$view}.php");
        } catch (Exception $e) {
            
        }
    }


    /**
     * Retourne les fichiers CSS pour la vue de l'éditeur.
     * @return array
     */
    public function editorViewCss(): array {
        return [
            "/styles/style.css",
            "/styles/editor.css"
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue de l'éditeur.
     * @return array
     */
    public function editorViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/editor.js"
        ];
    }


    /**
     * Retourne les fichiers CSS pour la vue de connexion.
     * @return array
     */
    public function LoginViewCss(): array {
        return [
            "/styles/style.css",
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue de connexion.
     * @return array
     */
    public function LoginViewJs(): array {
        return [
            "/scripts/app.js",
        ];
    }

    /**
     * Retourne les fichiers CSS pour la vue d'enregistrement.
     * @return array
     */
    public function RegisterViewCss(): array {
        return [
            "/styles/style.css",
        ];
    }
    /**
     * Retourne les fichiers JavaScript pour la vue d'enregistrement.
     * @return array
     */
    public function RegisterViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/register.js"
        ];
    }


    /**
     * Retourne les fichiers CSS pour la vue d'inscription.
     * @return array
     */
    public function InscriptionViewCss(): array {
        return [
            "/styles/style.css",
            "/styles/inscription.css"
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue d'inscription.
     * @return array
     */
    public function InscriptionViewJs(): array {
        return [
            "/scripts/app.js",
        ];
    }


    /**
     * Retourne les fichiers CSS pour la vue de profil.
     * @return array
     */
    public function ProfileViewCss(): array {
        return [
            "/styles/style.css",
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue de profil.
     * @return array
     */
    public function ProfileViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/updateProfile.js"

        ];
    }

    /**
     * Retourne les fichiers CSS pour la vue d'accueil.
     * @return array
     */
    public function HomeViewCss(): array {
        return [
            "/styles/style.css",
            "/styles/home.css"
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue d'accueil.
     * @return array
     */
    public function HomeViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/gallery.js"
        ];
    }

    /**
     * Retourne les fichiers CSS pour la vue de réinitialisation du mot de passe.
     * @return array
     */
    public function resetPasswordViewCss(): array {
        return [
            "/styles/style.css",
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue de réinitialisation du mot de passe.
     * @return array
     */

    public function resetPasswordViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/resetPassword.js"
        ];
    }



    /**
     * Retourne les fichiers CSS pour la vue de l'image.
     * @return array
     */
    public function PictureViewCss(): array {
        return [
            "/styles/style.css",
            "/styles/viewPicture.css"
        ];
    }

    /**
     * Retourne les fichiers JavaScript pour la vue de l'image.
     * @return array
     */
    public function PictureViewJs(): array {
        return [
            "/scripts/app.js",
            "/scripts/viewPicture.js"
        ];
    }
}