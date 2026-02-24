<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $employeeModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        $employeeId = session()->get('employee_id');
        
        if (!$employeeId) {
            return redirect()->to('/dashboard')->with('error', 'Profil pegawai tidak ditemukan.');
        }
        
        $data = [
            'title' => 'Profil Saya',
            'employee' => $this->employeeModel->getWithRelations($employeeId),
            'user' => $this->userModel->find(session()->get('id')),
        ];
        
        return view('profile/index', $data);
    }
    
    public function update()
    {
        $employeeId = session()->get('employee_id');
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'email' => "required|valid_email|is_unique[employees.email,id,{$employeeId}]",
        ];
        
        if ($this->request->getFile('photo')->isValid()) {
            $rules['photo'] = 'uploaded[photo]|max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
        ];
        
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $oldPhoto = $this->employeeModel->find($employeeId)['photo'];
            if ($oldPhoto && file_exists('uploads/employees/' . $oldPhoto)) {
                unlink('uploads/employees/' . $oldPhoto);
            }
            
            $newName = $file->getRandomName();
            $file->move('uploads/employees', $newName);
            $data['photo'] = $newName;
        }
        
        $this->employeeModel->update($employeeId, $data);
        
        session()->setFlashdata('success', 'Profil berhasil diupdate.');
        return redirect()->to('/profile');
    }
    
    public function changePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $userId = session()->get('id');
        $user = $this->userModel->find($userId);
        
        if (!password_verify($this->request->getVar('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Password saat ini salah.');
        }
        
        $this->userModel->update($userId, [
            'password' => password_hash($this->request->getVar('new_password'), PASSWORD_DEFAULT),
        ]);
        
        session()->setFlashdata('success', 'Password berhasil diganti.');
        return redirect()->to('/profile');
    }
}