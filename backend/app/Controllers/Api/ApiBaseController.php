<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class ApiBaseController extends ResourceController
{
    protected $format = 'json';

    /**
     * Mengambil data JSON dari request.
     */
    protected function input(): array
    {
        return $this->request->getJSON(true) ?? [];
    }

    /**
     * Validasi data request.
     */
    
    /**
     * Mengirim respons sukses.
     */
    protected function sukses(
        $data = null,
        string $pesan = 'Berhasil',
        int $kode = 200
    ) {
        return $this->respond([
            'status'  => true,
            'message' => $pesan,
            'data'    => $data,
        ], $kode);
    }

    /**
     * Mengirim respons gagal.
     */
    protected function gagal(
        string $pesan = 'Terjadi kesalahan',
        int $kode = 400
    ) {
        return $this->respond([
            'status'  => false,
            'message' => $pesan,
            'data'    => null,
        ], $kode);
    }

    /**
     * Mengirim respons ketika validasi gagal.
     */
    protected function gagalValidasi(array $errors)
    {
        return $this->respond([
            'status'  => false,
            'message' => 'Validasi gagal',
            'errors'  => $errors,
        ], 422);
    }
}