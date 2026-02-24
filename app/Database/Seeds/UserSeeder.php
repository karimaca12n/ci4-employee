<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'email' => 'admin@company.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'username' => 'pegawai1',
                'email' => 'pegawai1@company.com',
                'password' => password_hash('pegawai123', PASSWORD_DEFAULT),
                'role' => 'pegawai',
                'employee_id' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'username' => 'pegawai2',
                'email' => 'pegawai2@company.com',
                'password' => password_hash('pegawai123', PASSWORD_DEFAULT),
                'role' => 'pegawai',
                'employee_id' => 2,
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
        ];
        
        $this->db->table('users')->insertBatch($data);
    }
}