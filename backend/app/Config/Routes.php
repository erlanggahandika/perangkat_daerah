<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Web Routes
$routes->get('/', 'Home::index');

// API Routes
$routes->group('api', [
    'namespace' => 'App\Controllers\Api',
], static function ($routes) {

    // Authentication
    $routes->post('login', 'AuthController::login');

    // Protected Routes
    $routes->group('', ['filter' => 'auth'], static function ($routes) {
        $routes->post('logout', 'AuthController::logout');
        $routes->get('me', 'AuthController::me');
    });

});