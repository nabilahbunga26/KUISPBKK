<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfilesAndSupportChat extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'phone'],
        ]);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'assigned_role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'admin'],
            'subject' => ['type' => 'VARCHAR', 'constraint' => 120],
            'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Open'],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['customer_id', 'status', 'updated_at']);
        $this->forge->addKey(['assigned_role', 'status', 'updated_at']);
        $this->forge->addForeignKey('customer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('support_conversations', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'conversation_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sender_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'body' => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME'],
            'read_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['conversation_id', 'created_at']);
        $this->forge->addForeignKey('conversation_id', 'support_conversations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('sender_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('support_messages', true);
    }

    public function down()
    {
        $this->forge->dropTable('support_messages', true);
        $this->forge->dropTable('support_conversations', true);
        $this->forge->dropColumn('users', 'avatar');
    }
}
