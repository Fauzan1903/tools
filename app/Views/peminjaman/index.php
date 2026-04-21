<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Peminjaman</h4>
    <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Ajukan Peminjaman
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Riwayat Peminjaman
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
                        <th>Peminjam</th>
                        <?php endif; ?>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($peminjaman as $p): ?>
                    <tr>
                        <td><code><?= esc($p['kode_peminjaman']) ?></code></td>
                        <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
                        <td>
                            <strong><?= esc($p['nama_peminjam'] ?? '-') ?></strong>
                            <?php if (!empty($p['nim_nip'])): ?>
                            <br><small class="text-muted"><?= esc($p['nim_nip']) ?></small>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                        <td><?= esc($p['nama_alat']) ?></td>
                        <td><?= $p['jumlah_pinjam'] ?></td>
                        <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])) ?></td>
                        <td>
                            <?= date('d/m/Y', strtotime($p['tanggal_kembali_rencana'])) ?>
                            <?php if (!empty($p['tanggal_kembali_aktual'])): ?>
                            <br><small class="text-success">Dikembalikan: <?= date('d/m/Y', strtotime($p['tanggal_kembali_aktual'])) ?></small>
                            <?php elseif ($p['status'] === 'dipinjam' && strtotime($p['tanggal_kembali_rencana']) < time()): ?>
                            <br><small class="text-danger">Terlambat!</small>
                            <?php endif; ?>
                        </td>
                        <td>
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
                                'pending' => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'dipinjam' => 'Dipinjam',
                                'dikembalikan' => 'Selesai',
                                'terlambat' => 'Terlambat'
                            ];
                            ?>
                            <span class="badge <?= $statusClass[$p['status']] ?? 'bg-secondary' ?>">
                                <?= $statusLabel[$p['status']] ?? $p['status'] ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('peminjaman/detail/' . $p['id']) ?>" class="btn btn-outline-primary btn-action" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                <?php if (in_array($user['role'], ['admin', 'petugas'])): ?>
                                    <?php if ($p['status'] === 'disetujui'): ?>
                                    <a href="<?= base_url('peminjaman/handover/' . $p['id']) ?>" class="btn btn-outline-success btn-action" title="Serah Terima" onclick="return confirm('Konfirmasi serah terima alat?')">
                                        <i class="bi bi-check2-circle"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (in_array($p['status'], ['dipinjam', 'terlambat'])): ?>
                                    <button type="button" class="btn btn-outline-warning btn-action" title="Pengembalian" data-bs-toggle="modal" data-bs-target="#returnModal<?= $p['id'] ?>">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Return Modal -->
                            <?php if (in_array($user['role'], ['admin', 'petugas']) && in_array($p['status'], ['dipinjam', 'terlambat'])): ?>
                            <div class="modal fade" id="returnModal<?= $p['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?= base_url('peminjaman/return/' . $p['id']) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Pengembalian Alat</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Kode:</strong> <?= esc($p['kode_peminjaman']) ?></p>
                                                <p><strong>Alat:</strong> <?= esc($p['nama_alat']) ?> (<?= $p['jumlah_pinjam'] ?> unit)</p>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Kondisi Alat Saat Dikembalikan</label>
                                                    <select class="form-select" name="kondisi_saat_kembali">
                                                        <option value="baik">Baik</option>
                                                        <option value="rusak_ringan">Rusak Ringan</option>
                                                        <option value="rusak_berat">Rusak Berat</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Catatan</label>
                                                    <textarea class="form-control" name="catatan" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
