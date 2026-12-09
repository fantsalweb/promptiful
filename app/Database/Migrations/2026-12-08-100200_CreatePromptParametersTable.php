<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePromptParametersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modality_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'code'               => ['type' => 'VARCHAR', 'constraint' => 100],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'        => ['type' => 'TEXT'],
            'priority'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'optional'],
            'capture_mode'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'user'],
            'input_type'         => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'text'],
            'prompt_section_key' => ['type' => 'VARCHAR', 'constraint' => 120],
            'legacy_key'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'display_order'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'ui_config'          => ['type' => 'TEXT', 'null' => true],
            'condition_config'   => ['type' => 'TEXT', 'null' => true],
            'is_active'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['category_id', 'modality_id', 'is_active', 'display_order']);
        $this->forge->addKey(['category_id', 'code']);
        $this->forge->addKey('priority');
        $this->forge->addKey('capture_mode');
        $this->forge->addKey('legacy_key');
        $this->forge->addForeignKey('category_id', 'prompt_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('modality_id', 'prompt_category_modalities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('prompt_parameters', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('prompt_parameters', true);
    }
}
