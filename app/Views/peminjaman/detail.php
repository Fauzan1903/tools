<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Detail Peminjaman</span>
                <?php
                $statusClass = [
                    'pending' => 'bg-warning text-dark',
                    'disetujui' => 'bg-info',
                    'ditolak' => 'bg-danger',
                    'dipinjam' => 'bg-primary',
                    'dikembalikan' => 'bg-success',
                    'terlambat' => 'bg-danger'
                ];
                $statusLabel = [
                    'pending' => 'Menunggu Persetujuan',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'dipinjam' => 'Sedang Dipinjam',
                    'dikembalikan' => 'Selesai',
                    'terlambat' => 'Terlambat'
                ];
                ?>
                <span class="badge <?= $statusClass[$peminjaman['status']] ?? 'bg-secondary' ?> fs-6">
                    <?= $statusLabel[$peminjaman['status']] ?? $peminjaman['status'] ?>
                </span>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h5 class="mb-1"><?= esc($peminjaman['kode_peminjaman']) ?></h5>
                    <small class="text-muted">Kode Peminjaman</small>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-3"><i class="bi bi-person me-2"></i>Data Peminjam</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" width="40%">Nama</td>
                                <td><strong><?= esc($peminjaman['nama_peminjam']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">NIM/NIP</td>
                                <td><?= esc($peminjaman['nim_nip']) ?: '-' ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-3"><i class="bi bi-tools me-2"></i>Data Alat</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" width="40%">Nama Alat</td>
                                <td><strong><?= esc($peminjaman['nama_alat']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kode Alat</td>
                                <td><code><?= esc($peminjaman['kode_alat']) ?></code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jumlah</td>
                                <td><?= $peminjaman['jumlah_pinjam'] ?> unit</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-3"><i class="bi bi-calendar me-2"></i>Jadwal Peminjaman</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" width="50%">Tanggal Pinjam</td>
                                <td><?= date('d F Y', strtotime($peminjaman['tanggal_pinjam'])) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Rencana Kembali</td>
                                <td><?= date('d F Y', strtotime($peminjaman['tanggal_kembali_rencana'])) ?></td>
                            </tr>
                            <?php if (!empty($peminjaman['tanggal_kembali_aktual'])): ?>
                            <tr>
                                <td class="text-muted">Dikembalikan</td>
                                <td class="text-success"><?= date('d F Y', strtotime($peminjaman['tanggal_kembali_aktual'])) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-3"><i class="bi bi-clipboard me-2"></i>Keperluan</h6>
                        <p class="mb-0"><?= nl2br(esc($peminjaman['keperluan'])) ?: '-' ?></p>
                    </div>
                </div>
                
                <?php if (!empty($peminjaman['approved_by'])): ?>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3"><i class="bi bi-check-circle me-2"></i>Informasi Persetujuan</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" width="40%">Diproses Oleh</td>
                                <td><?= esc($peminjaman['nama_approver']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal</td>
                                <td><?= date('d F Y H:i', strtotime($peminjaman['approved_at'])) ?></td>
                            </tr>
                            <?php if (!empty($peminjaman['catatan_approval'])): ?>
                            <tr>
                                <td class="text-muted">Catatan</td>
                                <td><?= esc($peminjaman['catatan_approval']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    
                    <?php if ($peminjaman['status'] === 'dikembalikan'): ?>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3"><i class="bi bi-arrow-return-left me-2"></i>Informasi Pengembalian</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" width="50%">Kondisi Alat</td>
                                <td>
                                    <?php
                                    $kondisiLabel = [
                                        'baik' => '<span class="badge bg-success">Baik</span>',
                                        'rusak_ringan' => '<span class="badge bg-warning">Rusak Ringan</span>',
                                        'rusak_berat' => '<span class="badge bg-danger">Rusak Berat</span>'
                                    ];
                                    echo $kondisiLabel[$peminjaman['kondisi_saat_kembali']] ?? '-';
                                    ?>
                                </td>
                            </tr>
                            <?php if (!empty($peminjaman['catatan_pengembalian'])): ?>
                            <tr>
                                <td class="text-muted">Catatan</td>
                                <td><?= esc($peminjaman['catatan_pengembalian']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('peminjaman') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    
                    <div>
                        <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
                            <?php if ($peminjaman['status'] === 'pending'): ?>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="bi bi-check-lg me-1"></i>Setujui
                            </button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x-lg me-1"></i>Tolak
                            </button>
                            <?php elseif ($peminjaman['status'] === 'disetujui'): ?>
                            <a href="<?= base_url('peminjaman/handover/' . $peminjaman['id']) ?>" class="btn btn-success" onclick="return confirm('Konfirmasi serah terima alat?')">
                                <i class="bi bi-check2-circle me-1"></i>Serah Terima
                            </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (in_array($user['role'], ['admin', 'petugas']) && $peminjaman['status'] === 'pending'): ?>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('peminjaman/approve/' . $peminjaman['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Setujui Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea class="form-control" name="catatan" rows="2"></textarea>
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
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('peminjaman/reject/' . $peminjaman['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="catatan" rows="3" required></textarea>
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
<?php endif; ?>
<?= $this->endSection() ?>
