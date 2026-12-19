<?php

function authRouter(string $action, AuthController $authController, ViewController $viewController, DataController $dataController): bool {
    switch ($action) {
        case "activate":
            $authController->validateInscription();
            return true;
        case "login":
            $cssFiles = $viewController->LoginViewCss();
            $jsFiles = $viewController->LoginViewJs();
            $viewController->render("login", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "login_sucess":
            $authController->login();
            return true;
        case "inscription":          
            $cssFiles = $viewController->InscriptionViewCss();
            $jsFiles = $viewController->InscriptionViewJs();
            $viewController->render("inscription", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "register":
            $cssFiles = $viewController->RegisterViewCss();
            $jsFiles = $viewController->RegisterViewJs();
            $viewController->render("register", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "viewPicture":
            $cssFiles = $viewController->PictureViewCss();
            $jsFiles = $viewController->PictureViewJs();
            $viewController->render("view_picture", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);

            return true;
        case "forgot_password":
            $cssFiles = $viewController->HomeViewCss();
            $jsFiles = $viewController->HomeViewJs();
            $viewController->render("forgot_password", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "mail_reset_password":
            $authController->sendResetPasswordEmail();
            return true;
        case "reset_password":
            if ($authController->verifyToken()) {
                $cssFiles = $viewController->resetPasswordViewCss();
                $jsFiles = $viewController->resetPasswordViewJs();
                $viewController->render("reset_password", [
                    'cssFiles' => $cssFiles,
                    'jsFiles' => $jsFiles
                ]);
                return true;
            }
            return false;
        case "validation":
            if (!isset($_SESSION['validated']) || $_SESSION['validated'] !== true) {
                return false;
            }
            unset($_SESSION['validated']);
            $cssFiles = $viewController->HomeViewCss();
            $jsFiles = $viewController->HomeViewJs();
            $viewController->render("validation", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "profile":
            if (!SecurityUtils::isConnected()) {
                return false;
            }
            $cssFiles = $viewController->ProfileViewCss();
            $jsFiles = $viewController->ProfileViewJs();

            $userData = $dataController->renderDataUser($_SESSION['user_id']);
            $viewController->render("updateProfile", array_merge($userData, [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]));
            return true;
        case "editor":
            if (!SecurityUtils::isConnected()) {
                return false;
            }
            $cssFiles = $viewController->editorViewCss();
            $jsFiles = $viewController->editorViewJs();
            $viewController->render("editor", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "home":
            $cssFiles = $viewController->HomeViewCss();
            $jsFiles = $viewController->HomeViewJs();
            $viewController->render("home", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        case "logout":
            $authController->logout();
            return true;
        case "404":
            $cssFiles = $viewController->HomeViewCss();
            $jsFiles = $viewController->HomeViewJs();
            $viewController->render("404_view", [
                'cssFiles' => $cssFiles,
                'jsFiles' => $jsFiles
            ]);
            return true;
        default:
            return false;
    }
}