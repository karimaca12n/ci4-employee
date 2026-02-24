<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\Config\Services;

class PegawaiAccessFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if ($session->get('role') == 'pegawai') {
            $uri = $request->getUri();
            $segments = $uri->getSegments();
            
            if (in_array('employees', $segments)) {
                $employeeIndex = array_search('employees', $segments);
                
                if ($employeeIndex !== false && isset($segments[$employeeIndex + 2])) {
                    $requestedEmployeeId = $segments[$employeeIndex + 2];
                    
                    if ($requestedEmployeeId != $session->get('employee_id')) {
                        return redirect()->to('/dashboard')->with('error', 'Anda tidak bisa mengakses data pegawai lain.');
                    }
                }
            }
            
            if ($request->getMethod() === 'delete') {
                $response = Services::response();
                return $response->setStatusCode(403)->setBody('Forbidden: Pegawai tidak bisa menghapus data');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}