<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMobileApiTables extends Migration
{
    public function up(): void
    {
        // 1. Bearer API tokens for native mobile app
        if (!$this->db->tableExists('api_tokens')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                ],
                'pegawai_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'token_hash' => [
                    'type'       => 'CHAR',
                    'constraint' => 64,
                ],
                'device_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 191,
                    'null'       => true,
                ],
                'device_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 191,
                    'null'       => true,
                ],
                'last_used_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'expires_at' => [
                    'type' => 'DATETIME',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('token_hash');
            $this->forge->addKey(['user_id', 'device_id']);
            $this->forge->createTable('api_tokens', true);
        }

        // 2. FCM device tokens for push notifications
        if (!$this->db->tableExists('fcm_tokens')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                ],
                'pegawai_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'device_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 191,
                    'null'       => true,
                ],
                'fcm_token' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 512,
                ],
                'platform' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'default'    => 'android',
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['pegawai_id', 'is_active']);
            $this->forge->addKey('fcm_token');
            $this->forge->createTable('fcm_tokens', true);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('fcm_tokens', true);
        $this->forge->dropTable('api_tokens', true);
    }
}
