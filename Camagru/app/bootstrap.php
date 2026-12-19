<?php
// Bootstrap file for initializing the application
session_start();

require_once __DIR__ . '/config/env.php';
loadEnv(__DIR__ . '/../.env');

require_once __DIR__ . '/config/database.php';



require_once __DIR__ . '/enums/exception.php';
//UTILS
require_once __DIR__ . '/utils/security.php';
require_once __DIR__ . '/utils/mail.php';
require_once __DIR__ . '/utils/logger.php';
require_once __DIR__ . '/utils/notifications.php';
//SERVICES
require_once __DIR__ . '/services/authService.php';
require_once __DIR__ . '/services/pictureService.php';
require_once __DIR__ . '/services/interactionService.php';
//CONTROLLERS
require_once __DIR__ . '/controllers/user.php';
require_once __DIR__ . '/controllers/auth.php';
require_once __DIR__ . '/controllers/view.php';
require_once __DIR__ . '/controllers/data.php';
require_once __DIR__ . '/controllers/picture.php';
require_once __DIR__ . '/controllers/interaction.php';
//ROUTERS
require_once __DIR__ . '/routers/authRouter.php';
require_once __DIR__ . '/routers/pictureRouter.php';
require_once __DIR__ . '/routers/userRouter.php';
require_once __DIR__ . '/routers/interactionRouter.php';









