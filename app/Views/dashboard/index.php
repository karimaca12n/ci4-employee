<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pegawai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalEmployees ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Departments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalDepartments ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Jabatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalPositions ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-briefcase fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Gaji</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalSalary, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Welcome Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-hand-peace me-2"></i>Selamat Datang
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4>Halo, <strong><?= session()->get('username') ?>!</strong></h4>
                            <p class="mb-3">Selamat datang di Sistem Manajemen Pegawai. Anda login sebagai:</p>
                            <p>
                                <span class="badge bg-<?= $role == 'admin' ? 'danger' : 'info' ?> p-2" style="font-size: 1rem;">
                                    <i class="fas <?= $role == 'admin' ? 'fa-user-cog' : 'fa-user' ?> me-2"></i>
                                    <?= ucfirst($role) ?>
                                </span>
                            </p>
                            <?php if($role == 'pegawai'): ?>
                                <p class="text-muted mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Anda hanya bisa mengakses dan mengedit data Anda sendiri.
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-chart-pie fa-4x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if($role == 'admin'): ?>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('employees/create') ?>" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-user-plus fa-2x mb-2"></i><br>
                                    Tambah Pegawai
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('departments/create') ?>" class="btn btn-success w-100 py-3">
                                    <i class="fas fa-building fa-2x mb-2"></i><br>
                                    Tambah Department
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('positions/create') ?>" class="btn btn-info w-100 py-3">
                                    <i class="fas fa-briefcase fa-2x mb-2"></i><br>
                                    Tambah Jabatan
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('profile') ?>" class="btn btn-warning w-100 py-3">
                                <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                Update Profil
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('employees') ?>" class="btn btn-secondary w-100 py-3">
                                <i class="fas fa-list fa-2x mb-2"></i><br>
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>