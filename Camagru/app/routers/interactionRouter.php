<?php
function interactionRouter(string $action, InteractionController $interactionController): bool {
    switch ($action) {
        case 'updateLikeStatus':
            if (SecurityUtils::isConnected()) {
                $interactionController->updateLike();
                return true;
            } else {
                return false;
            }
        case 'addComment':
            if (SecurityUtils::isConnected()) {
                $interactionController->addComment();
                return true;
            } else {
                return false;
            }
        case 'getComments':
            $interactionController->getComments();
            return true;
        default:
            return false;
    }
}
