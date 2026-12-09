<?php

namespace App\Filters;

use App\Libraries\CurrentUser;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = CurrentUser::user();

        // Ambil daftar peran yang diizinkan.
        $allowedRoles = $arguments ?? [];

        // Periksa hak akses berdasarkan peran pengguna.
        if (! in_array($user['peran'], $allowedRoles, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk mengakses fitur ini',
                    'data'    => null,
                ]);
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        //
    }
}