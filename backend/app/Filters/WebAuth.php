<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Melindungi halaman web: hanya pengguna dengan sesi login dan akun aktif. */
class WebAuth implements FilterInterface
{
    /** Alihkan ke halaman login bila sesi tidak sah. */
    public function before(RequestInterface $request, $arguments = null)
    {
        $id   = session('user_id');
        $user = $id ? (new UserModel())->find($id) : null;

        if ($user === null || (int) $user['is_active'] !== 1) {
            session()->remove('user_id');

            return redirect()->to('/login');
        }

        return null;
    }

    /** Halaman terlindung tidak boleh disimpan di cache browser. */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store');
    }
}
