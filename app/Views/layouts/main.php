<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?= isset($title) ? $title . ' - ' : '' ?>Sistem Pegawai</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    
    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            color: #fff;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,.1);
        }
        
        #sidebar.active {
            margin-left: -250px;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,.1);
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        
        #sidebar ul.components {
            padding: 20px 0;
        }
        
        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1em;
            display: block;
            color: rgba(255,255,255,.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        #sidebar ul li a:hover {
            color: #fff;
            background: rgba(255,255,255,.1);
            border-left-color: #fff;
        }
        
        #sidebar ul li.active > a {
            color: #fff;
            background: rgba(255,255,255,.2);
            border-left-color: #fff;
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }
            #sidebar.active {
                margin-left: 0;
            }
        }
        
        .navbar-top {
            background-color: #fff;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15);
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
        }
        
        .card {
            border-radius: 0.5rem;
            border: none;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15);
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: bold;
            color: #4e73df;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #224abe 0%, #4e73df 100%);
        }
        
        .border-left-primary {
            border-left: 4px solid #4e73df;
        }
        
        .border-left-success {
            border-left: 4px solid #1cc88a;
        }
        
        .border-left-info {
            border-left: 4px solid #36b9cc;
        }
        
        .border-left-warning {
            border-left: 4px solid #f6c23e;
        }
        
        .text-gray-300 {
            color: #dddfeb;
        }
        
        .text-gray-800 {
            color: #5a5c69;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="mb-0"><i class="fas fa-users-cog me-2"></i>Sistem Pegawai</h4>
                <small class="text-white-50">v1.0.0</small>
            </div>
            
            <ul class="list-unstyled components">
                <li class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                    <a href="<?= base_url('dashboard') ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                
                <?php if(session()->get('role') == 'admin'): ?>
                    <li class="<?= uri_string() == 'departments' || strpos(uri_string(), 'departments/') === 0 ? 'active' : '' ?>">
                        <a href="<?= base_url('departments') ?>">
                            <i class="fas fa-building"></i> Departments
                        </a>
                    </li>
                    
                    <li class="<?= uri_string() == 'positions' || strpos(uri_string(), 'positions/') === 0 ? 'active' : '' ?>">
                        <a href="<?= base_url('positions') ?>">
                            <i class="fas fa-briefcase"></i> Jabatan
                        </a>
                    </li>
                <?php endif; ?>
                
                <li class="<?= uri_string() == 'employees' || strpos(uri_string(), 'employees/') === 0 ? 'active' : '' ?>">
                    <a href="<?= base_url('employees') ?>">
                        <i class="fas fa-users"></i> Data Pegawai
                    </a>
                </li>
                
                <li class="<?= uri_string() == 'profile' ? 'active' : '' ?>">
                    <a href="<?= base_url('profile') ?>">
                        <i class="fas fa-user-circle"></i> Profil Saya
                    </a>
                </li>
                
                <li class="mt-4">
                    <a href="<?= base_url('api-docs') ?>" target="_blank">
                        <i class="fas fa-code"></i> API Docs
                    </a>
                </li>
                
                <li>
                    <a href="<?= base_url('logout') ?>" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-footer p-3 text-center text-white-50 small">
                &copy; 2025 Sistem Pegawai
            </div>
        </nav>
        
        <!-- Page Content -->
        <div id="content">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-top">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-outline-primary">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i>
                                <?= session()->get('username') ?>
                                <span class="badge bg-<?= session()->get('role') == 'admin' ? 'danger' : 'info' ?> ms-2">
                                    <?= session()->get('role') ?>
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="fas fa-user me-2"></i> Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Main Content Area -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('active');
            });
            
            $('#dataTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                }
            });
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>

</html>