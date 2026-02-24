<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $employeeModel = new EmployeeModel();
        $departmentModel = new DepartmentModel();
        $positionModel = new PositionModel();
        
        $data = [
            'title' => 'Dashboard',
            'role' => session()->get('role'),
            'username' => session()->get('username'),
            'totalEmployees' => $employeeModel->countAll(),
            'totalDepartments' => $departmentModel->countAll(),
            'totalPositions' => $positionModel->countAll(),
            'totalSalary' => $employeeModel->selectSum('salary')->first()['salary'] ?? 0,
        ];
        
        return view('dashboard/index', $data);
    }
}