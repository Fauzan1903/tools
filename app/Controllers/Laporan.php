<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Laporan extends BaseController
{
    protected $peminjamanModel;
    protected $alatModel;
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel = new AlatModel();
        $this->userModel = new UserModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Laporan',
            'user' => $this->getUserData(),
        ];

        return view('laporan/index', $data);
    }

    public function peminjaman()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $status = $this->request->getGet('status') ?? '';

        $builder = $this->peminjamanModel
            ->select('peminjaman.*, alat.nama_alat, alat.kode_alat, users.nama as nama_peminjam')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->where('DATE(peminjaman.created_at) >=', $startDate)
            ->where('DATE(peminjaman.created_at) <=', $endDate);

        if (!empty($status)) {
            $builder->where('peminjaman.status', $status);
        }

        $peminjaman = $builder->orderBy('peminjaman.created_at', 'DESC')->findAll();

        // Statistik
        $stats = [
            'total' => count($peminjaman),
            'pending' => count(array_filter($peminjaman, fn($p) => $p['status'] === 'pending')),
            'disetujui' => count(array_filter($peminjaman, fn($p) => $p['status'] === 'disetujui')),
            'dipinjam' => count(array_filter($peminjaman, fn($p) => $p['status'] === 'dipinjam')),
            'dikembalikan' => count(array_filter($peminjaman, fn($p) => $p['status'] === 'dikembalikan')),
            'ditolak' => count(array_filter($peminjaman, fn($p) => $p['status'] === 'ditolak')),
        ];

        $data = [
            'title' => 'Laporan Peminjaman',
            'user' => $this->getUserData(),
            'peminjaman' => $peminjaman,
            'stats' => $stats,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
            ],
        ];

        return view('laporan/peminjaman', $data);
    }

    public function alat()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $alat = $this->alatModel->getAlatWithKategori();

        // Statistik alat
        $stats = [
            'total_jenis' => count($alat),
            'total_unit' => array_sum(array_column($alat, 'jumlah_total')),
            'tersedia' => array_sum(array_column($alat, 'jumlah_tersedia')),
            'dipinjam' => array_sum(array_column($alat, 'jumlah_total')) - array_sum(array_column($alat, 'jumlah_tersedia')),
            'kondisi_baik' => count(array_filter($alat, fn($a) => $a['kondisi'] === 'baik')),
            'kondisi_rusak' => count(array_filter($alat, fn($a) => $a['kondisi'] !== 'baik')),
        ];

        $data = [
            'title' => 'Laporan Alat',
            'user' => $this->getUserData(),
            'alat' => $alat,
            'stats' => $stats,
        ];

        return view('laporan/alat', $data);
    }

    public function aktivitas()
    {
        if (!$this->isLoggedIn() || !$this->hasRole('admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');

        $logs = $this->logModel
            ->select('log_aktivitas.*, users.nama as nama_user')
            ->join('users', 'users.id = log_aktivitas.user_id', 'left')
            ->where('DATE(log_aktivitas.created_at) >=', $startDate)
            ->where('DATE(log_aktivitas.created_at) <=', $endDate)
            ->orderBy('log_aktivitas.created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Log Aktivitas',
            'user' => $this->getUserData(),
            'logs' => $logs,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];

        return view('laporan/aktivitas', $data);
    }

    public function exportPeminjaman()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');

        $peminjaman = $this->peminjamanModel
            ->select('peminjaman.*, alat.nama_alat, alat.kode_alat, users.nama as nama_peminjam, users.nim_nip')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->where('DATE(peminjaman.created_at) >=', $startDate)
            ->where('DATE(peminjaman.created_at) <=', $endDate)
            ->orderBy('peminjaman.created_at', 'DESC')
            ->findAll();

        // Generate CSV
        $filename = 'laporan_peminjaman_' . date('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Header CSV
        fputcsv($output, [
            'Kode Peminjaman', 'Nama Peminjam', 'NIM/NIP', 'Alat', 'Jumlah',
            'Tanggal Pinjam', 'Tanggal Rencana Kembali', 'Tanggal Kembali Aktual',
            'Status', 'Keperluan'
        ]);
        
        foreach ($peminjaman as $p) {
            fputcsv($output, [
                $p['kode_peminjaman'],
                $p['nama_peminjam'],
                $p['nim_nip'],
                $p['nama_alat'],
                $p['jumlah_pinjam'],
                $p['tanggal_pinjam'],
                $p['tanggal_kembali_rencana'],
                $p['tanggal_kembali_aktual'] ?? '-',
                $p['status'],
                $p['keperluan']
            ]);
        }
        
        fclose($output);
        exit;
    }
}
