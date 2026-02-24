<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;

class EmployeeController extends BaseController
{
    protected $employeeModel;
    protected $departmentModel;
    protected $positionModel;
    
    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->departmentModel = new DepartmentModel();
        $this->positionModel = new PositionModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Data Pegawai',
            'employees' => $this->employeeModel->getWithRelations(),
        ];
        
        return view('employees/index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Tambah Pegawai',
            'departments' => $this->departmentModel->findAll(),
            'positions' => $this->positionModel->findAll(),
        ];
        
        return view('employees/create', $data);
    }
    
    public function store()
    {
        $rules = [
            'nip' => 'required|min_length[5]|max_length[50]|is_unique[employees.nip]',
            'name' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|is_unique[employees.email]',
            'department_id' => 'required|numeric',
            'position_id' => 'required|numeric',
            'salary' => 'required|numeric',
            'photo' => 'uploaded[photo]|max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $file = $this->request->getFile('photo');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/employees', $newName);
            
            $this->employeeModel->save([
                'nip' => $this->request->getVar('nip'),
                'name' => $this->request->getVar('name'),
                'email' => $this->request->getVar('email'),
                'department_id' => $this->request->getVar('department_id'),
                'position_id' => $this->request->getVar('position_id'),
                'salary' => $this->request->getVar('salary'),
                'photo' => $newName,
            ]);
            
            session()->setFlashdata('success', 'Pegawai berhasil ditambahkan.');
        } else {
            session()->setFlashdata('error', 'Gagal upload foto.');
        }
        
        return redirect()->to('/employees');
    }
    
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Pegawai',
            'employee' => $this->employeeModel->find($id),
            'departments' => $this->departmentModel->findAll(),
            'positions' => $this->positionModel->findAll(),
        ];
        
        if (empty($data['employee'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pegawai tidak ditemukan.');
        }
        
        return view('employees/edit', $data);
    }
    
    public function update($id)
    {
        $rules = [
            'nip' => "required|min_length[5]|max_length[50]|is_unique[employees.nip,id,{$id}]",
            'name' => 'required|min_length[3]|max_length[255]',
            'email' => "required|valid_email|is_unique[employees.email,id,{$id}]",
            'department_id' => 'required|numeric',
            'position_id' => 'required|numeric',
            'salary' => 'required|numeric',
        ];
        
        if ($this->request->getFile('photo')->isValid()) {
            $rules['photo'] = 'uploaded[photo]|max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nip' => $this->request->getVar('nip'),
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'department_id' => $this->request->getVar('department_id'),
            'position_id' => $this->request->getVar('position_id'),
            'salary' => $this->request->getVar('salary'),
        ];
        
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $oldPhoto = $this->employeeModel->find($id)['photo'];
            if ($oldPhoto && file_exists('uploads/employees/' . $oldPhoto)) {
                unlink('uploads/employees/' . $oldPhoto);
            }
            
            $newName = $file->getRandomName();
            $file->move('uploads/employees', $newName);
            $data['photo'] = $newName;
        }
        
        $this->employeeModel->update($id, $data);
        
        session()->setFlashdata('success', 'Pegawai berhasil diupdate.');
        return redirect()->to('/employees');
    }
    
    public function delete($id)
    {
        $employee = $this->employeeModel->find($id);
        if ($employee['photo'] && file_exists('uploads/employees/' . $employee['photo'])) {
            unlink('uploads/employees/' . $employee['photo']);
        }
        
        $this->employeeModel->delete($id);
        
        session()->setFlashdata('success', 'Pegawai berhasil dihapus.');
        return redirect()->to('/employees');
    }
    
    public function detail($id)
    {
        $data = [
            'title' => 'Detail Pegawai',
            'employee' => $this->employeeModel->getWithRelations($id),
        ];
        
        if (empty($data['employee'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pegawai tidak ditemukan.');
        }
        
        return view('employees/detail', $data);
    }
}