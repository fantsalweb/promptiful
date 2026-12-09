<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromptCategoryRulesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modality_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'   => ['type' => 'TEXT'],
            'rule_type'     => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'generation'],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['category_id', 'modality_id', 'rule_type', 'is_active', 'display_order']);
        $this->forge->addKey(['category_id', 'code']);
        $this->forge->addForeignKey('category_id', 'prompt_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('modality_id', 'prompt_category_modalities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('prompt_category_rules', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('prompt_category_rules', true);
    }
}
