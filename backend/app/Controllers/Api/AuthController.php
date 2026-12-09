<?php

namespace App\Controllers\Api;

use App\Libraries\CurrentUser;
use App\Models\ApiTokenModel;
use App\Models\PerangkatDaerahModel;
use App\Models\UserModel;
use Throwable;

class AuthController extends ApiBaseController
{
    // POST /api/login
    public function login()
    {
        try {
            $in = $this->bacaJson();

            $valid = $this->validateData($in, [
                'username' => 'required|string',
                'password' => 'required|string',
            ], [
                'username' => ['required' => 'Username wajib diisi'],
                'password' => ['required' => 'Password wajib diisi'],
            ]);

            if (! $valid) {
                return $this->gagalValidasi($this->validator->getErrors());
            }

            // Cari pengguna berdasarkan username
            $user = model(UserModel::class)
                ->where('username', $in['username'])
                ->first();

            // Pesan sama untuk username salah dan password salah (tidak membocorkan akun yang ada)
            if (! $user || ! password_verify($in['password'], $user['password'])) {
                return $this->gagal('Username atau password salah', 401);
            }

            // Buat token baru; yang disimpan hanya hash-nya
            $token         = bin2hex(random_bytes(32));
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
                // Token lama diganti (token sebelumnya otomatis tidak berlaku lagi)
                $apiTokenModel->update($existingToken['id'], $tokenData);
            } else {
                $apiTokenModel->insert(['user_id' => $user['id']] + $tokenData);
            }

            return $this->sukses([
                'token' => $token,
                'user'  => $this->bentukUser($user),
            ], 'Login berhasil');
        } catch (Throwable $e) {
            return $this->galatServer($e, 'login');
        }
    }

    // POST /api/logout
    public function logout()
    {
        try {
            $token = CurrentUser::token();

            // Cabut token: hapus dari database agar tidak bisa dipakai lagi
            model(ApiTokenModel::class)->delete($token['id']);

            return $this->sukses(null, 'Logout berhasil');
        } catch (Throwable $e) {
            return $this->galatServer($e, 'logout');
        }
    }

    // GET /api/me
    public function me()
    {
        try {
            return $this->sukses(
                $this->bentukUser(CurrentUser::user()),
                'Data pengguna berhasil diambil'
            );
        } catch (Throwable $e) {
            return $this->galatServer($e, 'me');
        }
    }

    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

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

    /** Baca body JSON; body kosong atau JSON rusak menghasilkan array kosong (lalu ditolak validasi 422). */
    private function bacaJson(): array
    {
        try {
            $json = $this->request->getJSON(true);
        } catch (Throwable) {
            return [];
        }

        return is_array($json) ? $json : [];
    }

    /** Catat galat ke log (tanpa password/token) dan kembalikan 500 JSON tanpa stack trace. */
    private function galatServer(Throwable $e, string $aksi)
    {
        log_message('error', "[API/Auth::$aksi] " . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());

        return $this->gagal('Terjadi kesalahan pada server', 500);
    }
}