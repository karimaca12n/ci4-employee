<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nip', 'name', 'email', 'department_id', 'position_id', 'salary', 'photo'];
    protected $useTimestamps = true;
    
    public function getWithRelations($id = null)
    {
        if ($id) {
            return $this->select('employees.*, departments.name as department_name, positions.name as position_name')
                        ->join('departments', 'departments.id = employees.department_id')
                        ->join('positions', 'positions.id = employees.position_id')
                        ->where('employees.id', $id)
                        ->first();
        }
        
        return $this->select('employees.*, departments.name as department_name, positions.name as position_name')
                    ->join('departments', 'departments.id = employees.department_id')
                    ->join('positions', 'positions.id = employees.position_id')
                    ->findAll();
    }
}