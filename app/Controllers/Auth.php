<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Auth extends BaseController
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
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $this->userModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                if (!$user['status']) {
                    return redirect()->back()->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
                }

                $this->session->set([
                    'user_id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'logged_in' => true,
                ]);

                $this->logModel->addLog($user['id'], 'Login', 'Berhasil login ke sistem');

                return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
            }

            return redirect()->back()->with('error', 'Email atau password salah');
        }

        return view('auth/login');
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $data = [
                'nama' => $this->request->getPost('nama'),
                'email' => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'nim_nip' => $this->request->getPost('nim_nip'),
                'no_telepon' => $this->request->getPost('no_telepon'),
                'role' => 'user',
                'status' => 1,
            ];

            if ($this->userModel->insert($data)) {
                return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil! Silakan login.');
            }

            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        return view('auth/register');
    }

    public function logout()
    {
        $userId = $this->session->get('user_id');
        if ($userId) {
            $this->logModel->addLog($userId, 'Logout', 'Logout dari sistem');
        }

        $this->session->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah logout');
    }

    public function profile()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $userId = $this->session->get('user_id');
        $user = $this->userModel->find($userId);

        if ($this->request->getMethod() === 'POST') {
            $data = [
                'nama' => $this->request->getPost('nama'),
                'no_telepon' => $this->request->getPost('no_telepon'),
                'alamat' => $this->request->getPost('alamat'),
            ];

            // Handle password change
            $newPassword = $this->request->getPost('new_password');
            if (!empty($newPassword)) {
                $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            }

            // Handle foto upload
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $newName = $foto->getRandomName();
                $foto->move('uploads/users', $newName);
                $data['foto'] = $newName;
            }

            if ($this->userModel->update($userId, $data)) {
                $this->session->set('nama', $data['nama']);
                $this->logModel->addLog($userId, 'Update Profil', 'Mengubah data profil');
                return redirect()->back()->with('success', 'Profil berhasil diperbarui');
            }

            return redirect()->back()->with('error', 'Gagal memperbarui profil');
        }

        return view('auth/profile', ['user' => $user]);
    }
}
