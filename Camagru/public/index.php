<?php 

require_once __DIR__ . '/../app/bootstrap.php';


// initialize token 
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = SecurityUtils::csrfToken();
}

// ajouter une fonction pour verifier les fichiers dans le dossier gallery et supprimer ceux qui ne sont pas dans la bdd)


$userController = new UserController();
$authController = new AuthController();
$viewController = new ViewController();
$dataController = new DataController();
$pictureController = new PictureController();
$interactionController = new InteractionController();


if (isset($_GET['action']) && $_GET['action'] !== ''){
    $action = $_GET['action'];
    if (authRouter($action, $authController, $viewController, $dataController)) {
        return;
    } elseif (userRouter($action, $userController)) {
        return;
    } elseif (pictureRouter($action, $pictureController)) {
        return;
    } elseif (interactionRouter($action, $interactionController)) {
        return;
    } else {

        $viewController->render("404_view", [
            'cssFiles' => ['styles/style.css', 'styles/home.css'],
            'jsFiles' => ['scripts/app.js', 'scripts/gallery.js']
        ]);
    }
}
else
{
    $viewController->render("home", [
        'cssFiles' => ['styles/style.css', 'styles/home.css'],
        'jsFiles' => ['scripts/app.js', 'scripts/gallery.js']
    ]);
}
