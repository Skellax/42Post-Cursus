<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/post_added' => [[['_route' => 'app_post_added', '_controller' => 'App\\Controller\\PostsController::addPost'], null, ['POST' => 0], null, false, false, null]],
        '/connexion' => [[['_route' => 'app_connexion', '_controller' => 'App\\Controller\\RouterController::connexion'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RouterController::register'], null, null, null, false, false, null]],
        '/home' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\RouterController::homePage'], null, null, null, false, false, null]],
        '/admin' => [[['_route' => 'app_admin', '_controller' => 'App\\Controller\\RouterController::adminPage'], null, null, null, false, false, null]],
        '/add_post' => [[['_route' => 'app_add_post_form', '_controller' => 'App\\Controller\\RouterController::showAddPostForm'], null, null, null, false, false, null]],
        '/create_user' => [[['_route' => 'app_register_user', '_controller' => 'App\\Controller\\UserController::createUser'], null, ['POST' => 0], null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\UserController::login'], null, ['POST' => 0], null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\UserController::logout'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/vote/([^/]++)(*:56)'
                .'|/update_post/([^/]++)(*:84)'
                .'|/post/([^/]++)(*:105)'
                .'|/delete_user/([^/]++)(*:134)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        56 => [[['_route' => 'app_vote', '_controller' => 'App\\Controller\\PostsController::addVotes'], ['postId'], ['POST' => 0], null, false, true, null]],
        84 => [[['_route' => 'app_update_post', '_controller' => 'App\\Controller\\PostsController::updatePost'], ['postId'], ['POST' => 0], null, false, true, null]],
        105 => [[['_route' => 'app_post_details', '_controller' => 'App\\Controller\\RouterController::showDetailsPost'], ['id'], null, null, false, true, null]],
        134 => [
            [['_route' => 'app_delete_user', '_controller' => 'App\\Controller\\UserController::deleteUser'], ['id'], ['POST' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
