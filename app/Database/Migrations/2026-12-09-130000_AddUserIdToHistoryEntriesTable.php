<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToHistoryEntriesTable extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('user_id', 'history_entries')) {
            $this->forge->addColumn('history_entries', [
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'visitor_id',
                ],
            ]);
            $this->forge->addKey('user_id');
            $this->forge->processIndexes('history_entries');
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('user_id', 'history_entries')) {
            $this->forge->dropColumn('history_entries', 'user_id');
        }
    }
}
