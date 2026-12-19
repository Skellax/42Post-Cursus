<?php
function pictureRouter(string $action, PictureController $pictureController): bool {
    switch ($action) {
        case 'getFilters':
            $pictureController->getFilters();
            return true;
        case 'getGalleryForUserId':
            $pictureController->getPicturesForUserId();
            return true;
        case 'getGalleryPictures':
            $pictureController->getGalleryPictures();
            return true;
        case 'getPictureById':
            $pictureController->getPictureById();
            return true;
        case 'saveCapturedImage':
            if (SecurityUtils::isConnected()) {
                $pictureController->saveCapturedImage();
                return true;
            } else {
                return false;
            }
        case 'deletePicture':
            if (SecurityUtils::isConnected()) {
                $pictureController->deletePicture();
                return true;
            } else {
                return false;
            }
        default:
            return false;
    }
}
