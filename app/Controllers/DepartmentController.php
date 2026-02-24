<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\EmployeeModel;

class DepartmentController extends BaseController
{
    protected $departmentModel;
    
    public function __construct()
    {
        $this->departmentModel = new DepartmentModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Departments',
            'departments' => $this->departmentModel->findAll(),
        ];
        
        return view('departments/index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Tambah Department',
        ];
        
        return view('departments/create', $data);
    }
    
    public function store()
    {
        $rules = [
            'code' => 'required|min_length[2]|max_length[20]|is_unique[departments.code]',
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->departmentModel->save([
            'code' => $this->request->getVar('code'),
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ]);
        
        session()->setFlashdata('success', 'Department berhasil ditambahkan.');
        return redirect()->to('/departments');
    }
    
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Department',
            'department' => $this->departmentModel->find($id),
        ];
        
        if (empty($data['department'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Department tidak ditemukan.');
        }
        
        return view('departments/edit', $data);
    }
    
    public function update($id)
    {
        $rules = [
            'code' => "required|min_length[2]|max_length[20]|is_unique[departments.code,id,{$id}]",
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->departmentModel->update($id, [
            'code' => $this->request->getVar('code'),
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ]);
        
        session()->setFlashdata('success', 'Department berhasil diupdate.');
        return redirect()->to('/departments');
    }
    
    public function delete($id)
    {
        $employeeModel = new EmployeeModel();
        $employeeCount = $employeeModel->where('department_id', $id)->countAllResults();
        
        if ($employeeCount > 0) {
            session()->setFlashdata('error', 'Tidak bisa hapus department karena masih ada pegawai.');
            return redirect()->to('/departments');
        }
        
        $this->departmentModel->delete($id);
        session()->setFlashdata('success', 'Department berhasil dihapus.');
        return redirect()->to('/departments');
    }
}