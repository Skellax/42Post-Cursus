<?php 

function userRouter(string $action, UserController $userController): bool {
    switch ($action) {
        case "registered":
            $userController->register();
            return true;
        case "updateProfile":
            $userController->updateProfile();
            return true;
        case "updatePassword":
            $userController->updatePassword();
            return true;
        case "updateNotifications":
            $userController->updateNotifications();
            return true;        
        case "passwordReseted":
            $userController->resetPassword();
            return true;
        default:
            return false;
    }
}