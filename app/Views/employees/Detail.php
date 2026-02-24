<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= base_url('employees') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <?php if(session()->get('role') == 'admin' || session()->get('employee_id') == $employee['id']): ?>
                <a href="<?= base_url('employees/edit/' . $employee['id']) ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <?php if($employee['photo'] && $employee['photo'] != 'default.jpg'): ?>
                        <img src="<?= base_url('uploads/employees/' . $employee['photo']) ?>" class="img-fluid rounded-circle mb-3" 
                             style="width: 200px; height: 200px; object-fit: cover; border: 3px solid #4e73df;">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                             style="width: 200px; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <span style="font-size: 5rem;"><?= substr($employee['name'], 0, 1) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <h4 class="mb-0"><?= $employee['name'] ?></h4>
                    <p class="text-muted"><?= $employee['nip'] ?></p>
                    
                    <?php if(session()->get('role') == 'admin'): ?>
                        <span class="badge bg-danger p-2">Admin View</span>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Detail</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">NIP</th>
                                    <td width="70%">: <strong><?= $employee['nip'] ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>: <?= $employee['name'] ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>: <a href="mailto:<?= $employee['email'] ?>"><?= $employee['email'] ?></a></td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td>: <span class="badge bg-info"><?= $employee['department_name'] ?></span></td>
                                </tr>
                                <tr>
                                    <th>Jabatan</th>
                                    <td>: <span class="badge bg-success"><?= $employee['position_name'] ?></span></td>
                                </tr>
                                <tr>
                                    <th>Gaji Pokok</th>
                                    <td>: <strong class="text-success">Rp <?= number_format($employee['salary'], 0, ',', '.') ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>: <?= date('d F Y H:i', strtotime($employee['created_at'])) ?></td>
                                </tr>
                                <tr>
                                    <th>Terakhir Update</th>
                                    <td>: <?= date('d F Y H:i', strtotime($employee['updated_at'])) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>