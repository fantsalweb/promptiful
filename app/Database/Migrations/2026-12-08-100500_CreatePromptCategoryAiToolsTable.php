<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromptCategoryAiToolsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modality_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'ai_tool_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'recommendation_note' => ['type' => 'TEXT'],
            'display_order'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['category_id', 'modality_id', 'is_active', 'display_order']);
        $this->forge->addKey(['category_id', 'modality_id', 'ai_tool_id']);
        $this->forge->addForeignKey('category_id', 'prompt_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('modality_id', 'prompt_category_modalities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ai_tool_id', 'ai_tools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('prompt_category_ai_tools', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('prompt_category_ai_tools', true);
    }
}
