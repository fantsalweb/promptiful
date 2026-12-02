<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVisitorAnalyticsTables extends Migration
{
    public function up(): void
    {
        // Perfil anónimo de visitante público (sin IP en claro)
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'visitor_id'            => ['type' => 'VARCHAR', 'constraint' => 32],
            'first_seen_at'         => ['type' => 'DATETIME'],
            'last_seen_at'          => ['type' => 'DATETIME'],
            'visits_count'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'pageviews_count'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'questions_count'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'prompts_count'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'last_return_seconds'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'device_type'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'desktop'],
            'referrer_host'         => ['type' => 'VARCHAR', 'constraint' => 191, 'default' => 'directo'],
            'converted_user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'converted_at'          => ['type' => 'DATETIME', 'null' => true],
            'converted_visit_num'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'converted_after_trial' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('visitor_id');
        $this->forge->addKey('last_seen_at');
        $this->forge->addKey('converted_at');
        $this->forge->createTable('visitor_profiles', true);

        // Eventos y visitas de analítica (solo cuando el usuario acepta cookies de analítica)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'visitor_id'     => ['type' => 'VARCHAR', 'constraint' => 32],
            'event_type'     => ['type' => 'VARCHAR', 'constraint' => 20], // pageview | questions | final | register
            'path'           => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => '/'],
            'category'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'return_seconds' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('visitor_id');
        $this->forge->addKey('event_type');
        $this->forge->addKey('created_at');
        $this->forge->createTable('visitor_visits', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('visitor_visits', true);
        $this->forge->dropTable('visitor_profiles', true);
    }
}
