<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDataperkaraTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => '255'
            ],
            'alamat' => [
                'type' => 'VARCHAR',
                'constraint' => '255'
            ],
            'jenis_kelamin' => [
                'type' => 'VARCHAR',
                'constraint' => '255'
            ],
            'jenis_perkara' => [
                'type' => 'VARCHAR',
                'constraint' => '255'
            ],
            'no_perkara' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
            'pasal' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
            'dokumen' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],

            'created_at timestamp default current_timestamp',
            'updated_at timestamp default current_timestamp on update current_timestamp'

        ]);

        $this->forge->addKey('id');
        $this->forge->createTable('data_perkara');
    }

    public function down()
    {
        $this->forge->dropTable('data_perkara');
    }
}
