<?php

namespace App\Filters;

use App\Libraries\CurrentUser;
use App\Models\ApiTokenModel;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Ambil Bearer Token dari header Authorization
        $authorization = $request->getHeaderLine('Authorization');

        if (! preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches)) {
            return $this->unauthorized('Token tidak ditemukan');
        }

        $plainToken = trim($matches[1]);

        // Hash token untuk pencarian database
        $tokenHash = hash('sha256', $plainToken);

        // Cari token yang masih berlaku
        $token = model(ApiTokenModel::class)
            ->where('token_hash', $tokenHash)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if (! $token) {
            return $this->unauthorized('Token tidak valid atau sudah kedaluwarsa');
        }

        // Ambil data pengguna
        $user = model(UserModel::class)->find($token['user_id']);

        if (! $user) {
            return $this->unauthorized('Pengguna tidak ditemukan');
        }

        // Simpan pengguna dan token untuk controller
        CurrentUser::set($user, $token);

        // Update waktu penggunaan token
        model(ApiTokenModel::class)->update(
            $token['id'],
            ['last_used_at' => date('Y-m-d H:i:s')]
        );
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak membutuhkan proses tambahan.
    }

    private function unauthorized(string $message)
    {
        return service('response')
            ->setStatusCode(401)
            ->setJSON([
                'status'  => false,
                'message' => $message,
                'data'    => null,
            ]);
    }
}