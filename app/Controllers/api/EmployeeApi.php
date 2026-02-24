<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\EmployeeModel;

class EmployeeApi extends ResourceController
{
    use \CodeIgniter\API\ResponseTrait;
    
    protected $employeeModel;
    protected $format = 'json';
    
    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }
    
    public function index()
    {
        $employees = $this->employeeModel->getWithRelations();
        
        $data = [
            'status' => 200,
            'error' => false,
            'message' => 'Data pegawai berhasil diambil',
            'data' => $employees,
            'total' => count($employees)
        ];
        
        return $this->respond($data, 200);
    }
    
    public function show($id = null)
    {
        $employee = $this->employeeModel->getWithRelations($id);
        
        if (!$employee) {
            return $this->failNotFound('Pegawai tidak ditemukan');
        }
        
        $data = [
            'status' => 200,
            'error' => false,
            'message' => 'Data pegawai berhasil diambil',
            'data' => $employee
        ];
        
        return $this->respond($data, 200);
    }
    
    public function create()
    {
        $rules = [
            'nip' => 'required|is_unique[employees.nip]',
            'name' => 'required',
            'email' => 'required|valid_email|is_unique[employees.email]',
            'department_id' => 'required|numeric',
            'position_id' => 'required|numeric',
            'salary' => 'required|numeric',
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        
        $data = [
            'nip' => $this->request->getVar('nip'),
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'department_id' => $this->request->getVar('department_id'),
            'position_id' => $this->request->getVar('position_id'),
            'salary' => $this->request->getVar('salary'),
            'photo' => 'default.jpg',
        ];
        
        $this->employeeModel->save($data);
        
        $response = [
            'status' => 201,
            'error' => false,
            'message' => 'Pegawai berhasil ditambahkan',
            'data' => $data
        ];
        
        return $this->respondCreated($response);
    }
    
    public function update($id = null)
    {
        $employee = $this->employeeModel->find($id);
        
        if (!$employee) {
            return $this->failNotFound('Pegawai tidak ditemukan');
        }
        
        $rules = [
            'nip' => "required|is_unique[employees.nip,id,{$id}]",
            'name' => 'required',
            'email' => "required|valid_email|is_unique[employees.email,id,{$id}]",
            'department_id' => 'required|numeric',
            'position_id' => 'required|numeric',
            'salary' => 'required|numeric',
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        
        $data = [
            'nip' => $this->request->getVar('nip'),
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'department_id' => $this->request->getVar('department_id'),
            'position_id' => $this->request->getVar('position_id'),
            'salary' => $this->request->getVar('salary'),
        ];
        
        $this->employeeModel->update($id, $data);
        
        $response = [
            'status' => 200,
            'error' => false,
            'message' => 'Pegawai berhasil diupdate',
            'data' => $data
        ];
        
        return $this->respond($response, 200);
    }
    
    public function delete($id = null)
    {
        $employee = $this->employeeModel->find($id);
        
        if (!$employee) {
            return $this->failNotFound('Pegawai tidak ditemukan');
        }
        
        if ($employee['photo'] && file_exists('uploads/employees/' . $employee['photo'])) {
            unlink('uploads/employees/' . $employee['photo']);
        }
        
        $this->employeeModel->delete($id);
        
        $response = [
            'status' => 200,
            'error' => false,
            'message' => 'Pegawai berhasil dihapus',
        ];
        
        return $this->respondDeleted($response);
    }
    
    public function search($keyword = null)
    {
        if (!$keyword) {
            return $this->fail('Keyword pencarian harus diisi');
        }
        
        $employees = $this->employeeModel
            ->like('name', $keyword)
            ->orLike('nip', $keyword)
            ->orLike('email', $keyword)
            ->findAll();
        
        $data = [
            'status' => 200,
            'error' => false,
            'message' => 'Hasil pencarian',
            'data' => $employees,
            'total' => count($employees)
        ];
        
        return $this->respond($data, 200);
    }
    
    public function byDepartment($departmentId = null)
    {
        $employees = $this->employeeModel
            ->where('department_id', $departmentId)
            ->findAll();
        
        $data = [
            'status' => 200,
            'error' => false,
            'message' => 'Data pegawai per department',
            'data' => $employees,
            'total' => count($employees)
        ];
        
        return $this->respond($data, 200);
    }
    
    public function statistics()
    {
        $db = \Config\Database::connect();
        
        $totalEmployees = $this->employeeModel->countAll();
        $avgSalary = $db->query("SELECT AVG(salary) as avg_salary FROM employees")->getRow()->avg_salary;
        
        $perDept = $db->query("
            SELECT d.name as department, COUNT(e.id) as total 
            FROM departments d 
            LEFT JOIN employees e ON d.id = e.department_id 
            GROUP BY d.id
        ")->getResult();
        
        $salaryRanges = $db->query("
            SELECT 
                CASE 
                    WHEN salary < 5000000 THEN '< 5Jt'
                    WHEN salary BETWEEN 5000000 AND 10000000 THEN '5Jt - 10Jt'
                    WHEN salary BETWEEN 10000001 AND 20000000 THEN '10Jt - 20Jt'
                    ELSE '> 20Jt'
                END as range,
                COUNT(*) as total
            FROM employees
            GROUP BY range
        ")->getResult();
        
        $data = [
            'status' => 200,
            'error' => false,
            'message' => 'Statistik berhasil diambil',
            'data' => [
                'total_employees' => $totalEmployees,
                'average_salary' => round($avgSalary, 2),
                'per_department' => $perDept,
                'salary_ranges' => $salaryRanges
            ]
        ];
        
        return $this->respond($data, 200);
    }
}