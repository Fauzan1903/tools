<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\LogAktivitasModel;

class Kategori extends BaseController
{
    protected $kategoriModel;
    protected $logModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Manajemen Kategori',
            'user' => $this->getUserData(),
            'kategori' => $this->kategoriModel->getKategoriWithCount(),
        ];

        return view('kategori/index', $data);
    }

    public function create()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Tambah Kategori',
            'user' => $this->getUserData(),
        ];

        return view('kategori/create', $data);
    }

    public function store()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        if ($this->kategoriModel->insert($data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Tambah Kategori',
                'Menambahkan kategori: ' . $data['nama_kategori']
            );
            return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('errors', $this->kategoriModel->errors());
    }

    public function edit($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Kategori',
            'user' => $this->getUserData(),
            'kategori' => $kategori,
        ];

        return view('kategori/edit', $data);
    }

    public function update($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        if ($this->kategoriModel->update($id, $data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Edit Kategori',
                'Mengubah kategori: ' . $data['nama_kategori']
            );
            return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui');
        }

        return redirect()->back()->withInput()->with('errors', $this->kategoriModel->errors());
    }

    public function delete($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan');
        }

        if ($this->kategoriModel->delete($id)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Hapus Kategori',
                'Menghapus kategori: ' . $kategori['nama_kategori']
            );
            return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus');
        }

        return redirect()->to('/kategori')->with('error', 'Gagal menghapus kategori');
    }
}
