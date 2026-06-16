<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class User2Seeder extends Seeder
{
    public function run()
    {
        $data = array(
            'name' => 'Ikhwan Shiddiqi',
            'email' => 'ikhwanshiddiqi@gmail.com',
            'username' => 'ikhwanshiddiqi',
            'password' => password_hash('12345', PASSWORD_BCRYPT),
        );
        $this->db->table('users')->insert($data);
    }
}
