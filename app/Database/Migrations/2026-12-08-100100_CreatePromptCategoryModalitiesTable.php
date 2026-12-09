<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromptCategoryModalitiesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 60],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'description'   => ['type' => 'TEXT'],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['category_id', 'code']);
        $this->forge->addKey(['category_id', 'is_active', 'display_order']);
        $this->forge->addForeignKey('category_id', 'prompt_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('prompt_category_modalities', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('prompt_category_modalities', true);
    }
}
