<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================
// WEB ROUTES
// Autentikasi menggunakan session (webauth).
// ============================================================

// Authentication
$routes->get('/', 'Web\AuthController::beranda');
$routes->get('login', 'Web\AuthController::form');
$routes->post('loginweb', 'Web\AuthController::login');
$routes->post('logout', 'Web\AuthController::logout');

// Permintaan
    $routes->get('permintaan', 'Web\PermintaanController::index');
    $routes->get('permintaan/(:num)', 'Web\PermintaanController::detail/$1');

$routes->get('users', 'Web\UserController::index');

// ============================================================
// API ROUTES
// Autentikasi menggunakan Bearer Token (auth).
// ============================================================

$routes->group('api', [
    'namespace' => 'App\Controllers\Api',
], static function (RouteCollection $routes) {

    // --------------------------------------------------------
    // 1. AUTHENTICATION
    // --------------------------------------------------------

    // Login: maksimal 5 percobaan per menit per IP.
    // Tidak memerlukan Bearer Token.
    $routes->post('login', 'AuthController::login', [
        'filter' => 'throttle',
    ]);


    // --------------------------------------------------------
    // PROTECTED API
    // Seluruh endpoint di bawah membutuhkan Bearer Token.
    // --------------------------------------------------------

    $routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {

        // ====================================================
        // AUTHENTICATION & USER IDENTITY
        // ADMIN, OPERATOR, DEVELOPER
        // ====================================================

        $routes->post('logout', 'AuthController::logout');
        $routes->get('me', 'AuthController::me');


        // ====================================================
        // PERMINTAAN - GENERAL
        // ADMIN, OPERATOR, DEVELOPER
        // ====================================================

        // Melihat daftar permintaan sesuai hak akses.
        $routes->get('permintaan', 'PermintaanController::index');

        // Melihat detail permintaan sesuai hak akses.
        $routes->get('permintaan/(:num)', 'PermintaanController::show/$1');


        // ====================================================
        // OPERATOR
        // ====================================================

        // Membuat permintaan pengembangan aplikasi.
        $routes->post('permintaan', 'PermintaanController::store', [
            'filter' => 'role:operator',
        ]);

        $routes->put('permintaan/(:num)', 'PermintaanController::updatePengajuan/$1', [
            'filter' => 'role:operator',
        ]);

        $routes->delete('permintaan/(:num)', 'PermintaanController::deletePengajuan/$1', [
            'filter' => 'role:operator',
        ]);


        // ====================================================
        // ADMIN
        // ====================================================

        // Mengambil statistik seluruh permintaan.
        $routes->get('data-statistik-admin', 'PermintaanController::getDataStatistik', [
            'filter' => 'role:admin',
        ]);

        // Mengambil daftar developer untuk penugasan.
        $routes->get('getdeveloper', 'AuthController::dataDeveloper', [
            'filter' => 'role:admin',
        ]);

        // Mengambil daftar User
        $routes->get('get-data-users', 'AuthController::dataAllUsers', [
            'filter' => 'role:admin',
        ]);


        // ====================================================
        // ADMIN & DEVELOPER
        // ====================================================

        // Memperbarui status permintaan.
        $routes->patch('permintaan/(:num)/status', 'PermintaanController::updateStatus/$1', [
            'filter' => 'role:admin,developer',
        ]);


        // ====================================================
        // LAMPIRAN
        // ADMIN, OPERATOR, DEVELOPER
        // ====================================================

        // Mengunggah lampiran.
        $routes->post('permintaan/(:num)/lampiran', 'PermintaanController::uploadLampiran/$1');

        // Melihat atau mengunduh lampiran.
        $routes->get(
            'permintaan/(:num)/lampiran/(:num)',
            'PermintaanController::lihatLampiran/$1/$2'
        );
    });


    // --------------------------------------------------------
    // CATCH-ALL
    // Endpoint API yang tidak ditemukan menghasilkan JSON 404.
    // --------------------------------------------------------

    $routes->match(
        ['get', 'post', 'put', 'patch', 'delete'],
        '(:any)',
        'NotFoundController::index'
    );
});