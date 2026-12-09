<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil seluruh akun berdasarkan username
        $users = [];

        foreach ($this->db->table('users')->get()->getResultArray() as $user) {
            $users[$user['username']] = $user;
        }

        // Pastikan akun yang diperlukan tersedia
        $requiredUsers = [
            'admin',
            'dev1',
            'dev2',
            'operator.dinas',
            'operator.kecamatan',
        ];

        foreach ($requiredUsers as $username) {
            if (!isset($users[$username])) {
                throw new \RuntimeException(
                    "Akun {$username} belum tersedia. Jalankan UserSeeder terlebih dahulu."
                );
            }
        }

        $admin = $users['admin'];

        // [judul, jenis, operator, status, prioritas, developer]
        $data = [
            ['Aplikasi antrean layanan kecamatan', 'aplikasi_baru', 'operator.kecamatan', 'diajukan', null, null],
            ['Perbaikan bug laporan keuangan bulanan', 'perbaikan_bug', 'operator.dinas', 'diajukan', null, null],
            ['Fitur unggah dokumen pada portal pegawai', 'pengembangan_fitur', 'operator.dinas', 'diajukan', null, null],

            ['Sistem informasi arsip surat masuk', 'aplikasi_baru', 'operator.dinas', 'diverifikasi', null, null],
            ['Penambahan grafik pada dashboard kinerja', 'pengembangan_fitur', 'operator.kecamatan', 'diverifikasi', null, null],

            ['Aplikasi pengaduan masyarakat desa', 'aplikasi_baru', 'operator.kecamatan', 'ditolak', null, null],
            ['Migrasi hosting situs web dinas', 'pengembangan_fitur', 'operator.dinas', 'ditolak', null, null],

            ['Aplikasi inventaris aset kecamatan', 'aplikasi_baru', 'operator.kecamatan', 'disetujui', 'tinggi', 'dev1'],
            ['Perbaikan login yang sering gagal', 'perbaikan_bug', 'operator.dinas', 'disetujui', 'tinggi', 'dev2'],
            ['Modul cetak surat otomatis', 'pengembangan_fitur', 'operator.dinas', 'disetujui', 'sedang', 'dev1'],

            ['Aplikasi presensi pegawai berbasis QR', 'aplikasi_baru', 'operator.dinas', 'dikerjakan', 'tinggi', 'dev1'],
            ['Perbaikan format ekspor laporan ke Excel', 'perbaikan_bug', 'operator.kecamatan', 'dikerjakan', 'sedang', 'dev2'],
            ['Notifikasi email untuk tindak lanjut', 'pengembangan_fitur', 'operator.dinas', 'dikerjakan', 'rendah', 'dev2'],
            ['Sistem informasi pelayanan kecamatan', 'aplikasi_baru', 'operator.kecamatan', 'dikerjakan', 'tinggi', 'dev1'],

            ['Sistem informasi data penduduk', 'aplikasi_baru', 'operator.kecamatan', 'selesai', 'tinggi', 'dev1'],
            ['Perbaikan tampilan di perangkat seluler', 'perbaikan_bug', 'operator.dinas', 'selesai', 'sedang', 'dev2'],
            ['Penambahan filter pencarian pada daftar', 'pengembangan_fitur', 'operator.dinas', 'selesai', 'rendah', 'dev1'],
            ['Aplikasi agenda kegiatan pimpinan', 'aplikasi_baru', 'operator.kecamatan', 'selesai', 'sedang', 'dev2'],
        ];

        // Urutan alur perubahan status
        $urutanStatus = [
            'diajukan',
            'diverifikasi',
            'disetujui',
            'dikerjakan',
            'selesai',
        ];

        $mulai = new \DateTimeImmutable(
            '2026-11-02 08:00:00',
            new \DateTimeZone('Asia/Jakarta')
        );

        $formatTanggal = static function (\DateTimeImmutable $tanggal): string {
            return $tanggal->format('Y-m-d H:i:s');
        };

        foreach ($data as $index => $item) {
            [
                $judul,
                $jenis,
                $operatorUsername,
                $status,
                $prioritas,
                $developerUsername
            ] = $item;

            // Nomor permintaan dibuat konsisten agar tidak duplikat
            $nomor = sprintf('REQ-2026-%04d', $index + 1);

            // Lewati permintaan yang sudah pernah dibuat
            $existing = $this->db->table('permintaan')
                ->where('nomor', $nomor)
                ->get()
                ->getRowArray();

            if ($existing) {
                continue;
            }

            $operator = $users[$operatorUsername];

            $developer = $developerUsername
                ? $users[$developerUsername]
                : null;

            $dibuat = $mulai->modify('+' . ($index * 36) . ' hours');

            $target = $dibuat
                ->modify('+' . (60 + $index * 7) . ' days')
                ->format('Y-m-d');

            // Simpan permintaan
            $this->db->table('permintaan')->insert([
                'nomor'               => $nomor,
                'judul'               => $judul,
                'jenis'               => $jenis,
                'deskripsi'           => 'Data uji fiktif: ' . $judul .
                    '. Kebutuhan disampaikan oleh operator perangkat daerah untuk pengujian sistem.',
                'target_tanggal'      => $target,
                'prioritas'           => $prioritas,
                'status'              => $status,
                'alasan_penolakan'    => $status === 'ditolak'
                    ? 'Kebutuhan sudah dipenuhi oleh aplikasi yang tersedia (data uji).'
                    : null,
                'perangkat_daerah_id' => (int) $operator['perangkat_daerah_id'],
                'pemohon_id'          => (int) $operator['id'],
                'developer_id'        => $developer
                    ? (int) $developer['id']
                    : null,
                'created_at'          => $formatTanggal($dibuat),
                'updated_at'          => $formatTanggal($dibuat),
            ]);

            $permintaanId = (int) $this->db->insertID();

            // Riwayat status awal
            $riwayat = [
                [
                    null,
                    'diajukan',
                    $operator['id'],
                    'Permintaan diajukan oleh operator.',
                    $dibuat,
                ],
            ];

            $waktu = $dibuat;

            // Penanganan permintaan yang ditolak
            if ($status === 'ditolak') {
                $waktu = $waktu->modify('+5 hours');

                $riwayat[] = [
                    'diajukan',
                    'ditolak',
                    $admin['id'],
                    'Permintaan ditolak: kebutuhan sudah dipenuhi oleh aplikasi yang tersedia.',
                    $waktu,
                ];
            } else {
                // Cari posisi status akhir
                $posisiStatus = array_search(
                    $status,
                    $urutanStatus,
                    true
                );

                // Buat riwayat setiap perubahan status
                for ($i = 1; $i <= $posisiStatus; $i++) {
                    $statusDari = $urutanStatus[$i - 1];
                    $statusKe = $urutanStatus[$i];

                    $waktu = $waktu->modify('+' . (4 + $i * 3) . ' hours');

                    $pelaku = $admin['id'];
                    $catatan = 'Status permintaan berubah menjadi ' . $statusKe . '.';

                    if ($statusKe === 'diverifikasi') {
                        $catatan = 'Permintaan telah diverifikasi oleh admin.';
                    }

                    if ($statusKe === 'disetujui') {
                        $catatan = sprintf(
                            'Prioritas %s. Ditugaskan kepada %s.',
                            $prioritas,
                            $developer['nama']
                        );
                    }

                    if ($statusKe === 'dikerjakan') {
                        $pelaku = $developer['id'];
                        $catatan = 'Developer mulai mengerjakan permintaan.';
                    }

                    if ($statusKe === 'selesai') {
                        $pelaku = $developer['id'];
                        $catatan = 'Pekerjaan selesai dan diserahkan kepada pemohon.';
                    }

                    $riwayat[] = [
                        $statusDari,
                        $statusKe,
                        $pelaku,
                        $catatan,
                        $waktu,
                    ];
                }
            }

            // Simpan seluruh riwayat status
            $rows = [];

            foreach ($riwayat as $entry) {
                [
                    $statusDari,
                    $statusKe,
                    $userId,
                    $catatan,
                    $waktuRiwayat
                ] = $entry;

                $rows[] = [
                    'permintaan_id' => $permintaanId,
                    'status_dari'   => $statusDari,
                    'status_ke'     => $statusKe,
                    'user_id'       => (int) $userId,
                    'catatan'       => $catatan,
                    'waktu'         => $formatTanggal($waktuRiwayat),
                ];
            }

            $this->db->table('riwayat_status')->insertBatch($rows);

            // Perbarui waktu perubahan terakhir
            $this->db->table('permintaan')
                ->where('id', $permintaanId)
                ->update([
                    'updated_at' => $formatTanggal($waktu),
                ]);
        }

        echo "PermintaanSeeder berhasil dijalankan.\n";
    }
}