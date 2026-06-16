<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewColumnToTableName extends Migration
{
    public function up()
    {
        // Definisikan kolom baru yang ingin ditambahkan
        $fields = [
            'bio' => [
                'type' => 'VARCHAR',
                'constraint' => '30000',
                'null' => true,
            ]
            // 'created_at' => [
            //     'type' => 'TIMESTAMP',
            //     'default' => 'CURRENT_TIMESTAMP',
            // ]
            // 'updated_at' => [
            //     'type' => 'TIMESTAMP',
            //     'default' => 'CURRENT_TIMESTAMP',
            //     'on_update' => 'CURRENT_TIMESTAMP',
            // ],
        ];

        // Tambahkan kolom baru ke tabel yang ada
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        // Hapus kolom yang ditambahkan saat rollback
        $this->forge->dropColumn('users', 'bio');
        // 'bio', 'created_at', 'updated_at'
    }
}
