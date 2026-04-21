<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Manajemen User</h4>
    <a href="<?= base_url('user/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah User
    </a>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Admin</h6>
                <h3 class="mb-0"><?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card warning">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Petugas</h6>
                <h3 class="mb-0"><?= count(array_filter($users, fn($u) => $u['role'] === 'petugas')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card success">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total User</h6>
                <h3 class="mb-0"><?= count(array_filter($users, fn($u) => $u['role'] === 'user')) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-people me-2"></i>Daftar User
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($u['foto'])): ?>
                                        <img src="<?= base_url('uploads/users/' . $u['foto']) ?>" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= esc($u['nama']) ?></strong>
                                        <?php if ($u['no_hp']): ?>
                                            <br><small class="text-muted"><?= esc($u['no_hp']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= esc($u['email']) ?></td>
                            <td>
                                <?php
                                $roleClass = [
                                    'admin' => 'bg-danger',
                                    'petugas' => 'bg-warning text-dark',
                                    'user' => 'bg-primary'
                                ];
                                ?>
                                <span class="badge <?= $roleClass[$u['role']] ?? 'bg-secondary' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('user/edit/' . $u['id']) ?>" class="btn btn-outline-warning btn-action" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= base_url('user/toggle-status/' . $u['id']) ?>" class="btn btn-outline-<?= $u['is_active'] ? 'secondary' : 'success' ?> btn-action" title="<?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                        <i class="bi bi-<?= $u['is_active'] ? 'x-circle' : 'check-circle' ?>"></i>
                                    </a>
                                    <?php if ($u['id'] != session()->get('user_id')): ?>
                                        <a href="<?= base_url('user/delete/' . $u['id']) ?>" class="btn btn-outline-danger btn-action" title="Hapus" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>