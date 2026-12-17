<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLandingSectionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'section_key'   => ['type' => 'VARCHAR', 'constraint' => 40],
            'label'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'nav_label'     => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'content_json'  => ['type' => 'TEXT'],
            'updated_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('section_key');
        $this->forge->addKey('display_order');
        $this->forge->createTable('landing_sections', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('landing_sections', true);
    }
}
