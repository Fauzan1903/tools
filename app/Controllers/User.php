<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class User extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Manajemen User',
            'user' => $this->getUserData(),
            'users' => $this->userModel->findAll(),
        ];

        return view('user/index', $data);
    }

    public function create()
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Tambah User',
            'user' => $this->getUserData(),
        ];

        return view('user/create', $data);
    }

    public function store()
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'status' => $this->request->getPost('status') ?? 'active',
        ];

        if ($this->userModel->insert($data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Tambah User',
                'Menambahkan user: ' . $data['nama'] . ' (' . $data['role'] . ')'
            );
            return redirect()->to('/user')->with('success', 'User berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
    }

    public function edit($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $userData = $this->userModel->find($id);
        if (!$userData) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $this->getUserData(),
            'userData' => $userData,
        ];

        return view('user/edit', $data);
    }

    public function update($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'status' => $this->request->getPost('status') ?? 'active',
        ];

        // Update password jika diisi
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Edit User',
                'Mengubah data user: ' . $data['nama']
            );
            return redirect()->to('/user')->with('success', 'User berhasil diperbarui');
        }

        return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
    }

    public function delete($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        // Tidak bisa hapus diri sendiri
        if ($id == $this->session->get('user_id')) {
            return redirect()->to('/user')->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $userData = $this->userModel->find($id);
        if (!$userData) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        if ($this->userModel->delete($id)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Hapus User',
                'Menghapus user: ' . $userData['nama']
            );
            return redirect()->to('/user')->with('success', 'User berhasil dihapus');
        }

        return redirect()->to('/user')->with('error', 'Gagal menghapus user');
    }

    public function toggleStatus($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $userData = $this->userModel->find($id);
        if (!$userData) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        $newStatus = ($userData['status'] === 'active') ? 'inactive' : 'active';
        $this->userModel->update($id, ['status' => $newStatus]);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        $this->logModel->addLog(
            $this->session->get('user_id'),
            'Toggle Status User',
            'Mengubah status user ' . $userData['nama'] . ' menjadi ' . $statusText
        );

        return redirect()->to('/user')->with('success', 'Status user berhasil ' . $statusText);
    }
}
