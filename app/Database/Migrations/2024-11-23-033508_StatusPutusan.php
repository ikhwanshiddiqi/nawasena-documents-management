<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class StatusPutusan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('data_perkara', [
            'status' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0
            ],
            'desc' => [
                'type' => 'TEXT',
                'null' => true
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('data_perkara', ['status', 'desc']);
    }
}
