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
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Department</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('departments/store') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Kode Department <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= (isset($errors['code'])) ? 'is-invalid' : '' ?>" 
                           id="code" name="code" value="<?= old('code') ?>" placeholder="Contoh: IT, HR, FIN" required>
                    <?php if(isset($errors['code'])): ?>
                        <div class="invalid-feedback"><?= $errors['code'] ?></div>
                    <?php endif; ?>
                    <small class="text-muted">Kode unik, maksimal 20 karakter</small>
                </div>
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Department <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= (isset($errors['name'])) ? 'is-invalid' : '' ?>" 
                           id="name" name="name" value="<?= old('name') ?>" required>
                    <?php if(isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= $errors['name'] ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= old('description') ?></textarea>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="<?= base_url('departments') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>