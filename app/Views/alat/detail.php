<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <?php if (!empty($alat['foto'])): ?>
            <img src="<?= base_url('uploads/alat/' . $alat['foto']) ?>" class="card-img-top" style="max-height: 300px; object-fit: cover;">
            <?php else: ?>
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                <i class="bi bi-tools fs-1 text-muted"></i>
            </div>
            <?php endif; ?>
            <div class="card-body text-center">
                <h5 class="mb-1"><?= esc($alat['nama_alat']) ?></h5>
                <p class="text-muted mb-2"><code><?= esc($alat['kode_alat']) ?></code></p>
                <span class="badge bg-secondary"><?= esc($alat['nama_kategori']) ?></span>
            </div>
        </div>
        
        <?php if ($user['role'] === 'user'): ?>
        <a href="<?= base_url('peminjaman/create?alat_id=' . $alat['id']) ?>" class="btn btn-primary w-100 <?= $alat['jumlah_tersedia'] < 1 ? 'disabled' : '' ?>">
            <i class="bi bi-arrow-right-circle me-2"></i>Pinjam Alat Ini
        </a>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informasi Alat
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Kode Alat</small>
                        <p class="mb-0 fw-semibold"><?= esc($alat['kode_alat']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Kategori</small>
                        <p class="mb-0"><?= esc($alat['nama_kategori']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Lokasi</small>
                        <p class="mb-0"><?= esc($alat['lokasi']) ?: '-' ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Kondisi</small>
                        <p class="mb-0">
                            <?php
                            $kondisiClass = [
                                'baik' => 'bg-success',
                                'rusak_ringan' => 'bg-warning',
                                'rusak_berat' => 'bg-danger'
                            ];
                            $kondisiLabel = [
                                'baik' => 'Baik',
                                'rusak_ringan' => 'Rusak Ringan',
                                'rusak_berat' => 'Rusak Berat'
                            ];
                            ?>
                            <span class="badge <?= $kondisiClass[$alat['kondisi']] ?? 'bg-secondary' ?>">
                                <?= $kondisiLabel[$alat['kondisi']] ?? $alat['kondisi'] ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <?php if (!empty($alat['deskripsi'])): ?>
                <div class="mb-3">
                    <small class="text-muted">Deskripsi</small>
                    <p class="mb-0"><?= nl2br(esc($alat['deskripsi'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="bi bi-box-seam me-2"></i>Ketersediaan Stok
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <h3 class="mb-0 text-primary"><?= $alat['jumlah_total'] ?></h3>
                            <small class="text-muted">Total Unit</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <h3 class="mb-0 text-success"><?= $alat['jumlah_tersedia'] ?></h3>
                            <small class="text-muted">Tersedia</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <h3 class="mb-0 text-warning"><?= $alat['jumlah_total'] - $alat['jumlah_tersedia'] ?></h3>
                            <small class="text-muted">Dipinjam</small>
                        </div>
                    </div>
                </div>
                
                <div class="progress" style="height: 20px;">
                    <?php $percentTersedia = $alat['jumlah_total'] > 0 ? ($alat['jumlah_tersedia'] / $alat['jumlah_total']) * 100 : 0; ?>
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentTersedia ?>%">
                        <?= number_format($percentTersedia, 0) ?>% Tersedia
                    </div>
                    <div class="progress-bar bg-warning" role="progressbar" style="width: <?= 100 - $percentTersedia ?>%">
                        <?= number_format(100 - $percentTersedia, 0) ?>% Dipinjam
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="<?= base_url('alat') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
            </a>
            <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
            <a href="<?= base_url('alat/edit/' . $alat['id']) ?>" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
