<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PositionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code' => 'DIR',
                'name' => 'Director',
                'description' => 'Direktur',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'MGR',
                'name' => 'Manager',
                'description' => 'Manajer',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'SPV',
                'name' => 'Supervisor',
                'description' => 'Supervisor',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'DEV',
                'name' => 'Developer',
                'description' => 'Pengembang Software',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'ACC',
                'name' => 'Accountant',
                'description' => 'Akuntan',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
        ];
        
        $this->db->table('positions')->insertBatch($data);
    }
}