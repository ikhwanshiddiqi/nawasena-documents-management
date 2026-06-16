<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasswordResetTokensTable extends Migration
{
    public function up()
    {
        // $this->forge->addField([
        //     'email' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //     ],
        //     'token' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //     ],
        //     'created_at timestamp default curent_timestamp'
        // ]);
        // $this->forge->createTable('password_reset_tokens');

        $this->db->query("
            CREATE TABLE password_reset_tokens (
                email VARCHAR(255),
                token VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function down()
    {
        // $this->forge->dropTable('password_reset_tokens');
        $this->db->query("DROP TABLE IF EXISTS password_reset_tokens");
    }
}
