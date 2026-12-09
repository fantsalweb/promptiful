<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAiToolsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT'],
            'website_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'tool_type'   => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'llm'],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['tool_type', 'is_active']);
        $this->forge->createTable('ai_tools', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('ai_tools', true);
    }
}
