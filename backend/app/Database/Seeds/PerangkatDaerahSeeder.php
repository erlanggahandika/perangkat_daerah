<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'  => 'Dinas Komunikasi dan Informatika',
                'kode'  => 'DISKOMINFO',
                'jenis' => 'dinas',
            ],
            [
                'nama'  => 'Dinas Contoh A',
                'kode'  => 'DINAS-A',
                'jenis' => 'dinas',
            ],
            [
                'nama'  => 'Dinas Contoh C',
                'kode'  => 'DINAS-C',
                'jenis' => 'dinas',
            ],
            [
                'nama'  => 'Badan Contoh D',
                'kode'  => 'BADAN-D',
                'jenis' => 'badan',
            ],
            [
                'nama'  => 'Kecamatan Contoh B',
                'kode'  => 'KEC-B',
                'jenis' => 'kecamatan',
            ],
            [
                'nama'  => 'Kecamatan Contoh E',
                'kode'  => 'KEC-E',
                'jenis' => 'kecamatan',
            ],
        ];

        foreach ($data as $row) {
            $existing = $this->db
                ->table('perangkat_daerah')
                ->where('kode', $row['kode'])
                ->get()
                ->getRowArray();

            if ($existing) {
                $this->db
                    ->table('perangkat_daerah')
                    ->where('kode', $row['kode'])
                    ->update($row);
            } else {
                $this->db
                    ->table('perangkat_daerah')
                    ->insert($row);
            }
        }
    }
}