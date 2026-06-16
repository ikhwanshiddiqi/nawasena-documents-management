<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PasalToText extends Migration
{
    public function up()
    {
        // Modifikasi kolom 'pasal' menjadi TEXT
        $this->forge->modifyColumn('data_perkara', [
            'pasal' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        // Kembalikan tipe data kolom 'pasal' ke tipe sebelumnya
        $this->forge->modifyColumn('data_perkara', [
            'pasal' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true
            ],
        ]);
    }
}
