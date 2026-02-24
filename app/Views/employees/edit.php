<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
    
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Pegawai</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('employees/update/' . $employee['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nip" name="nip" value="<?= old('nip', $employee['nip']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $employee['name']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $employee['email']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-control" id="department_id" name="department_id" required>
                                <option value="">-- Pilih Department --</option>
                                <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= (old('department_id', $employee['department_id']) == $dept['id']) ? 'selected' : '' ?>>
                                        <?= $dept['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="position_id" class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <select class="form-control" id="position_id" name="position_id" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach($positions as $pos): ?>
                                    <option value="<?= $pos['id'] ?>" <?= (old('position_id', $employee['position_id']) == $pos['id']) ? 'selected' : '' ?>>
                                        <?= $pos['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="salary" class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="salary" name="salary" value="<?= old('salary', $employee['salary']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <?php if($employee['photo'] && $employee['photo'] != 'default.jpg'): ?>
                                    <img src="<?= base_url('uploads/employees/' . $employee['photo']) ?>" class="img-thumbnail" style="max-width: 150px;">
                                <?php else: ?>
                                    <p class="text-muted">Belum ada foto</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="photo" class="form-label">Ganti Foto (Opsional)</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                        </div>
                        
                        <div class="mb-3">
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Update
                </button>
                <a href="<?= base_url('employees') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
document.getElementById('photo').addEventListener('change', function(e) {
    const preview = document.getElementById('photoPreview');
    const file = e.target.files[0];
    
    if(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px;">`;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>