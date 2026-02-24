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
    
    <div class="row">
        <!-- Profile Information -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-camera me-2"></i>Foto Profil
                    </h6>
                </div>
                <div class="card-body text-center">
                    <?php if($employee['photo'] && $employee['photo'] != 'default.jpg'): ?>
                        <img src="<?= base_url('uploads/employees/' . $employee['photo']) ?>" class="img-fluid rounded-circle mb-3" 
                             style="width: 200px; height: 200px; object-fit: cover; border: 3px solid #4e73df;">
                    <?php else: ?>
                        <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                             style="width: 200px; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <span style="font-size: 5rem;"><?= substr($employee['name'], 0, 1) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <h4 class="mb-0"><?= $employee['name'] ?></h4>
                    <p class="text-muted"><?= $employee['nip'] ?></p>
                    <p>
                        <span class="badge bg-<?= session()->get('role') == 'admin' ? 'danger' : 'info' ?> p-2">
                            <i class="fas <?= session()->get('role') == 'admin' ? 'fa-crown' : 'fa-user' ?> me-2"></i>
                            <?= ucfirst(session()->get('role')) ?>
                        </span>
                    </p>
                    
                    <hr>
                    <div class="text-start">
                        <p><i class="fas fa-envelope me-2 text-primary"></i> <?= $employee['email'] ?></p>
                        <p><i class="fas fa-building me-2 text-success"></i> <?= $employee['department_name'] ?></p>
                        <p><i class="fas fa-briefcase me-2 text-info"></i> <?= $employee['position_name'] ?></p>
                        <p><i class="fas fa-money-bill me-2 text-warning"></i> Rp <?= number_format($employee['salary'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Profile Form -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-edit me-2"></i>Edit Profil
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= old('name', $employee['name']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= old('email', $employee['email']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="photo" class="form-label">Ganti Foto</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Max: 1MB</small>
                        </div>
                        
                        <div class="mb-3">
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                        
                        <hr>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profil
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-key me-2"></i>Ganti Password
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profile/change-password') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <hr>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key"></i> Ganti Password
                        </button>
                    </form>
                </div>
            </div>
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