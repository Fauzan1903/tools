<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>Edit Alat
            </div>
            <div class="card-body">
                <form action="<?= base_url('alat/update/' . $alat['id']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Alat</label>
                            <input type="text" class="form-control" value="<?= esc($alat['kode_alat']) ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Alat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_alat" value="<?= esc($alat['nama_alat']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $alat['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kategori']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Total <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="jumlah_total" value="<?= $alat['jumlah_total'] ?>" min="1" required>
                            <small class="text-muted">Tersedia saat ini: <?= $alat['jumlah_tersedia'] ?></small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi">
                                <option value="baik" <?= $alat['kondisi'] === 'baik' ? 'selected' : '' ?>>Baik</option>
                                <option value="rusak_ringan" <?= $alat['kondisi'] === 'rusak_ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                                <option value="rusak_berat" <?= $alat['kondisi'] === 'rusak_berat' ? 'selected' : '' ?>>Rusak Berat</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" value="<?= esc($alat['lokasi']) ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"><?= esc($alat['deskripsi']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Alat</label>
                        <?php if (!empty($alat['foto'])): ?>
                        <div class="mb-2">
                            <img src="<?= base_url('uploads/alat/' . $alat['foto']) ?>" class="rounded" style="max-width: 150px;">
                        </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" name="foto" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('alat') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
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
