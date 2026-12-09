<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Ambil ID perangkat daerah berdasarkan nama
        $diskominfo = $db->table('perangkat_daerah')
            ->where('nama', 'Diskominfo')
            ->get()
            ->getRowArray();

        $dinas = $db->table('perangkat_daerah')
            ->where('nama', 'Dinas Contoh A')
            ->get()
            ->getRowArray();

        $kecamatan = $db->table('perangkat_daerah')
            ->where('nama', 'Kecamatan Contoh B')
            ->get()
            ->getRowArray();

        if (!$diskominfo || !$dinas || !$kecamatan) {
            throw new \RuntimeException(
                'Data perangkat daerah belum lengkap. Jalankan PerangkatDaerahSeeder terlebih dahulu.'
            );
        }

        $users = [
            [
                'nama'                => 'Administrator Diskominfo',
                'username'            => 'admin',
                'email'               => 'admin@example.com',
                'password'            => password_hash('Admin#2026', PASSWORD_BCRYPT),
                'peran'               => 'admin',
                'perangkat_daerah_id' => $diskominfo['id'],
            ],
            [
                'nama'                => 'Developer 1',
                'username'            => 'dev1',
                'email'               => 'dev1@example.com',
                'password'            => password_hash('Dev#2026', PASSWORD_BCRYPT),
                'peran'               => 'developer',
                'perangkat_daerah_id' => $diskominfo['id'],
            ],
            [
                'nama'                => 'Developer 2',
                'username'            => 'dev2',
                'email'               => 'dev2@example.com',
                'password'            => password_hash('Dev#2026', PASSWORD_BCRYPT),
                'peran'               => 'developer',
                'perangkat_daerah_id' => $diskominfo['id'],
            ],
            [
                'nama'                => 'Operator Dinas Contoh A',
                'username'            => 'operator.dinas',
                'email'               => 'operator.dinas@example.com',
                'password'            => password_hash('Operator#2026', PASSWORD_BCRYPT),
                'peran'               => 'operator',
                'perangkat_daerah_id' => $dinas['id'],
            ],
            [
                'nama'                => 'Operator Kecamatan Contoh B',
                'username'            => 'operator.kecamatan',
                'email'               => 'operator.kecamatan@example.com',
                'password'            => password_hash('Operator#2026', PASSWORD_BCRYPT),
                'peran'               => 'operator',
                'perangkat_daerah_id' => $kecamatan['id'],
            ],
        ];

        foreach ($users as $user) {
            $existing = $db->table('users')
                ->where('username', $user['username'])
                ->countAllResults();

            if ($existing === 0) {
                $db->table('users')->insert($user);
            }
        }

        echo "UserSeeder berhasil dijalankan.\n";
    }
}