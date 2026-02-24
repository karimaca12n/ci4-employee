<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code' => 'IT',
                'name' => 'Information Technology',
                'description' => 'Departemen IT dan Pengembangan Software',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'HR',
                'name' => 'Human Resources',
                'description' => 'Departemen Sumber Daya Manusia',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'FIN',
                'name' => 'Finance',
                'description' => 'Departemen Keuangan',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'code' => 'MKT',
                'name' => 'Marketing',
                'description' => 'Departemen Pemasaran',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
        ];
        
        $this->db->table('departments')->insertBatch($data);
    }
}