<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Alat Laboratorium</h4>
    <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
        <a href="<?= base_url('alat/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Alat
        </a>
    <?php endif; ?>
</div>

<!-- Filter Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Jenis Alat</h6>
                <h3 class="mb-0"><?= count($alat) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Unit</h6>
                <h3 class="mb-0"><?= array_sum(array_column($alat, 'stok_total')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <h6 class="text-muted mb-1">Tersedia</h6>
                <h3 class="mb-0"><?= array_sum(array_column($alat, 'stok_tersedia')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                <h3 class="mb-0"><?= array_sum(array_column($alat, 'stok_total')) - array_sum(array_column($alat, 'stok_tersedia')) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tools me-2"></i>Daftar Alat</span>
        <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary active" data-view="table"><i class="bi bi-list"></i></button>
            <button class="btn btn-outline-secondary" data-view="grid"><i class="bi bi-grid"></i></button>
        </div>
    </div>
    <div class="card-body">
        <!-- Table View -->
        <div class="table-responsive" id="tableView">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alat as $item): ?>
                        <tr>
                            <td><code><?= esc($item['kode_alat']) ?></code></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($item['foto'])): ?>
                                        <img src="<?= base_url('uploads/alat/' . $item['foto']) ?>" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-tools text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= esc($item['nama_alat']) ?></strong>
                                        <?php if (!empty($item['deskripsi'])): ?>
                                            <br><small class="text-muted"><?= esc(character_limiter($item['deskripsi'], 50)) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary"><?= esc($item['nama_kategori']) ?></span></td>
                            <td><?= esc($item['lokasi']) ?: '-' ?></td>
                            <td>
                                <span class="<?= $item['stok_tersedia'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $item['stok_tersedia'] ?>/<?= $item['stok_total'] ?>
                                </span>
                            </td>
                            <td>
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
                                <span class="badge <?= $kondisiClass[$item['kondisi']] ?? 'bg-secondary' ?>">
                                    <?= $kondisiLabel[$item['kondisi']] ?? $item['kondisi'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('alat/detail/' . $item['id']) ?>" class="btn btn-outline-primary btn-action" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
                                        <a href="<?= base_url('alat/edit/' . $item['id']) ?>" class="btn btn-outline-warning btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <a href="<?= base_url('alat/delete/' . $item['id']) ?>" class="btn btn-outline-danger btn-action" title="Hapus" onclick="return confirm('Yakin ingin menghapus alat ini?')">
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

        <!-- Grid View -->
        <div class="row" id="gridView" style="display: none;">
            <?php foreach ($alat as $item): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($item['foto'])): ?>
                            <img src="<?= base_url('uploads/alat/' . $item['foto']) ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                <i class="bi bi-tools fs-1 text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h6 class="card-title mb-1"><?= esc($item['nama_alat']) ?></h6>
                            <p class="text-muted small mb-2"><?= esc($item['kode_alat']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary"><?= esc($item['nama_kategori']) ?></span>
                                <span class="<?= $item['stok_tersedia'] > 0 ? 'text-success' : 'text-danger' ?> small">
                                    <?= $item['stok_tersedia'] ?>/<?= $item['stok_total'] ?> tersedia
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="<?= base_url('alat/detail/' . $item['id']) ?>" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle view
    document.querySelectorAll('[data-view]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-view]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            if (this.dataset.view === 'grid') {
                document.getElementById('tableView').style.display = 'none';
                document.getElementById('gridView').style.display = 'flex';
            } else {
                document.getElementById('tableView').style.display = 'block';
                document.getElementById('gridView').style.display = 'none';
            }
        });
    });
</script>
<?= $this->endSection() ?>