<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLampiran extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'permintaan_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'nama_file'     => ['type' => 'VARCHAR', 'constraint' => 255], // nama asli dari pengguna
            'path'          => ['type' => 'VARCHAR', 'constraint' => 255], // nama acak di writable/uploads (di luar folder publik)
            'ukuran'        => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true], // byte
            'tipe'          => ['type' => 'VARCHAR', 'constraint' => 100], // MIME
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('permintaan_id');
        $this->forge->addForeignKey('permintaan_id', 'permintaan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lampiran', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('lampiran', true);
    }
}
