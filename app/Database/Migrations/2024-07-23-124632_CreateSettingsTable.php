<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        // $this->forge->addField([
        //     'id' => [
        //         'type' => 'INT',
        //         'unsigned' => true,
        //         'auto_increment' => true
        //     ],
        //     'blog_title' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255'
        //     ],
        //     'blog_email' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255'
        //     ],
        //     'blog_phone' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //         'null' => true
        //     ],
        //     'blog_meta_keywords' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //         'null' => true
        //     ],
        //     'blog_meta_description' => [
        //         'type' => 'TEXT',
        //         'null' => true
        //     ],
        //     'blog_logo' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //         'null' => true
        //     ],
        //     'blog_favicon' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => '255',
        //         'null' => true
        //     ],
        //     'created_at timestamp default current_timestamp',
        //     'updated_at timestamp default current_timestamp on update current_timestamp'
        // ]);
        // $this->forge->addKey('id', true);
        // $this->forge->createTable('settings');

        $sql = "
            CREATE TABLE `settings` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `blog_title` VARCHAR(255) NOT NULL,
                `blog_email` VARCHAR(255) NOT NULL,
                `blog_phone` VARCHAR(255) NULL,
                `blog_meta_keywords` VARCHAR(255) NULL,
                `blog_meta_description` TEXT NULL,
                `blog_logo` VARCHAR(255) NULL,
                `blog_favicon` VARCHAR(255) NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            );
        ";

        $this->db->query($sql);
    }


    public function down()
    {
        // $this->forge->dropTable('settings');

    }
}
