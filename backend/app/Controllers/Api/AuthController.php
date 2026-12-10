<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use Throwable;

class AuthController extends ApiBaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    // POST /api/login
    public function login()
    {
        try {
            $in = $this->bacaJson();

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
                return $this->gagalValidasi(
                    $this->validator->getErrors()
                );
            }

            $hasil = $this->authService->login(
                $in['username'],
                $in['password']
            );

            if (! $hasil) {
                return $this->gagal(
                    'Username atau password salah',
                    401
                );
            }

            return $this->sukses(
                $hasil,
                'Login berhasil'
            );
        } catch (Throwable $e) {
            return $this->galatServer($e, 'login');
        }
    }

    public function dataDeveloper()
    {
        try {
           $data = $this->authService->getDataDeveloper();

           return $this->sukses(
              $data,
              'data debveloper berhasil diambil'
           );
        } catch (Throwable $e) {
            log_message('error', '[AuthController::dataDeveloper] ' . $e->getMessage());
            return $this->gagal(
                'Gagal mengambil data developer',
                400
            );
        }
    }

    // POST /api/logout
    public function logout()
    {
        try {
            $this->authService->logout();

            return $this->sukses(
                null,
                'Logout berhasil'
            );
        } catch (Throwable $e) {
            return $this->galatServer($e, 'logout');
        }
    }

    // GET /api/me
    public function me()
    {
        try {
            $user = $this->authService->me();

            return $this->sukses(
                $user,
                'Data pengguna berhasil diambil'
            );
        } catch (Throwable $e) {
            return $this->galatServer($e, 'me');
        }
    }

    //get data all user admin
    public function dataAllUsers()
    {
        try {
            //code...
            $data = $this->authService->getDataUsers();

            return $this->sukses(
                $data,
                'Data Seluruh User Berhasil Diambil'
            );
        } catch (Throwable $e) {
            return $this->galatServer($e, 'me');
        }
    }
    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

    /**
     * Membaca body JSON.
     */
    private function bacaJson(): array
    {
        try {
            $json = $this->request->getJSON(true);
        } catch (Throwable) {
            return [];
        }

        return is_array($json) ? $json : [];
    }

    /**
     * Mencatat error dan mengembalikan response 500.
     */
    private function galatServer(Throwable $e, string $aksi)
    {
        log_message(
            'error',
            "[API/Auth::$aksi] " .
            $e->getMessage() .
            ' @ ' .
            $e->getFile() .
            ':' .
            $e->getLine()
        );

        return $this->gagal(
            'Terjadi kesalahan pada server',
            500
        );
    }
}