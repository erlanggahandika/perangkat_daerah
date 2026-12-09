<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTahapAndUserToLampiran extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('lampiran', [
            'tahap' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'pengajuan',
                'after'      => 'permintaan_id',
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'tahap',
            ],
        ]);

        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'SET NULL',
            'CASCADE',
            'fk_lampiran_user'
        );

        $this->forge->processIndexes('lampiran');
    }

    public function down(): void
    {
        $this->forge->dropForeignKey('lampiran', 'fk_lampiran_user');
        $this->forge->dropColumn('lampiran', ['tahap', 'user_id']);
    }
}