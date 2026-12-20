<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTourCompletedAtToUsersTable extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('tour_completed_at', 'users')) {
            $this->forge->addColumn('users', [
                'tour_completed_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('tour_completed_at', 'users')) {
            $this->forge->dropColumn('users', 'tour_completed_at');
        }
    }
}
