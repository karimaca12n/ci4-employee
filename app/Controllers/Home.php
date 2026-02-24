<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Test database connection
        $db = \Config\Database::connect();
        
        if ($db->connect()) {
            echo "<h1 style='color: green; text-align: center; margin-top: 50px;'>✅ CI4 RUNNING & DATABASE CONNECTED!</h1>";
            echo "<p style='text-align: center;'>CodeIgniter version: " . \CodeIgniter\CodeIgniter::CI_VERSION . "</p>";
            echo "<p style='text-align: center;'><a href='" . base_url('login') . "'>Go to Login</a> | <a href='" . base_url('api-docs') . "'>API Documentation</a></p>";
        } else {
            echo "<h1 style='color: red; text-align: center; margin-top: 50px;'>❌ DATABASE CONNECTION FAILED!</h1>";
        }
    }
    
    public function apiDocs()
    {
        return view('api/documentation');
    }
}