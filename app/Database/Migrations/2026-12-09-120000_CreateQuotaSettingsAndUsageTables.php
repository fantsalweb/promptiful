<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuotaSettingsAndUsageTables extends Migration
{
    public function up(): void
    {
        // 1. Configuración centralizada persistente
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'setting_value' => ['type' => 'VARCHAR', 'constraint' => 191],
            'updated_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->addKey('updated_by');
        $this->forge->createTable('app_settings', true);

        // 2. Consumo por usuario registrado y período
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'period_start'     => ['type' => 'DATE'],
            'period_end'       => ['type' => 'DATE'],
            'generations_used' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'period_start']);
        $this->forge->addKey('user_id');
        $this->forge->createTable('user_quota_usage', true);

        // 3. Reservas transaccionales e idempotencia por request_id
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'request_id'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'subject_type'  => ['type' => 'VARCHAR', 'constraint' => 16], // user | visitor
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'visitor_id'    => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'ip_hash'       => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'period_start'  => ['type' => 'DATE', 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 16], // reserved | consumed | released
            'response_json' => ['type' => 'MEDIUMTEXT', 'null' => true],
            'expires_at'    => ['type' => 'DATETIME'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('request_id');
        $this->forge->addKey(['subject_type', 'status', 'expires_at']);
        $this->forge->addKey(['user_id', 'period_start', 'status']);
        $this->forge->addKey(['visitor_id', 'status', 'expires_at']);
        $this->forge->addKey(['ip_hash', 'status', 'expires_at']);
        $this->forge->createTable('quota_reservations', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('quota_reservations', true);
        $this->forge->dropTable('user_quota_usage', true);
        $this->forge->dropTable('app_settings', true);
    }
}
