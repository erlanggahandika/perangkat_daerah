<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;

/**
 * Menangani halaman autentikasi web berbasis API token.
 */
class AuthController extends BaseController
{
    /**
     * GET /
     * Mengarahkan pengguna ke halaman login.
     */
    public function beranda()
    {
        return redirect()->to('/login');
    }

    /**
     * GET /login
     * Menampilkan halaman login.
     */
    public function form()
    {
        return view('auth/login', [
            'halaman' => 'login',
            'judul'   => 'Masuk',
        ]);
    }
}