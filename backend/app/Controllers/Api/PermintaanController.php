<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Exceptions\ForbiddenException;
use App\Exceptions\InvalidTransitionException;
use App\Exceptions\ValidationException;
use App\Libraries\CurrentUser;
use App\Models\LampiranModel;
use App\Services\LampiranService;
use App\Services\PermintaanService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class PermintaanController extends BaseController
{
    // ============================================================
    // DEPENDENCIES
    // ============================================================

    private ?PermintaanService $permintaanService = null;

    private function permintaan(): PermintaanService
    {
        return $this->permintaanService ??= new PermintaanService();
    }

    private ?LampiranService $lampiranService = null;

    private function lampiran(): LampiranService
    {
        return $this->lampiranService ??= new LampiranService();
    }

    // ============================================================
    // EXCEPTION HANDLER
    // ============================================================

    /**
     * Menangani error agar respons API memiliki format konsisten.
     * Detail error hanya ditampilkan pada environment development.
     */
    public function _remap($method, ...$params)
    {
        try {
            if (! method_exists($this, $method)) {
                return $this->gagal('Endpoint tidak ditemukan', 404);
            }

            return $this->{$method}(...$params);

        } catch (ValidationException $e) {
            return $this->gagal(
                $e->getMessage(),
                422,
                $e->getErrors()
            );

        } catch (InvalidTransitionException $e) {
            return $this->gagal($e->getMessage(), 422);

        } catch (ForbiddenException $e) {
            return $this->gagal($e->getMessage(), 403);

        } catch (PageNotFoundException $e) {
            return $this->gagal(
                'Permintaan tidak ditemukan',
                404
            );

        } catch (Throwable $e) {
            log_message(
                'error',
                '[API] {message} in {file}:{line}',
                [
                    'message' => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                ]
            );

            if (ENVIRONMENT === 'development') {
                return $this->gagal(
                    $e->getMessage(),
                    500,
                    [
                        'exception' => get_class($e),
                        'file'      => $e->getFile(),
                        'line'      => $e->getLine(),
                        'trace'     => $e->getTraceAsString(),
                    ]
                );
            }

            return $this->gagal(
                'Terjadi kesalahan pada server',
                500
            );
        }
    }

    // ============================================================
    // 1. UMUM - ADMIN, OPERATOR, DEVELOPER
    // ============================================================

    /**
     * GET /api/permintaan
     *
     * Mengambil daftar permintaan berdasarkan hak akses pengguna.
     * Akses: Admin, Operator, Developer.
     */
    public function index()
    {
        $user = CurrentUser::user();

        $status = $this->request->getGet('status');

        $page = max(
            1,
            (int) ($this->request->getGet('page') ?? 1)
        );

        $perPage = min(
            100,
            max(1, (int) ($this->request->getGet('per_page') ?? 10))
        );

        if (
            $status !== null
            && $status !== ''
            && ! in_array($status, PermintaanService::STATUS, true)
        ) {
            throw new ValidationException([
                'status' => ['Status tidak valid'],
            ]);
        }

        [$rows, $total] = $this->permintaan()->daftar(
            $user,
            $status ?: null,
            $page,
            $perPage
        );

        $data = array_map(
            fn ($r) => [
                'id'               => (int) $r['id'],
                'nomor'            => $r['nomor'],
                'judul'            => $r['judul'],
                'jenis'            => $r['jenis'],
                'status'           => $r['status'],
                'prioritas'        => $r['prioritas'],
                'perangkat_daerah' => $r['perangkat_daerah'],
                'target_tanggal'   => $r['target_tanggal'],
                'updated_at'       => $this->iso($r['updated_at']),
            ],
            $rows
        );

        return $this->sukses(
            $data,
            'Data permintaan berhasil diambil',
            [
                'page'     => $page,
                'per_page' => $perPage,
                'total'    => $total,
            ]
        );
    }

    /**
     * GET /api/permintaan/{id}
     *
     * Mengambil detail permintaan beserta riwayat status dan lampiran.
     * Akses: Admin, Operator, Developer sesuai hak akses data.
     */
    public function show($id = null)
    {
        $p = $this->permintaan()->detail((int) $id);

        if (! $p) {
            return $this->gagal('Permintaan tidak ditemukan', 404);
        }

        if (! $this->permintaan()->bolehLihat($p, CurrentUser::user())) {
            return $this->gagal(
                'Anda tidak berhak mengakses data ini',
                403
            );
        }

        return $this->sukses(
            $this->bentukDetail($p),
            'Detail permintaan berhasil diambil'
        );
    }

    // ============================================================
    // 2. OPERATOR
    // ============================================================

    /**
     * POST /api/permintaan
     *
     * Membuat permintaan pengembangan aplikasi baru.
     * Akses: Operator.
     */
    public function store()
    {
        $user = CurrentUser::user();
        $in = $this->input();

        $valid = $this->validateData($in, [
            'judul'          => 'required|min_length[5]|max_length[200]',
            'jenis'          => 'required|in_list[aplikasi_baru,pengembangan_fitur,perbaikan_bug]',
            'deskripsi'      => 'required|min_length[10]',
            'target_tanggal' => 'permit_empty|valid_date[Y-m-d]',
        ], [
            'judul' => [
                'required'   => 'Judul wajib diisi',
                'min_length' => 'Judul minimal 5 karakter',
            ],
            'jenis' => [
                'required' => 'Jenis wajib diisi',
                'in_list'  => 'Jenis tidak valid',
            ],
            'deskripsi' => [
                'required'   => 'Deskripsi wajib diisi',
                'min_length' => 'Deskripsi minimal 10 karakter',
            ],
            'target_tanggal' => [
                'valid_date' => 'Format tanggal harus YYYY-MM-DD',
            ],
        ]);

        if (! $valid) {
            return $this->gagal(
                'Validasi gagal',
                422,
                array_map(
                    static fn ($e) => (array) $e,
                    $this->validator->getErrors()
                )
            );
        }

        // Status, prioritas, dan developer_id ditentukan server.
        $p = $this->permintaan()->buat($user, [
            'judul'          => $in['judul'],
            'jenis'          => $in['jenis'],
            'deskripsi'      => $in['deskripsi'],
            'target_tanggal' => ($in['target_tanggal'] ?? '') ?: null,
        ]);

        $detail = $this->permintaan()->detail((int) $p['id']);

        return $this->sukses(
            $this->bentukDetail($detail),
            'Permintaan berhasil dibuat',
            null,
            201
        );
    }

    /**
     * PUT /api/permintaan/{id}
     *
     * Mengubah data permintaan yang sudah diajukan.
     *
     * Ketentuan:
     * - Hanya Operator.
     * - Hanya permintaan milik perangkat daerah sendiri.
     * - Hanya permintaan dengan status diajukan.
     */
    public function updatePengajuan($id = null)
    {
        $user = CurrentUser::user();

        $id = (int) $id;

        if ($id <= 0) {
            throw new ValidationException([
                'id' => ['ID permintaan tidak valid'],
            ]);
        }

        $in = $this->input();

        $valid = $this->validateData($in, [
            'judul'          => 'required|min_length[5]|max_length[200]',
            'jenis'          => 'required|in_list[aplikasi_baru,pengembangan_fitur,perbaikan_bug]',
            'deskripsi'      => 'required|min_length[10]',
            'target_tanggal' => 'permit_empty|valid_date[Y-m-d]',
        ], [
            'judul' => [
                'required'   => 'Judul wajib diisi',
                'min_length' => 'Judul minimal 5 karakter',
                'max_length' => 'Judul maksimal 200 karakter',
            ],
            'jenis' => [
                'required' => 'Jenis wajib diisi',
                'in_list'  => 'Jenis permintaan tidak valid',
            ],
            'deskripsi' => [
                'required'   => 'Deskripsi wajib diisi',
                'min_length' => 'Deskripsi minimal 10 karakter',
            ],
            'target_tanggal' => [
                'valid_date' => 'Format tanggal harus YYYY-MM-DD',
            ],
        ]);

        if (! $valid) {
            return $this->gagal(
                'Validasi gagal',
                422,
                array_map(
                    static fn ($e) => (array) $e,
                    $this->validator->getErrors()
                )
            );
        }

        // Update dilakukan melalui Service.
        // Service memeriksa kepemilikan dan status permintaan.
        $this->permintaan()->ubahPengajuan($id, $user, [
            'judul'          => trim($in['judul']),
            'jenis'          => $in['jenis'],
            'deskripsi'      => trim($in['deskripsi']),
            'target_tanggal' => ($in['target_tanggal'] ?? '') ?: null,
        ]);

        $detail = $this->permintaan()->detail($id);

        return $this->sukses(
            $this->bentukDetail($detail),
            'Permintaan berhasil diperbarui'
        );
    }

    /**
     * DELETE /api/permintaan/{id}
     *
     * Menghapus permintaan yang sudah diajukan.
     *
     * Ketentuan:
     * - Hanya Operator.
     * - Hanya permintaan milik perangkat daerah sendiri.
     * - Hanya permintaan dengan status diajukan.
     */
    public function deletePengajuan($id = null)
    {
        $user = CurrentUser::user();

        $id = (int) $id;

        if ($id <= 0) {
            throw new ValidationException([
                'id' => ['ID permintaan tidak valid'],
            ]);
        }

        // Service memeriksa hak akses dan status permintaan.
        $this->permintaan()->hapusPengajuan($id, $user);

        return $this->sukses(
            null,
            'Permintaan berhasil dihapus'
        );
    }

    // ============================================================
    // 3. ADMIN
    // ============================================================

    /**
     * GET /api/data-statistik-admin
     *
     * Mengambil statistik keseluruhan permintaan.
     * Akses: Admin.
     */
    public function getDataStatistik()
    {
        $data = $this->permintaan()->getStatistikdataPermintaan();

        return $this->sukses(
            $data,
            'Statistik permintaan berhasil diambil'
        );
    }

    // ============================================================
    // 4. ADMIN & DEVELOPER
    // ============================================================

    /**
     * PATCH /api/permintaan/{id}/status
     *
     * Mengubah status permintaan sesuai alur proses.
     * Akses: Admin dan Developer.
     */
    public function updateStatus($id = null)
    {
        $user = CurrentUser::user();

        $p = $this->permintaan()->detail((int) $id);

        if (! $p) {
            return $this->gagal('Permintaan tidak ditemukan', 404);
        }

        if (! $this->permintaan()->bolehLihat($p, $user)) {
            return $this->gagal(
                'Anda tidak berhak mengakses data ini',
                403
            );
        }

        $in = $this->input();

        $ke = (string) ($in['status'] ?? '');

        // Validasi status tujuan.
        if (! in_array($ke, PermintaanService::STATUS, true)) {
            throw new ValidationException([
                'status' => ['Status tujuan tidak valid'],
            ]);
        }

        // Penugasan developer hanya dilakukan oleh Admin.
        if (
            $user['peran'] === 'admin'
            && array_key_exists('developer_id', $in)
        ) {
            if (
                $p['status'] !== 'diverifikasi'
                || $ke !== 'disetujui'
            ) {
                throw new ValidationException([
                    'developer_id' => [
                        'Developer hanya dapat ditugaskan saat permintaan disetujui',
                    ],
                ]);
            }

            $developerId = filter_var(
                $in['developer_id'],
                FILTER_VALIDATE_INT
            );

            if ($developerId === false || $developerId <= 0) {
                throw new ValidationException([
                    'developer_id' => ['Developer wajib dipilih'],
                ]);
            }

            $in['developer_id'] = $developerId;
        }

        $this->permintaan()->ubahStatus(
            $p,
            $ke,
            $user,
            $in
        );

        $detail = $this->permintaan()->detail((int) $id);

        return $this->sukses(
            $this->bentukDetail($detail),
            'Status berhasil diubah'
        );
    }

    // ============================================================
    // 5. LAMPIRAN - SESUAI HAK AKSES PENGGUNA
    // ============================================================

    /**
     * POST /api/permintaan/{id}/lampiran
     *
     * Mengunggah lampiran pada tahapan permintaan yang berlangsung.
     */
    public function uploadLampiran($id = null)
    {
        $user = CurrentUser::user();

        $p = $this->permintaan()->detail((int) $id);

        if (! $p) {
            return $this->gagal('Permintaan tidak ditemukan', 404);
        }

        if (! $this->permintaan()->bolehLihat($p, $user)) {
            return $this->gagal(
                'Anda tidak berhak mengakses data ini',
                403
            );
        }

        // Tahap ditentukan server, bukan dari input pengguna.
        $tahap = $p['status'];

        $files = $this->request->getFileMultiple('lampiran') ?? [];

        if (empty($files)) {
            throw new ValidationException([
                'lampiran' => ['Pilih minimal satu file untuk diunggah'],
            ]);
        }

        $hasil = $this->lampiran()->unggahBanyak(
            (int) $id,
            $files,
            $tahap,
            (int) $user['id']
        );

        return $this->sukses(
            $hasil,
            'Lampiran berhasil diunggah',
            null,
            201
        );
    }

    /**
     * GET /api/permintaan/{id}/lampiran/{lampiranId}
     *
     * Menampilkan preview atau mengunduh lampiran.
     */
    public function lihatLampiran(int $permintaanId, int $lampiranId)
    {
        $user = CurrentUser::user();

        $p = $this->permintaan()->detail($permintaanId);

        if (! $p) {
            return $this->gagal('Permintaan tidak ditemukan', 404);
        }

        if (! $this->permintaan()->bolehLihat($p, $user)) {
            return $this->gagal(
                'Anda tidak berhak mengakses data ini',
                403
            );
        }

        // Pastikan lampiran memang milik permintaan tersebut.
        $lampiranModel = new LampiranModel();

        $lampiran = $lampiranModel
            ->where('id', $lampiranId)
            ->where('permintaan_id', $permintaanId)
            ->first();

        if (! $lampiran) {
            return $this->gagal('Lampiran tidak ditemukan', 404);
        }

        // Mencegah path traversal.
        $namaFile = basename($lampiran['path']);

        $path = WRITEPATH . 'uploads/lampiran/' . $namaFile;

        if (! is_file($path) || ! is_readable($path)) {
            return $this->gagal(
                'File tidak ditemukan di server',
                404
            );
        }

        // Deteksi MIME berdasarkan isi file.
        $mime = mime_content_type($path) ?: 'application/octet-stream';

        $allowedPreview = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];

        if (! in_array($mime, $allowedPreview, true)) {
            return $this->gagal(
                'Tipe file tidak mendukung preview',
                415
            );
        }

        // Gambar dan PDF ditampilkan langsung.
        // Dokumen Office diunduh sebagai lampiran.
        $inline = in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf',
        ], true);

        $disposition = $inline ? 'inline' : 'attachment';

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', $disposition)
            ->setHeader('Content-Length', (string) filesize($path))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($path));
    }

    // ============================================================
    // 6. HELPER METHODS - INTERNAL CONTROLLER
    // ============================================================

    /**
     * Membentuk data detail menggunakan whitelist kolom.
     */
    private function bentukDetail(array $p): array
    {
        return [
            'id'                => (int) $p['id'],
            'nomor'             => $p['nomor'],
            'judul'             => $p['judul'],
            'jenis'              => $p['jenis'],
            'deskripsi'          => $p['deskripsi'],
            'target_tanggal'     => $p['target_tanggal'],
            'status'             => $p['status'],
            'prioritas'          => $p['prioritas'],
            'alasan_penolakan'   => $p['alasan_penolakan'],
            'perangkat_daerah'   => $p['perangkat_daerah'],
            'pemohon'            => $p['pemohon'],
            'developer'          => $p['developer'],
            'created_at'         => $this->iso($p['created_at']),
            'updated_at'         => $this->iso($p['updated_at']),

            'riwayat_status' => array_map(
                fn ($r) => [
                    'status_dari' => $r['status_dari'],
                    'status_ke'   => $r['status_ke'],
                    'oleh'        => $r['oleh'],
                    'catatan'     => $r['catatan'],
                    'waktu'       => $this->iso($r['waktu']),
                ],
                $p['riwayat_status']
            ),

            'lampiran' => array_map(
                static fn ($file) => [
                    'id'         => (int) $file['id'],
                    'nama_file'  => $file['nama_file'],
                    'ukuran'     => (int) $file['ukuran'],
                    'tipe'       => $file['tipe'],
                    'tahap'      => $file['tahap'],
                    'user_id'    => $file['user_id']
                        ? (int) $file['user_id']
                        : null,
                    'created_at' => $file['created_at'],
                ],
                $this->lampiran()->daftar((int) $p['id'])
            ),
        ];
    }

    /**
     * Membentuk respons sukses.
     */
    private function sukses(
        mixed $data = null,
        string $message = 'Berhasil',
        ?array $meta = null,
        int $code = 200
    ): ResponseInterface {
        $body = [
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ];

        if ($meta !== null) {
            $body['meta'] = $meta;
        }

        return $this->response
            ->setStatusCode($code)
            ->setJSON($body);
    }

    /**
     * Membentuk respons gagal.
     */
    private function gagal(
        string $message,
        int $code,
        array $errors = []
    ): ResponseInterface {
        $body = [
            'success' => false,
            'message' => $message,
            'data'    => null,
        ];

        if (! empty($errors)) {
            $body['errors'] = $errors;
        }

        return $this->response
            ->setStatusCode($code)
            ->setJSON($body);
    }

    /**
     * Membaca body JSON atau form-data.
     */
    private function input(): array
    {
        try {
            $json = $this->request->getJSON(true);
        } catch (Throwable) {
            $json = null;
        }

        return is_array($json)
            ? $json
            : ($this->request->getPost() ?? []);
    }

    /**
     * Mengubah waktu menjadi format ISO 8601.
     */
    private function iso(?string $waktu): ?string
    {
        return $waktu ? date('c', strtotime($waktu)) : null;
    }
}