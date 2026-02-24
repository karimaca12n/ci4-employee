<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\Config\Services;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $apiKey = $request->getHeaderLine('X-API-Key');
        $validApiKey = 'your-secret-api-key-here'; // Store in .env
        
        if ($apiKey !== $validApiKey) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON([
                    'status' => 401,
                    'error' => true,
                    'message' => 'Unauthorized access'
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}