<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromptCategoriesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'                => ['type' => 'VARCHAR', 'constraint' => 60],
            'name'                => ['type' => 'VARCHAR', 'constraint' => 120],
            'description'         => ['type' => 'TEXT'],
            'methodology_origin'  => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'promptiful'],
            'methodology_version' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '1.0'],
            'display_order'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['is_active', 'display_order']);
        $this->forge->createTable('prompt_categories', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('prompt_categories', true);
    }
}
