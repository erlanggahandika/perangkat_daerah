<?php

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Models\LampiranModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;
use Throwable;

class LampiranService
{
    private const MAX_SIZE = 5 * 1024 * 1024;

    private const ALLOWED_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    /**
     * Mengunggah beberapa lampiran sekaligus.
     */
    public function unggahBanyak(
        int $permintaanId,
        array $files,
        string $tahap,
        int $userId
    ): array {
        $files = array_filter(
            $files,
            static fn ($file) => $file instanceof UploadedFile
                && $file->getError() !== UPLOAD_ERR_NO_FILE
        );

        if (empty($files)) {
            return [];
        }

        $folder = WRITEPATH . 'uploads/lampiran/';

        if (! is_dir($folder) && ! mkdir($folder, 0750, true) && ! is_dir($folder)) {
            throw new RuntimeException('Gagal membuat direktori upload');
        }

        $model = new LampiranModel();
        $hasil = [];
        $fileTersimpan = [];
        $idTersimpan = [];

        try {
            foreach ($files as $file) {
                if (! $file->isValid() || $file->hasMoved()) {
                    throw new ValidationException([
                        'lampiran' => ['File tidak valid atau sudah dipindahkan'],
                    ]);
                }

                if ($file->getSize() > self::MAX_SIZE) {
                    throw new ValidationException([
                        'lampiran' => ['Ukuran setiap file maksimal 5 MB'],
                    ]);
                }

                $mime = $file->getMimeType();

                if (! in_array($mime, self::ALLOWED_TYPES, true)) {
                    throw new ValidationException([
                        'lampiran' => ['Format file tidak diizinkan'],
                    ]);
                }

                $namaAcak = $file->getRandomName();

                $file->move($folder, $namaAcak);

                $path = $folder . $namaAcak;
                $fileTersimpan[] = $path;

                $id = $model->insert([
                    'permintaan_id' => $permintaanId,
                    'tahap'         => $tahap,
                    'user_id'       => $userId,
                    'nama_file'     => $file->getClientName(),
                    'path'          => $namaAcak,
                    'ukuran'        => $file->getSize(),
                    'tipe'          => $mime,
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);

                if (! $id) {
                    throw new RuntimeException('Gagal menyimpan metadata lampiran');
                }

                $idTersimpan[] = $id;

                $hasil[] = [
                    'id'        => (int) $id,
                    'nama_file' => $file->getClientName(),
                    'ukuran'    => $file->getSize(),
                    'tipe'      => $mime,
                    'tahap'     => $tahap,
                ];
            }

            return $hasil;
        } catch (Throwable $e) {
            // Bersihkan file dan metadata jika proses gagal.
            foreach ($fileTersimpan as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }

            foreach ($idTersimpan as $id) {
                $model->delete($id);
            }

            throw $e;
        }
    }

    /**
     * Mengambil daftar lampiran berdasarkan permintaan.
     */
    public function daftar(int $permintaanId): array
    {
        return (new LampiranModel())
            ->where('permintaan_id', $permintaanId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}