<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Ambil perangkat daerah berdasarkan kode unik
        $perangkatDaerah = [];

        $kodePerangkatDaerah = [
            'DISKOMINFO',
            'DINAS-A',
            'KEC-B',
        ];

        foreach ($kodePerangkatDaerah as $kode) {
            $data = $db->table('perangkat_daerah')
                ->where('kode', $kode)
                ->get()
                ->getRowArray();

            if (!$data) {
                throw new \RuntimeException(
                    "Perangkat daerah dengan kode {$kode} tidak ditemukan."
                );
            }

            $perangkatDaerah[$kode] = $data;
        }

        // Data akun dummy
        $users = [
            [
                'nama'                => 'Administrator Diskominfo',
                'username'            => 'admin',
                'email'               => 'admin@example.com',
                'password'            => password_hash('Admin#2026', PASSWORD_BCRYPT),
                'peran'               => 'admin',
                'perangkat_daerah_id' => $perangkatDaerah['DISKOMINFO']['id'],
            ],
            [
                'nama'                => 'Developer 1',
                'username'            => 'dev1',
                'email'               => 'dev1@example.com',
                'password'            => password_hash('Dev#2026', PASSWORD_BCRYPT),
                'peran'               => 'developer',
                'perangkat_daerah_id' => $perangkatDaerah['DISKOMINFO']['id'],
            ],
            [
                'nama'                => 'Developer 2',
                'username'            => 'dev2',
                'email'               => 'dev2@example.com',
                'password'            => password_hash('Dev#2026', PASSWORD_BCRYPT),
                'peran'               => 'developer',
                'perangkat_daerah_id' => $perangkatDaerah['DISKOMINFO']['id'],
            ],
            [
                'nama'                => 'Operator Dinas Contoh A',
                'username'            => 'operator.dinas',
                'email'               => 'operator.dinas@example.com',
                'password'            => password_hash('Operator#2026', PASSWORD_BCRYPT),
                'peran'               => 'operator',
                'perangkat_daerah_id' => $perangkatDaerah['DINAS-A']['id'],
            ],
            [
                'nama'                => 'Operator Kecamatan Contoh B',
                'username'            => 'operator.kecamatan',
                'email'               => 'operator.kecamatan@example.com',
                'password'            => password_hash('Operator#2026', PASSWORD_BCRYPT),
                'peran'               => 'operator',
                'perangkat_daerah_id' => $perangkatDaerah['KEC-B']['id'],
            ],
        ];

        // Simpan akun tanpa membuat duplikasi
        foreach ($users as $user) {
            $existing = $db->table('users')
                ->where('username', $user['username'])
                ->get()
                ->getRowArray();

            if ($existing) {
                // Perbarui data akun yang sudah ada
                $db->table('users')
                    ->where('username', $user['username'])
                    ->update([
                        'nama'                => $user['nama'],
                        'email'               => $user['email'],
                        'peran'               => $user['peran'],
                        'perangkat_daerah_id' => $user['perangkat_daerah_id'],
                    ]);
            } else {
                $db->table('users')->insert($user);
            }
        }

        echo "UserSeeder berhasil dijalankan.\n";
    }
}