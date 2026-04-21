<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-clock-history me-2"></i>Peminjaman Menunggu Persetujuan
        <?php if (count($peminjaman) > 0): ?>
        <span class="badge bg-danger"><?= count($peminjaman) ?></span>
        <?php endif; ?>
    </h4>
</div>

<?php if (empty($peminjaman)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted"></i>
        <p class="text-muted mt-3 mb-0">Tidak ada peminjaman yang menunggu persetujuan</p>
    </div>
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($peminjaman as $p): ?>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><code><?= esc($p['kode_peminjaman']) ?></code></span>
                <span class="badge bg-warning text-dark">Menunggu</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Peminjam</small>
                        <p class="mb-0 fw-semibold"><?= esc($p['nama_peminjam']) ?></p>
                        <small class="text-muted"><?= esc($p['nim_nip']) ?></small>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Alat</small>
                        <p class="mb-0 fw-semibold"><?= esc($p['nama_alat']) ?></p>
                        <small class="text-muted"><?= $p['jumlah_pinjam'] ?> unit</small>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Tanggal Pinjam</small>
                        <p class="mb-0"><?= date('d M Y', strtotime($p['tanggal_pinjam'])) ?></p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Rencana Kembali</small>
                        <p class="mb-0"><?= date('d M Y', strtotime($p['tanggal_kembali_rencana'])) ?></p>
                    </div>
                </div>
                
                <?php if (!empty($p['keperluan'])): ?>
                <div class="mb-3">
                    <small class="text-muted">Keperluan</small>
                    <p class="mb-0 small"><?= esc($p['keperluan']) ?></p>
                </div>
                <?php endif; ?>
                
                <small class="text-muted">Diajukan: <?= date('d M Y H:i', strtotime($p['created_at'])) ?></small>
            </div>
            <div class="card-footer bg-transparent">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success flex-grow-1" data-bs-toggle="modal" data-bs-target="#approveModal<?= $p['id'] ?>">
                        <i class="bi bi-check-lg me-1"></i>Setujui
                    </button>
                    <button type="button" class="btn btn-danger flex-grow-1" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $p['id'] ?>">
                        <i class="bi bi-x-lg me-1"></i>Tolak
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Approve Modal -->
        <div class="modal fade" id="approveModal<?= $p['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="<?= base_url('peminjaman/approve/' . $p['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Setujui Peminjaman</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Anda akan menyetujui peminjaman:</p>
                            <ul>
                                <li><strong>Alat:</strong> <?= esc($p['nama_alat']) ?> (<?= $p['jumlah_pinjam'] ?> unit)</li>
                                <li><strong>Peminjam:</strong> <?= esc($p['nama_peminjam']) ?></li>
                                <li><strong>Periode:</strong> <?= date('d/m/Y', strtotime($p['tanggal_pinjam'])) ?> - <?= date('d/m/Y', strtotime($p['tanggal_kembali_rencana'])) ?></li>
                            </ul>
                            
                            <div class="mb-3">
                                <label class="form-label">Catatan (opsional)</label>
                                <textarea class="form-control" name="catatan" rows="2" placeholder="Tambahkan catatan untuk peminjam..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Setujui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal<?= $p['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="<?= base_url('peminjaman/reject/' . $p['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Tolak Peminjaman</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Anda akan menolak peminjaman dari <strong><?= esc($p['nama_peminjam']) ?></strong>.</p>
                            
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="catatan" rows="3" placeholder="Berikan alasan penolakan..." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
