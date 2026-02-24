<?php

namespace App\Models;

use CodeIgniter\Model;

class PositionModel extends Model
{
    protected $table = 'positions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'name', 'description'];
    protected $useTimestamps = true;
    
    protected $validationRules = [
        'code' => 'required|min_length[2]|max_length[20]|is_unique[positions.code,id,{id}]',
        'name' => 'required|min_length[3]|max_length[100]',
    ];
    
    protected $validationMessages = [
        'code' => [
            'required' => 'Kode jabatan harus diisi.',
            'is_unique' => 'Kode jabatan sudah digunakan.',
        ],
        'name' => [
            'required' => 'Nama jabatan harus diisi.',
        ],
    ];
}