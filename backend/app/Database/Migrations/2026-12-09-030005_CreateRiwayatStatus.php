<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRiwayatStatus extends Migration
{
    public function up(): void
    {
        $status = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'];

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'permintaan_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'status_dari'   => ['type' => 'ENUM', 'constraint' => $status, 'null' => true], // NULL = pembuatan awal
            'status_ke'     => ['type' => 'ENUM', 'constraint' => $status],
            'user_id'       => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'catatan'       => ['type' => 'TEXT', 'null' => true],
            'waktu'         => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['permintaan_id', 'waktu']);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('permintaan_id', 'permintaan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('riwayat_status', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('riwayat_status', true);
    }
}
