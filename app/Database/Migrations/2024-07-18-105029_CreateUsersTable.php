<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ]
            // 'picture' => [
            //     'type' => 'VARCHAR',
            //     'constraint' => '255',
            //     'null' => true,
            // ],
            // 'bio' => [
            //     'type' => 'VARCHAR',
            //     'null' => true,
            // ]
            // // 'created_at' => [
            // //     'type' => 'TIMESTAMP',
            // //     'default' => 'CURRENT_TIMESTAMP',
            // // ],
            // // 'updated_at' => [
            // //     'type' => 'TIMESTAMP',
            // //     'default' => 'CURRENT_TIMESTAMP',
            // //     'on_update' => 'CURRENT_TIMESTAMP',
            // // ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
