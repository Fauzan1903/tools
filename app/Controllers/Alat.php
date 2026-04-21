<?php

namespace App\Controllers;

use App\Models\AlatModel;
use App\Models\KategoriModel;
use App\Models\LogAktivitasModel;

class Alat extends BaseController
{
    protected $alatModel;
    protected $kategoriModel;
    protected $logModel;

    public function __construct()
    {
        $this->alatModel = new AlatModel();
        $this->kategoriModel = new KategoriModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Manajemen Alat',
            'user' => $this->getUserData(),
            'alat' => $this->alatModel->getAlatWithKategori(),
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('alat/index', $data);
    }

    public function create()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Tambah Alat Baru',
            'user' => $this->getUserData(),
            'kategori' => $this->kategoriModel->findAll(),
            'kode_alat' => $this->alatModel->generateKodeAlat(),
        ];

        return view('alat/create', $data);
    }

    public function store()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'kode_alat' => $this->request->getPost('kode_alat'),
            'nama_alat' => $this->request->getPost('nama_alat'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'jumlah_total' => $this->request->getPost('jumlah_total'),
            'stok_tersedia' => $this->request->getPost('stok_total'),
            'kondisi' => $this->request->getPost('kondisi'),
            'lokasi' => $this->request->getPost('lokasi'),
        ];

        // Handle foto upload
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/alat', $newName);
            $data['foto'] = $newName;
        }

        if ($this->alatModel->insert($data)) {
            // Ambil ID dari session helper untuk keamanan
            $userId = session()->get('user_id') ?? 0;

            $this->logModel->addLog(
                $userId,
                'Tambah Alat',
                'Menambahkan alat: ' . $data['nama_alat']
            );

            return redirect()->to('/alat')->with('success', 'Alat berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('errors', $this->alatModel->errors());
    }

    public function edit($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $alat = $this->alatModel->find($id);
        if (!$alat) {
            return redirect()->to('/alat')->with('error', 'Alat tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Alat',
            'user' => $this->getUserData(),
            'alat' => $alat,
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('alat/edit', $data);
    }

    public function update($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $alat = $this->alatModel->find($id);
        if (!$alat) {
            return redirect()->to('/alat')->with('error', 'Alat tidak ditemukan');
        }

        $data = [
            'nama_alat' => $this->request->getPost('nama_alat'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'jumlah_total' => $this->request->getPost('jumlah_total'),
            'kondisi' => $this->request->getPost('kondisi'),
            'lokasi' => $this->request->getPost('lokasi'),
        ];

        // Hitung ulang jumlah tersedia
        $selisih = $data['jumlah_total'] - $alat['jumlah_total'];
        $data['stok_tersedia'] = max(0, $alat['stok_tersedia'] + $selisih);

        // Handle foto upload
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama
            if ($alat['foto'] && file_exists('uploads/alat/' . $alat['foto'])) {
                unlink('uploads/alat/' . $alat['foto']);
            }
            $newName = $foto->getRandomName();
            $foto->move('uploads/alat', $newName);
            $data['foto'] = $newName;
        }

        if ($this->alatModel->update($id, $data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Edit Alat',
                'Mengubah data alat: ' . $data['nama_alat']
            );
            return redirect()->to('/alat')->with('success', 'Alat berhasil diperbarui');
        }

        return redirect()->back()->withInput()->with('errors', $this->alatModel->errors());
    }

    public function delete($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $alat = $this->alatModel->find($id);
        if (!$alat) {
            return redirect()->to('/alat')->with('error', 'Alat tidak ditemukan');
        }

        // Hapus foto jika ada
        if ($alat['foto'] && file_exists('uploads/alat/' . $alat['foto'])) {
            unlink('uploads/alat/' . $alat['foto']);
        }

        if ($this->alatModel->delete($id)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Hapus Alat',
                'Menghapus alat: ' . $alat['nama_alat']
            );
            return redirect()->to('/alat')->with('success', 'Alat berhasil dihapus');
        }

        return redirect()->to('/alat')->with('error', 'Gagal menghapus alat');
    }

    public function detail($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $alat = $this->alatModel->getAlatWithKategori($id);
        if (!$alat) {
            return redirect()->to('/alat')->with('error', 'Alat tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Alat',
            'user' => $this->getUserData(),
            'alat' => $alat,
        ];

        return view('alat/detail', $data);
    }
}
