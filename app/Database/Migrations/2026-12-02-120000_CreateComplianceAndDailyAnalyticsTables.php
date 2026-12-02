<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateComplianceAndDailyAnalyticsTables extends Migration
{
    public function up(): void
    {
        // 1. Registro auditable de consentimientos (sin IP, sin email, sin user_id, sin pf_vid ni pf_aid)
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'receipt_id'         => ['type' => 'VARCHAR', 'constraint' => 36],
            'consent_version'    => ['type' => 'VARCHAR', 'constraint' => 16, 'default' => '1.0'],
            'action'             => ['type' => 'VARCHAR', 'constraint' => 24], // accept_all | reject_optional | custom | withdraw
            'analytics_accepted' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'         => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('receipt_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('consent_logs', true);

        // 2. Nivel 1: Contadores diarios puramente agregados (sin cookies, sin IDs, sin IP)
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'stat_date'           => ['type' => 'DATE'],
            'pageviews_home'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'pageviews_app'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'device_desktop'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'device_mobile'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'device_tablet'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'questions_total'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'prompts_total'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'registrations_total' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_texto'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_imagen'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_video'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_audio'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_datos'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_codigo'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'cat_proyecto'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('stat_date');
        $this->forge->createTable('analytics_daily_stats', true);

        // 3. Nivel 1: Procedencia y campañas UTM agregadas por día (sin datos personales)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'stat_date'    => ['type' => 'DATE'],
            'channel'      => ['type' => 'VARCHAR', 'constraint' => 32, 'default' => 'directo'],
            'utm_source'   => ['type' => 'VARCHAR', 'constraint' => 48, 'default' => ''],
            'utm_medium'   => ['type' => 'VARCHAR', 'constraint' => 48, 'default' => ''],
            'utm_campaign' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => ''],
            'hits_count'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['stat_date', 'channel']);
        $this->forge->createTable('analytics_daily_sources', true);

        // 4. Nivel 2: Añadir columnas UTM en visitor_profiles (no destructivo)
        if (! $this->db->fieldExists('utm_source', 'visitor_profiles')) {
            $this->forge->addColumn('visitor_profiles', [
                'utm_source'   => ['type' => 'VARCHAR', 'constraint' => 48, 'default' => '', 'after' => 'referrer_host'],
                'utm_campaign' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => '', 'after' => 'utm_source'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('utm_source', 'visitor_profiles')) {
            $this->forge->dropColumn('visitor_profiles', ['utm_source', 'utm_campaign']);
        }
        $this->forge->dropTable('analytics_daily_sources', true);
        $this->forge->dropTable('analytics_daily_stats', true);
        $this->forge->dropTable('consent_logs', true);
    }
}
