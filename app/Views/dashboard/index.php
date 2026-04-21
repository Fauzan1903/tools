<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
    <!-- Admin/Petugas Dashboard -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Alat</h6>
                            <h3 class="mb-0"><?= $total_alat ?? 0 ?></h3>
                        </div>
                        <div class="text-primary fs-1">
                            <i class="bi bi-tools"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Unit Tersedia</h6>
                            <h3 class="mb-0"><?= $total_tersedia ?? 0 ?></h3>
                        </div>
                        <div class="text-success fs-1">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                            <h3 class="mb-0"><?= $total_dipinjam ?? 0 ?></h3>
                        </div>
                        <div class="text-warning fs-1">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Approval</h6>
                            <h3 class="mb-0"><?= $pending_count ?? 0 ?></h3>
                        </div>
                        <div class="text-danger fs-1">
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Peminjaman Terlambat -->
            <?php if (!empty($overdue_loans)): ?>
                <div class="card mb-4 border-danger">
                    <div class="card-header bg-danger text-white">
                        <i class="bi bi-exclamation-triangle me-2"></i>Peminjaman Terlambat
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Alat</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Terlambat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($overdue_loans as $loan): ?>
                                        <tr>
                                            <td><?= esc($loan['nama_peminjam']) ?></td>
                                            <td><?= esc($loan['nama_alat']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($loan['tanggal_kembali_rencana'])) ?></td>
                                            <td>
                                                <?php
                                                $diff = (strtotime(date('Y-m-d')) - strtotime($loan['tanggal_kembali_rencana'])) / (60 * 60 * 24);
                                                echo '<span class="badge bg-danger">' . floor($diff) . ' hari</span>';
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Peminjaman Terbaru -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</span>
                    <a href="<?= base_url('peminjaman') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Peminjam</th>
                                    <th>Alat</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_peminjaman)): ?>
                                    <?php foreach ($recent_peminjaman as $p): ?>
                                        <tr>
                                            <td><code><?= esc($p['kode_peminjaman']) ?></code></td>
                                            <td><?= esc($p['nama_peminjam']) ?></td>
                                            <td><?= esc($p['nama_alat']) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = [
                                                    'pending' => 'bg-warning text-dark',
                                                    'disetujui' => 'bg-info',
                                                    'ditolak' => 'bg-danger',
                                                    'dipinjam' => 'bg-primary',
                                                    'dikembalikan' => 'bg-success'
                                                ];
                                                ?>
                                                <span class="badge <?= $statusClass[$p['status']] ?? 'bg-secondary' ?> badge-status">
                                                    <?= ucfirst($p['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada data peminjaman</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-lightning me-2"></i>Aksi Cepat
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if ($pending_count > 0): ?>
                            <a href="<?= base_url('peminjaman/pending') ?>" class="btn btn-danger">
                                <i class="bi bi-clock me-2"></i>Proses Approval (<?= $pending_count ?>)
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('alat/create') ?>" class="btn btn-outline-primary">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Alat Baru
                        </a>
                        <a href="<?= base_url('laporan/peminjaman') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kategori Stats -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pie-chart me-2"></i>Alat per Kategori
                </div>
                <div class="card-body">
                    <?php if (!empty($kategori_stats)): ?>
                        <?php foreach ($kategori_stats as $k): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><?= esc($k['nama_kategori']) ?></span>
                                <span class="badge bg-primary"><?= $k['jumlah_alat'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Belum ada data kategori</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- User Dashboard -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Persetujuan</h6>
                            <h3 class="mb-0"><?= $pending_count ?? 0 ?></h3>
                        </div>
                        <div class="text-warning fs-1">
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                            <h3 class="mb-0"><?= $dipinjam_count ?? 0 ?></h3>
                        </div>
                        <div class="text-primary fs-1">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Alat Tersedia</h6>
                            <h3 class="mb-0"><?= count($available_alat ?? []) ?></h3>
                        </div>
                        <div class="text-success fs-1">
                            <i class="bi bi-tools"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Peminjaman Saya -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-ul me-2"></i>Peminjaman Saya</span>
                    <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Ajukan Baru
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Alat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($my_peminjaman)): ?>
                                    <?php foreach (array_slice($my_peminjaman, 0, 5) as $p): ?>
                                        <tr>
                                            <td><code><?= esc($p['kode_peminjaman']) ?></code></td>
                                            <td><?= esc($p['nama_alat']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = [
                                                    'pending' => 'bg-warning text-dark',
                                                    'disetujui' => 'bg-info',
                                                    'ditolak' => 'bg-danger',
                                                    'dipinjam' => 'bg-primary',
                                                    'dikembalikan' => 'bg-success'
                                                ];
                                                ?>
                                                <span class="badge <?= $statusClass[$p['status']] ?? 'bg-secondary' ?> badge-status">
                                                    <?= ucfirst($p['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Anda belum pernah melakukan peminjaman
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($my_peminjaman ?? []) > 5): ?>
                        <div class="text-center">
                            <a href="<?= base_url('peminjaman') ?>" class="btn btn-link">Lihat Semua Peminjaman</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Alat Tersedia -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-tools me-2"></i>Alat Tersedia</span>
                    <a href="<?= base_url('alat') ?>" class="btn btn-sm btn-outline-primary">Semua</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($available_alat)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach (array_slice($available_alat, 0, 5) as $alat): ?>
                                <a href="<?= base_url('alat/detail/' . $alat['id']) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= esc($alat['nama_alat']) ?></strong>
                                        <br><small class="text-muted"><?= esc($alat['nama_kategori']) ?></small>
                                    </div>
                                    <span class="badge bg-success"><?= $alat['stok_tersedia'] ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Tidak ada alat tersedia saat ini</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>