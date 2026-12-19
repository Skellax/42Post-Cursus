<?php

// Contrôleur pour la gestion des opérations liées aux données

class DataController {

    private UserRepository $userRepository;



    public function __construct() {
        $this->userRepository = new UserRepository();
    }


    /**
     * Rend les données pour un utilisateur spécifique.
     * @param int $userId
     * @return array
     */
    public function renderDataUser(int $userId) : array {
        $userData = [];
        try {
            $user = $this->userRepository->getUserById($userId);
            if ($user !== null) {
                $userData = [
                    'id' => $user->getUserId(),
                    'username' => $user->getUsername(),
                    'email' => $user->getEmail(),
                    'notifications' => $user->getNotifications()
                ];
            }
        } catch (Exception $e) {
            Logger::log(LoggerStatus::ERROR, "Error rendering user data: " . $e->getMessage(), $e->getCode());
        }
        return $userData;
    }
}