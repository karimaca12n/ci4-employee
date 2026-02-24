<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'role', 'employee_id'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    
    protected $validationRules = [
        'username' => 'required|min_length[3]|is_unique[users.username,id,{id}]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'role' => 'required|in_list[admin,pegawai]',
    ];
    
    public function getWithEmployee($id = null)
    {
        if ($id) {
            return $this->select('users.*, employees.name as employee_name, employees.nip')
                        ->join('employees', 'employees.id = users.employee_id', 'left')
                        ->where('users.id', $id)
                        ->first();
        }
        
        return $this->select('users.*, employees.name as employee_name, employees.nip')
                    ->join('employees', 'employees.id = users.employee_id', 'left')
                    ->findAll();
    }
}