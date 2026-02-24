<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Home
$routes->get('/', 'Home::index');

// Auth routes
$routes->get('login', 'AuthController::login');
$routes->post('login/attempt', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// Protected routes
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    
    // Profile routes
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
    $routes->post('profile/change-password', 'ProfileController::changePassword');
    
    // Admin only routes
    $routes->group('', ['filter' => 'admin'], function($routes) {
        $routes->get('departments', 'DepartmentController::index');
        $routes->get('departments/create', 'DepartmentController::create');
        $routes->post('departments/store', 'DepartmentController::store');
        $routes->get('departments/edit/(:num)', 'DepartmentController::edit/$1');
        $routes->post('departments/update/(:num)', 'DepartmentController::update/$1');
        $routes->delete('departments/delete/(:num)', 'DepartmentController::delete/$1');
        
        $routes->get('positions', 'PositionController::index');
        $routes->get('positions/create', 'PositionController::create');
        $routes->post('positions/store', 'PositionController::store');
        $routes->get('positions/edit/(:num)', 'PositionController::edit/$1');
        $routes->post('positions/update/(:num)', 'PositionController::update/$1');
        $routes->delete('positions/delete/(:num)', 'PositionController::delete/$1');
    });
    
    // Employee routes with access control
    $routes->group('employees', ['filter' => 'pegawaiAccess'], function($routes) {
        $routes->get('/', 'EmployeeController::index');
        $routes->get('create', 'EmployeeController::create', ['filter' => 'admin']);
        $routes->post('store', 'EmployeeController::store', ['filter' => 'admin']);
        $routes->get('edit/(:num)', 'EmployeeController::edit/$1');
        $routes->post('update/(:num)', 'EmployeeController::update/$1');
        $routes->delete('delete/(:num)', 'EmployeeController::delete/$1', ['filter' => 'admin']);
        $routes->get('detail/(:num)', 'EmployeeController::detail/$1');
    });
});

// API Routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->get('employees', 'EmployeeApi::index');
    $routes->get('employees/(:num)', 'EmployeeApi::show/$1');
    $routes->post('employees', 'EmployeeApi::create');
    $routes->put('employees/(:num)', 'EmployeeApi::update/$1');
    $routes->delete('employees/(:num)', 'EmployeeApi::delete/$1');
    $routes->get('employees/search/(:any)', 'EmployeeApi::search/$1');
    $routes->get('employees/department/(:num)', 'EmployeeApi::byDepartment/$1');
    $routes->get('statistics', 'EmployeeApi::statistics');
});

// API Documentation
$routes->get('api-docs', 'Home::apiDocs');