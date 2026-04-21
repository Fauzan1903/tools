<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AlatModel;
use App\Models\PeminjamanModel;
use App\Models\KategoriModel;

class Dashboard extends BaseController
{
    protected $userModel;
    protected $alatModel;
    protected $peminjamanModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->alatModel = new AlatModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $role = $this->session->get('role');
        $userId = $this->session->get('user_id');

        $data = [
            'title' => 'Dashboard',
            'user' => $this->getUserData(),
        ];

        if ($role === 'admin' || $role === 'petugas') {
            // Stats untuk Admin/Petugas
            $data['total_alat'] = $this->alatModel->countAll();
            $data['total_tersedia'] = $this->alatModel->getTotalTersedia();
            $data['total_dipinjam'] = $this->alatModel->getTotalAlat() - $this->alatModel->getTotalTersedia();
            $data['total_user'] = $this->userModel->countByRole('user');
            $data['pending_count'] = $this->peminjamanModel->getPendingCount();
            $data['overdue_loans'] = $this->peminjamanModel->getOverdueLoans();
            $data['recent_peminjaman'] = $this->peminjamanModel->getRecentPeminjaman(10);
            $data['monthly_stats'] = $this->peminjamanModel->getMonthlyStats();
            $data['kategori_stats'] = $this->kategoriModel->getKategoriWithCount();
        } else {
            // Stats untuk User biasa
            $data['my_peminjaman'] = $this->peminjamanModel->getPeminjamanByUser($userId);
            $data['pending_count'] = $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->countAllResults();
            $data['dipinjam_count'] = $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->countAllResults();
            $data['available_alat'] = $this->alatModel->getAvailableAlat();
        }

        return view('dashboard/index', $data);
    }
}
