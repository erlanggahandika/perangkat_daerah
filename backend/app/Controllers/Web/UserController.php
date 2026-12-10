<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;

class UserController extends BaseController
{
    /**
     * GET /users
     * Menampilkan halaman kelola pengguna.
     */
    public function index()
    {
        return view('users/index', [
            'halaman' => 'users',
            'judul'   => 'Kelola Pengguna',
        ]);
    }
}