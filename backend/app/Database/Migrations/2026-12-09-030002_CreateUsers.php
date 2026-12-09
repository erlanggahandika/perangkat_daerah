<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'nama'                 => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'             => ['type' => 'VARCHAR', 'constraint' => 50],
            'email'                => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'             => ['type' => 'VARCHAR', 'constraint' => 255], // hash bcrypt
            'peran'                => ['type' => 'ENUM', 'constraint' => ['admin', 'developer', 'operator']],
            'perangkat_daerah_id'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('peran');
        $this->forge->addKey('perangkat_daerah_id');
        $this->forge->addForeignKey('perangkat_daerah_id', 'perangkat_daerah', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('users', true);
    }
}
