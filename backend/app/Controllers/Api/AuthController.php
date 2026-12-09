<?php

namespace App\Controllers\Api;

use App\Libraries\CurrentUser;
use App\Models\ApiTokenModel;
use App\Models\PerangkatDaerahModel;
use App\Models\UserModel;

class AuthController extends ApiBaseController
{
    public function login()
{
    $in = $this->request->getJSON(true) ?? [];

    $valid = $this->validateData($in, [
        'username' => 'required|string',
        'password' => 'required|string',
    ], [
        'username' => [
            'required' => 'Username wajib diisi',
        ],
        'password' => [
            'required' => 'Password wajib diisi',
        ],
    ]);

    if (! $valid) {
        return $this->gagalValidasi($this->validator->getErrors());
    }

    // Cari pengguna berdasarkan username
    $user = model(UserModel::class)
        ->where('username', $in['username'])
        ->first();

    // Gunakan pesan yang sama agar tidak membocorkan keberadaan akun
    if (! $user || ! password_verify($in['password'], $user['password'])) {
        return $this->gagal('Username atau password salah', 401);
    }

    // Buat token baru
    $token = bin2hex(random_bytes(32));

    $apiTokenModel = model(ApiTokenModel::class);

    // Cari token aktif milik pengguna
    $existingToken = $apiTokenModel
        ->where('user_id', $user['id'])
        ->where('expires_at >', date('Y-m-d H:i:s'))
        ->first();

    $tokenData = [
        'token_hash'   => hash('sha256', $token),
        'expires_at'   => date('Y-m-d H:i:s', strtotime('+7 days')),
        'last_used_at' => date('Y-m-d H:i:s'),
    ];

    if ($existingToken) {
        // Perbarui token lama jika masih aktif
        $apiTokenModel->update($existingToken['id'], $tokenData);
    } else {
        // Buat token baru jika belum memiliki token aktif
        $apiTokenModel->insert([
            'user_id' => $user['id'],
            ...$tokenData,
        ]);
    }

    return $this->sukses([
        'token' => $token,
        'user'  => $this->bentukUser($user),
    ], 'Login berhasil');
}

    public function logout()
{
    $token = CurrentUser::token();

    model(ApiTokenModel::class)->update($token['id'], [
        'last_used_at' => date('Y-m-d H:i:s'),
    ]);

    

    return $this->sukses(null, 'Logout berhasil');
}   

    public function me()
    {
        return $this->sukses($this->bentukUser(CurrentUser::user()), 'Data pengguna berhasil diambil');
    }

    /** Respons dibentuk eksplisit: tanpa password, token_hash, atau kolom internal. */
    private function bentukUser(array $user): array
    {
        $pd = model(PerangkatDaerahModel::class)->find($user['perangkat_daerah_id']);

        return [
            'id'               => (int) $user['id'],
            'nama'             => $user['nama'],
            'username'         => $user['username'],
            'peran'            => $user['peran'],
            'perangkat_daerah' => $pd['nama'] ?? null,
        ];
    }
}