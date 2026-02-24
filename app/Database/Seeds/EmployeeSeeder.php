<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nip' => 'EMP-001',
                'name' => 'John Doe',
                'email' => 'john.doe@company.com',
                'department_id' => 1,
                'position_id' => 4,
                'salary' => 5000000,
                'photo' => 'default.jpg',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'nip' => 'EMP-002',
                'name' => 'Jane Smith',
                'email' => 'jane.smith@company.com',
                'department_id' => 2,
                'position_id' => 2,
                'salary' => 7500000,
                'photo' => 'default.jpg',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'nip' => 'EMP-003',
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@company.com',
                'department_id' => 3,
                'position_id' => 5,
                'salary' => 6000000,
                'photo' => 'default.jpg',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'nip' => 'EMP-004',
                'name' => 'Alice Brown',
                'email' => 'alice.brown@company.com',
                'department_id' => 4,
                'position_id' => 3,
                'salary' => 5500000,
                'photo' => 'default.jpg',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
        ];
        
        $this->db->table('employees')->insertBatch($data);
    }
}