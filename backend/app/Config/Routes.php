<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -----------------------------------------------------------------------------
// Web Routes
// -----------------------------------------------------------------------------
$routes->get('/', 'Web\AuthController::beranda');
$routes->get('login', 'Web\AuthController::form');

//halaman permintaan
$routes->get('/permintaan', 'Web\PermintaanController::index'); //base permintaan
$routes->get('permintaan/(:num)', 'Web\PermintaanController::detail/$1'); //permintaan dtail

// -----------------------------------------------------------------------------
// API Routes
// -----------------------------------------------------------------------------
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function (RouteCollection $routes) {
    // Authentication (dibatasi 5 percobaan per menit per IP)
    $routes->post('login', 'AuthController::login', ['filter' => 'throttle']);

    // Protected Routes (Bearer Token Required)
    $routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
        // User Authentication
        $routes->post('logout', 'AuthController::logout');
        $routes->get('me', 'AuthController::me');

        // Permintaan - All Roles
        $routes->get('permintaan', 'PermintaanController::index');
        $routes->get('permintaan/(:num)', 'PermintaanController::show/$1');

        // Lampiran: unggah (semua peran yang berhak melihat permintaannya)
        $routes->post('permintaan/(:num)/lampiran', 'PermintaanController::uploadLampiran/$1');
        $routes->get(
        'permintaan/(:num)/lampiran/(:num)',
        'PermintaanController::lihatLampiran/$1/$2'
         ); //preview gambar parameter id permintaan + id lampiran

        // Permintaan - Operator Only
        $routes->post('permintaan', 'PermintaanController::store', [
            'filter' => 'role:operator',
        ]);

        // Permintaan Status - Admin and Developer
        $routes->patch('permintaan/(:num)/status', 'PermintaanController::updateStatus/$1', [
            'filter' => 'role:admin,developer',
        ]);

        //ambil dataa developer untuk select kebutuhan update status
        $routes->get('getdeveloper', 'AuthController::dataDeveloper', [
            'filter' => 'role:admin,developer',
        ]);
    });

    // Catch-all: endpoint yang tidak ada selalu dijawab 404 berformat JSON.
    // Harus paling akhir di dalam group 'api'.
    $routes->match(['get', 'post', 'put', 'patch', 'delete'], '(:any)', 'NotFoundController::index');
});