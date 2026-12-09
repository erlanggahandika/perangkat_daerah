<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePermintaan extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'nomor'               => ['type' => 'VARCHAR', 'constraint' => 20],
            'judul'               => ['type' => 'VARCHAR', 'constraint' => 200],
            'jenis'               => ['type' => 'ENUM', 'constraint' => ['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug']],
            'deskripsi'           => ['type' => 'TEXT'],
            'target_tanggal'      => ['type' => 'DATE', 'null' => true],
            'prioritas'           => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'null' => true],
            'status'              => ['type' => 'ENUM', 'constraint' => ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'], 'default' => 'diajukan'],
            'alasan_penolakan'    => ['type' => 'TEXT', 'null' => true], // atribut tambahan: dipakai saat status Ditolak
            'perangkat_daerah_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'pemohon_id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'developer_id'        => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nomor');
        $this->forge->addKey('status');
        $this->forge->addKey('prioritas');
        $this->forge->addKey('jenis');
        $this->forge->addKey('judul');
        $this->forge->addKey('perangkat_daerah_id');
        $this->forge->addKey('pemohon_id');
        $this->forge->addKey('developer_id');
        $this->forge->addKey(['perangkat_daerah_id', 'status']);
        $this->forge->addForeignKey('perangkat_daerah_id', 'perangkat_daerah', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('pemohon_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('developer_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('permintaan', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('permintaan', true);
    }
}
