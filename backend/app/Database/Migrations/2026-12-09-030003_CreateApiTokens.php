<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApiTokens extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'mobile'],
            'token_hash'   => ['type' => 'CHAR', 'constraint' => 64], // SHA-256 dari token; token asli tidak disimpan
            'last_used_at' => ['type' => 'DATETIME', 'null' => true],
            'expires_at'   => ['type' => 'DATETIME'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token_hash');
        $this->forge->addKey('user_id');
        $this->forge->addKey('expires_at');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('api_tokens', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('api_tokens', true);
    }
}
