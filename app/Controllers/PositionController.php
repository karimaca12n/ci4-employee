<?php

namespace App\Controllers;

use App\Models\PositionModel;
use App\Models\EmployeeModel;

class PositionController extends BaseController
{
    protected $positionModel;
    
    public function __construct()
    {
        $this->positionModel = new PositionModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Jabatan',
            'positions' => $this->positionModel->findAll(),
        ];
        
        return view('positions/index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Tambah Jabatan',
        ];
        
        return view('positions/create', $data);
    }
    
    public function store()
    {
        $rules = [
            'code' => 'required|min_length[2]|max_length[20]|is_unique[positions.code]',
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->positionModel->save([
            'code' => $this->request->getVar('code'),
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ]);
        
        session()->setFlashdata('success', 'Jabatan berhasil ditambahkan.');
        return redirect()->to('/positions');
    }
    
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Jabatan',
            'position' => $this->positionModel->find($id),
        ];
        
        if (empty($data['position'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Jabatan tidak ditemukan.');
        }
        
        return view('positions/edit', $data);
    }
    
    public function update($id)
    {
        $rules = [
            'code' => "required|min_length[2]|max_length[20]|is_unique[positions.code,id,{$id}]",
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->positionModel->update($id, [
            'code' => $this->request->getVar('code'),
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ]);
        
        session()->setFlashdata('success', 'Jabatan berhasil diupdate.');
        return redirect()->to('/positions');
    }
    
    public function delete($id)
    {
        $employeeModel = new EmployeeModel();
        $employeeCount = $employeeModel->where('position_id', $id)->countAllResults();
        
        if ($employeeCount > 0) {
            session()->setFlashdata('error', 'Tidak bisa hapus jabatan karena masih ada pegawai.');
            return redirect()->to('/positions');
        }
        
        $this->positionModel->delete($id);
        session()->setFlashdata('success', 'Jabatan berhasil dihapus.');
        return redirect()->to('/positions');
    }
}