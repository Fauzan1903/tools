<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Manajemen Kategori</h4>
    <a href="<?= base_url('kategori/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-folder me-2"></i>Daftar Kategori Alat
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="15%">Jumlah Alat</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kategori as $i => $k): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= esc($k['nama_kategori']) ?></strong></td>
                        <td><?= esc($k['deskripsi']) ?: '<span class="text-muted">-</span>' ?></td>
                        <td><span class="badge bg-primary"><?= $k['jumlah_alat'] ?> alat</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('kategori/edit/' . $k['id']) ?>" class="btn btn-outline-warning btn-action" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($user['role'] === 'admin'): ?>
                                <a href="<?= base_url('kategori/delete/' . $k['id']) ?>" class="btn btn-outline-danger btn-action" title="Hapus" onclick="return confirm('Yakin ingin menghapus kategori ini? Semua alat dalam kategori ini juga akan terhapus.')">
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
