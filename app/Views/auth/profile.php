<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if (!empty($user['foto'])): ?>
                    <img src="<?= base_url('uploads/users/' . $user['foto']) ?>" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px; font-size: 4rem;">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h5 class="mb-1"><?= esc($user['nama']) ?></h5>
                <p class="text-muted mb-2"><?= esc($user['email']) ?></p>
                <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informasi Akun
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">No. Telepon</small>
                    <p class="mb-0"><?= esc($user['no_hp']) ?: '-' ?></p>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Alamat</small>
                    <p class="mb-0"><?= esc($user['alamat']) ?: '-' ?></p>
                </div>
                <div>
                    <small class="text-muted">Terdaftar Sejak</small>
                    <p class="mb-0"><?= date('d F Y', strtotime($user['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>Edit Profil
            </div>
            <div class="card-body">
                <form action="<?= base_url('auth/profile') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" value="<?= esc($user['nama']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                            <small class="text-muted">Email tidak dapat diubah</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="no_hp" value="<?= esc($user['no_hp']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="2"><?= esc($user['alamat']) ?></textarea>
                    </div>

                    <hr>

                    <h6 class="mb-3">Ganti Password</h6>
                    <p class="text-muted small">Kosongkan jika tidak ingin mengubah password</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="new_password" minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="new_password_confirm" minlength="6">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>