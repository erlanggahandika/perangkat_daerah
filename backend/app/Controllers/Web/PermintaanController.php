<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;

/**
 * Menangani halaman autentikasi web berbasis API token.
 */
class PermintaanController extends BaseController
{
    /**
     * GET /
     * Mengarahkan pengguna ke halaman login.
     */
     public function index()
    {
        return view('permintaan/index', [
            'halaman' => 'permintaan',
            'judul'   => 'Daftar Permintaan',
        ]);
    }

    /**
     * GET /login
     * Menampilkan halaman login.
     */
     public function detail($id)
    {
        return view('permintaan/detail', [
            'halaman' => 'permintaan',
            'judul'   => 'Detail Permintaan',
            'id'      => (int) $id,
        ]);
    }
    
}