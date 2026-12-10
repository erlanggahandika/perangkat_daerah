<?php

namespace App\Services;

use App\Exceptions\ForbiddenException;
use App\Exceptions\InvalidTransitionException;
use App\Exceptions\ValidationException;
use App\Models\PermintaanModel;
use App\Models\RiwayatStatusModel;
use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;

class PermintaanService
{
    public const STATUS = [
        'diajukan',
        'diverifikasi',
        'ditolak',
        'disetujui',
        'dikerjakan',
        'selesai',
    ];

    private PermintaanModel $permintaan;
    private RiwayatStatusModel $riwayat;
    private UserModel $users;
    private BaseConnection $db;

    public function __construct()
    {
        $this->permintaan = new PermintaanModel();
        $this->riwayat    = new RiwayatStatusModel();
        $this->users      = new UserModel();
        $this->db         = db_connect();
    }

    /**
     * Mengambil daftar permintaan dengan pembatasan akses berdasarkan peran.
     */
    public function daftar(
        array $user,
        ?string $status,
        int $page,
        int $perPage
    ): array {
        $builder = $this->db->table('permintaan p')
            ->select([
                'p.id',
                'p.nomor',
                'p.judul',
                'p.jenis',
                'p.status',
                'p.prioritas',
                'p.target_tanggal',
                'p.updated_at',
                'pd.nama AS perangkat_daerah',
            ])
            ->join(
                'perangkat_daerah pd',
                'pd.id = p.perangkat_daerah_id'
            );

        $this->scope($builder, $user);

        if ($status !== null) {
            $builder->where('p.status', $status);
        }

        $total = (clone $builder)->countAllResults();

        $rows = $builder
            ->orderBy('p.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return [$rows, $total];
    }

    /**
     * Membatasi data sesuai peran pengguna.
     *
     * Admin     : seluruh permintaan.
     * Developer : permintaan yang ditugaskan kepadanya.
     * Operator  : permintaan dari perangkat daerahnya.
     */
    private function scope($builder, array $user): void
    {
        if ($user['peran'] === 'operator') {
            $builder->where(
                'p.perangkat_daerah_id',
                $user['perangkat_daerah_id']
            );
        } elseif ($user['peran'] === 'developer') {
            $builder->where('p.developer_id', $user['id']);
        }
    }

    /**
     * Mengambil detail permintaan beserta riwayat status.
     */
    public function detail(int $id): ?array
    {
        $permintaan = $this->db->table('permintaan p')
            ->select([
                'p.*',
                'pd.nama AS nama_perangkat_daerah',
                'pemohon.id AS pemohon_id',
                'pemohon.nama AS nama_pemohon',
                'dev.id AS developer_id',
                'dev.nama AS nama_developer',
            ])
            ->join(
                'perangkat_daerah pd',
                'pd.id = p.perangkat_daerah_id'
            )
            ->join(
                'users pemohon',
                'pemohon.id = p.pemohon_id'
            )
            ->join(
                'users dev',
                'dev.id = p.developer_id',
                'left'
            )
            ->where('p.id', $id)
            ->get()
            ->getRowArray();

        if (! $permintaan) {
            return null;
        }

        $riwayat = $this->db->table('riwayat_status rs')
            ->select([
                'rs.status_dari',
                'rs.status_ke',
                'u.nama AS oleh',
                'rs.catatan',
                'rs.waktu',
            ])
            ->join('users u', 'u.id = rs.user_id', 'left')
            ->where('rs.permintaan_id', $id)
            ->orderBy('rs.waktu', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'id'               => (int) $permintaan['id'],
            'nomor'            => $permintaan['nomor'],
            'judul'            => $permintaan['judul'],
            'jenis'            => $permintaan['jenis'],
            'deskripsi'        => $permintaan['deskripsi'],
            'target_tanggal'   => $permintaan['target_tanggal'],
            'status'           => $permintaan['status'],
            'prioritas'        => $permintaan['prioritas'],
            'alasan_penolakan' => $permintaan['alasan_penolakan'],

            'perangkat_daerah' => [
                'id'   => (int) $permintaan['perangkat_daerah_id'],
                'nama' => $permintaan['nama_perangkat_daerah'],
            ],

            'pemohon' => [
                'id'   => (int) $permintaan['pemohon_id'],
                'nama' => $permintaan['nama_pemohon'],
            ],

            'developer' => $permintaan['developer_id']
                ? [
                    'id'   => (int) $permintaan['developer_id'],
                    'nama' => $permintaan['nama_developer'],
                ]
                : null,

            'created_at'     => $permintaan['created_at'],
            'updated_at'     => $permintaan['updated_at'],
            'riwayat_status' => $riwayat,
        ];
    }

    /**
     * Memeriksa apakah pengguna boleh melihat permintaan.
     */
    public function bolehLihat(
        array $permintaan,
        array $user
    ): bool {
        return match ($user['peran']) {
            'admin' => true,

            'developer' =>
                (int) ($permintaan['developer']['id'] ?? 0)
                === (int) $user['id'],

            'operator' =>
                (int) $permintaan['perangkat_daerah']['id']
                === (int) $user['perangkat_daerah_id'],

            default => false,
        };
    }

    /**
     * Membuat permintaan baru oleh operator.
     */
    public function buat(array $user, array $data): array
    {
        if ($user['peran'] !== 'operator') {
            throw new ForbiddenException(
                'Hanya operator yang dapat membuat permintaan'
            );
        }

        if (empty($user['perangkat_daerah_id'])) {
            throw new ForbiddenException(
                'Akun operator belum memiliki perangkat daerah'
            );
        }

        $this->db->transBegin();

        try {
            // Membuat nomor permintaan otomatis.
            $tahun = date('Y');

            $terakhir = $this->db->table('permintaan')
                ->like('nomor', "REQ-{$tahun}-", 'after')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            $urutan = 1;

            if ($terakhir) {
                $bagianNomor = explode('-', $terakhir['nomor']);
                $urutan = ((int) end($bagianNomor)) + 1;
            }

            $nomor = sprintf('REQ-%s-%04d', $tahun, $urutan);

            // Menyimpan permintaan baru.
            $id = $this->permintaan->insert([
                'nomor'               => $nomor,
                'judul'               => $data['judul'],
                'jenis'               => $data['jenis'],
                'deskripsi'           => $data['deskripsi'],
                'target_tanggal'      => $data['target_tanggal'] ?? null,
                'status'              => 'diajukan',
                'prioritas'           => null,
                'perangkat_daerah_id' => $user['perangkat_daerah_id'],
                'pemohon_id'          => $user['id'],
                'developer_id'        => null,
            ], true);

            if (! $id) {
                throw new \RuntimeException(
                    'Gagal menyimpan permintaan'
                );
            }

            // Mencatat riwayat status awal.
            $this->catatRiwayat(
                (int) $id,
                null,
                'diajukan',
                (int) $user['id'],
                'Permintaan dibuat'
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi pembuatan permintaan gagal'
                );
            }

            $this->db->transCommit();

            return [
                'id' => (int) $id,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    /**
     * Mengubah status permintaan sesuai hak akses pengguna.
     */
    public function ubahStatus(
        array $permintaan,
        string $ke,
        array $user,
        array $input
    ): void {
        $id    = (int) $permintaan['id'];
        $dari  = $permintaan['status'];
        $peran = $user['peran'];

        $update = [
            'status' => $ke,
        ];

        $catatan = trim($input['catatan'] ?? '');

        // Hak akses admin.
        if ($peran === 'admin') {
            $transisiAdmin = [
                'diajukan'     => ['diverifikasi', 'ditolak'],
                'diverifikasi' => ['disetujui', 'ditolak'],
                'disetujui'    => ['disetujui'],
                'dikerjakan'   => ['selesai'],
            ];

            $diizinkan = $transisiAdmin[$dari] ?? [];

            if (! in_array($ke, $diizinkan, true)) {
                throw new InvalidTransitionException(
                    'Admin tidak dapat mengubah status dari '
                    . $dari . ' menjadi ' . $ke
                );
            }

            // Mengatur prioritas permintaan.
            if (array_key_exists('prioritas', $input)) {
                $prioritas = $input['prioritas'];

                if (
                    $prioritas !== null
                    && ! in_array(
                        $prioritas,
                        ['rendah', 'sedang', 'tinggi'],
                        true
                    )
                ) {
                    throw new ValidationException([
                        'prioritas' => ['Prioritas tidak valid'],
                    ]);
                }

                $update['prioritas'] = $prioritas;
            }

            // Menugaskan developer.
            if (array_key_exists('developer_id', $input)) {
                $developerId = (int) $input['developer_id'];

                $developer = $this->users
                    ->where('id', $developerId)
                    ->where('peran', 'developer')
                    ->first();

                if (! $developer) {
                    throw new ValidationException([
                        'developer_id' => [
                            'Developer tidak ditemukan atau bukan developer',
                        ],
                    ]);
                }

                $update['developer_id'] = $developerId;
            }

            // Alasan wajib diisi jika permintaan ditolak.
            if ($ke === 'ditolak') {
                $alasan = trim(
                    $input['alasan_penolakan'] ?? ''
                );

                if ($alasan === '') {
                    throw new ValidationException([
                        'alasan_penolakan' => [
                            'Alasan penolakan wajib diisi',
                        ],
                    ]);
                }

                $update['alasan_penolakan'] = $alasan;
            }
        }

        // Hak akses developer.
        elseif ($peran === 'developer') {
            $developerId = (int) (
                $permintaan['developer']['id'] ?? 0
            );

            if ($developerId !== (int) $user['id']) {
                throw new ForbiddenException(
                    'Permintaan ini tidak ditugaskan kepada Anda'
                );
            }

            $transisiDeveloper = [
                'disetujui'  => ['dikerjakan'],
                'dikerjakan' => ['dikerjakan', 'selesai'],
            ];

            $diizinkan = $transisiDeveloper[$dari] ?? [];

            if (! in_array($ke, $diizinkan, true)) {
                throw new InvalidTransitionException(
                    'Developer tidak dapat mengubah status dari '
                    . $dari . ' menjadi ' . $ke
                );
            }

            if ($ke === 'dikerjakan' && $catatan === '') {
                throw new ValidationException([
                    'catatan' => [
                        'Catatan perkembangan wajib diisi',
                    ],
                ]);
            }
        } else {
            throw new ForbiddenException(
                'Anda tidak memiliki izin mengubah status'
            );
        }

        // Menyimpan perubahan status dan riwayat dalam satu transaksi.
        $this->db->transBegin();

        try {
            $berhasil = $this->permintaan->update($id, $update);

            if (! $berhasil) {
                throw new \RuntimeException(
                    'Gagal memperbarui permintaan'
                );
            }

            $this->catatRiwayat(
                $id,
                $dari,
                $ke,
                (int) $user['id'],
                $catatan !== '' ? $catatan : null
            );

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi perubahan status gagal'
                );
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }
    

    /**
     * Menyimpan catatan perubahan status.
     */
    private function catatRiwayat(
        int $permintaanId,
        ?string $dari,
        string $ke,
        int $userId,
        ?string $catatan
    ): void {
        $id = $this->riwayat->insert([
            'permintaan_id' => $permintaanId,
            'status_dari'   => $dari,
            'status_ke'     => $ke,
            'user_id'       => $userId,
            'catatan'       => $catatan,
            'waktu'         => date('Y-m-d H:i:s'),
        ]);

        if (! $id) {
            throw new \RuntimeException(
                'Gagal menyimpan riwayat status'
            );
        }
    }
}