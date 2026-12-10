<?php

namespace App\Services;

use App\Libraries\CurrentUser;
use App\Models\ApiTokenModel;
use App\Models\PerangkatDaerahModel;
use App\Models\UserModel;

class AuthService
{
    /**
     * Autentikasi pengguna dan membuat API token.
     */
    public function login(string $username, string $password): ?array
    {
        // Cari pengguna berdasarkan username
        $user = model(UserModel::class)
            ->where('username', $username)
            ->first();

        // Verifikasi username dan password
        if (! $user || ! password_verify($password, $user['password'])) {
            return null;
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
            // Ganti token sebelumnya
            $apiTokenModel->update($existingToken['id'], $tokenData);
        } else {
            // Simpan token baru
            $apiTokenModel->insert([
                'user_id' => $user['id'],
            ] + $tokenData);
        }

        return [
            'token' => $token,
            'user'  => $this->bentukUser($user),
        ];
    }

    /**
     * Mengambil daftar developer yang aktif.
     */
    public function getDataDeveloper(): array
    {
        $developers = model(UserModel::class)
            ->select('id, peran, nama, is_active')
            ->where('peran', 'developer')
            ->where('is_active', 1)
            ->orderBy('nama', 'ASC')
            ->findAll();

        return array_map(static function ($developer) {
            return [
                'id'     => (int) $developer['id'],
                'peran'  => $developer['peran'],
                'nama'   => $developer['nama'],
                'active' => (bool) $developer['is_active'],
            ];
        }, $developers);
    }

    public function getDataUsers(): array
    {
        return model(UserModel::class)
            ->select([
                'users.id',
                'users.nama',
                'users.peran',
                'users.email',
                'users.perangkat_daerah_id',
                'pd.nama AS nama_perangkat_daerah',
            ])
            ->join(
                'perangkat_daerah pd',
                'pd.id = users.perangkat_daerah_id',
                'left'
            )
            ->findAll();
    }
    
    /**
     * Menghapus API token pengguna yang sedang login.
     */
    public function logout(): void
    {
        $token = CurrentUser::token();

        model(ApiTokenModel::class)->delete($token['id']);
    }

    /**
     * Mengambil profil pengguna yang sedang login.
     */
    public function me(): array
    {
        return $this->bentukUser(CurrentUser::user());
    }

    /**
     * Membentuk data pengguna tanpa informasi sensitif.
     */
    private function bentukUser(array $user): array
    {
        $pd = model(PerangkatDaerahModel::class)
            ->find($user['perangkat_daerah_id']);

        return [
            'id'               => (int) $user['id'],
            'nama'             => $user['nama'],
            'username'         => $user['username'],
            'peran'            => $user['peran'],
            'perangkat_daerah' => $pd['nama'] ?? null,
        ];
    }
}