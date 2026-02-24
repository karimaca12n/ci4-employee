<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Pegawai</h6>
            <?php if(session()->get('role') == 'admin'): ?>
                <a href="<?= base_url('employees/create') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pegawai
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Jabatan</th>
                            <th>Gaji</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach($employees as $emp): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge bg-secondary"><?= $emp['nip'] ?></span></td>
                            <td><?= $emp['name'] ?></td>
                            <td><?= $emp['email'] ?></td>
                            <td><?= $emp['department_name'] ?></td>
                            <td><?= $emp['position_name'] ?></td>
                            <td>Rp <?= number_format($emp['salary'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php if($emp['photo'] && $emp['photo'] != 'default.jpg'): ?>
                                    <img src="<?= base_url('uploads/employees/' . $emp['photo']) ?>" width="50" height="50" class="rounded-circle" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                         style="width: 50px; height: 50px;">
                                        <span><?= substr($emp['name'], 0, 1) ?></span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('employees/detail/' . $emp['id']) ?>" class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <?php if(session()->get('role') == 'admin' || session()->get('employee_id') == $emp['id']): ?>
                                    <a href="<?= base_url('employees/edit/' . $emp['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if(session()->get('role') == 'admin'): ?>
                                    <button class="btn btn-danger btn-sm" onclick="deleteEmployee(<?= $emp['id'] ?>)" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
function deleteEmployee(id) {
    if(confirm('Apakah Anda yakin ingin menghapus pegawai ini?')) {
        fetch('<?= base_url('employees/delete') ?>/' + id, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            }
        }).then(response => {
            if(response.ok) {
                window.location.reload();
            }
        });
    }
}
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>