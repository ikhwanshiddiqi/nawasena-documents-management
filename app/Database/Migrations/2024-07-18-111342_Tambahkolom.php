<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTimestampsToUsersTable extends Migration
{
    public function up()
    {
        // Add created_at and updated_at columns using raw SQL for on update functionality
        $this->db->query("
            ALTER TABLE `users`
            ADD `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            ADD `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
        ");
    }

    public function down()
    {
        // Drop created_at and updated_at columns
        $this->db->query("
            ALTER TABLE `users`
            DROP COLUMN `created_at`,
            DROP COLUMN `updated_at`;
        ");
    }
}
