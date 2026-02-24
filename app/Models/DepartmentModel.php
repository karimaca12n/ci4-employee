<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'name', 'description'];
    protected $useTimestamps = true;
    
    protected $validationRules = [
        'code' => 'required|min_length[2]|max_length[20]|is_unique[departments.code,id,{id}]',
        'name' => 'required|min_length[3]|max_length[100]',
    ];
    
    protected $validationMessages = [
        'code' => [
            'required' => 'Kode department harus diisi.',
            'is_unique' => 'Kode department sudah digunakan.',
        ],
        'name' => [
            'required' => 'Nama department harus diisi.',
        ],
    ];
}