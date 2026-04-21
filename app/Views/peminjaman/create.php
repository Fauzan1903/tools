<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2"></i>Ajukan Peminjaman Alat
            </div>
            <div class="card-body">
                <form action="<?= base_url('peminjaman/store') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Alat <span class="text-danger">*</span></label>
                        <select class="form-select" name="alat_id" id="alatSelect" required>
                            <option value="">-- Pilih Alat --</option>
                            <?php foreach ($alat as $a): ?>
                            <option value="<?= $a['id'] ?>" 
                                    data-tersedia="<?= $a['jumlah_tersedia'] ?>"
                                    <?= (isset($_GET['alat_id']) && $_GET['alat_id'] == $a['id']) ? 'selected' : '' ?>>
                                <?= esc($a['nama_alat']) ?> (<?= esc($a['kode_alat']) ?>) - Tersedia: <?= $a['jumlah_tersedia'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah yang Dipinjam <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="jumlah_pinjam" id="jumlahPinjam" value="1" min="1" required>
                        <small class="text-muted" id="tersediaInfo">Pilih alat terlebih dahulu</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_kembali_rencana" min="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keperluan/Tujuan Peminjaman <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="keperluan" rows="3" placeholder="Jelaskan keperluan peminjaman alat..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Catatan:</strong> Pengajuan peminjaman akan diproses oleh petugas lab. Anda akan mendapat notifikasi setelah pengajuan disetujui atau ditolak.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('peminjaman') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Ajukan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('alatSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const tersedia = selected.dataset.tersedia || 0;
        const jumlahInput = document.getElementById('jumlahPinjam');
        const info = document.getElementById('tersediaInfo');
        
        jumlahInput.max = tersedia;
        info.textContent = 'Stok tersedia: ' + tersedia + ' unit';
        
        if (parseInt(jumlahInput.value) > parseInt(tersedia)) {
            jumlahInput.value = tersedia;
        }
    });
    
    // Trigger on load if alat is pre-selected
    document.getElementById('alatSelect').dispatchEvent(new Event('change'));
</script>
<?= $this->endSection() ?>
