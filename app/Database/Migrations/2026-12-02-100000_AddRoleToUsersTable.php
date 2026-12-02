<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleToUsersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('users', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'user',
                'after'      => 'password_hash',
            ],
        ]);

        // Si ya existían usuarios registrados, el primero (id más bajo) pasa a superadmin
        $first = $this->db->table('users')->select('id')->orderBy('id', 'ASC')->get(1)->getRowArray();
        if (is_array($first) && isset($first['id'])) {
            $this->db->table('users')->where('id', $first['id'])->update(['role' => 'superadmin']);
        }
    }

    public function down(): void
    {
        $this->forge->dropColumn('users', 'role');
    }
}
