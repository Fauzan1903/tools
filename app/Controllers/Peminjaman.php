<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\LogAktivitasModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $alatModel;
    protected $logModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel = new AlatModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $role = $this->session->get('role');
        $userId = $this->session->get('user_id');

        if ($role === 'admin' || $role === 'petugas') {
            $peminjaman = $this->peminjamanModel->getPeminjamanWithDetails();
        } else {
            $peminjaman = $this->peminjamanModel->getPeminjamanByUser($userId);
        }

        $data = [
            'title' => 'Data Peminjaman',
            'user' => $this->getUserData(),
            'peminjaman' => $peminjaman,
        ];

        return view('peminjaman/index', $data);
    }

    public function create()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Ajukan Peminjaman',
            'user' => $this->getUserData(),
            'alat' => $this->alatModel->getAvailableAlat(),
        ];

        return view('peminjaman/create', $data);
    }

    public function store()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $alatId = $this->request->getPost('alat_id');
        $jumlahPinjam = (int) $this->request->getPost('jumlah_pinjam');

        // Validasi ketersediaan alat
        $alat = $this->alatModel->find($alatId);
        if (!$alat || $alat['stok_tersedia'] < $jumlahPinjam) {
            return redirect()->back()->withInput()->with('error', 'Jumlah alat tidak mencukupi');
        }

        $data = [
            'kode_peminjaman' => $this->peminjamanModel->generateKodePeminjaman(),
            'user_id' => $this->session->get('user_id'),
            'alat_id' => $alatId,
            'jumlah_pinjam' => $jumlahPinjam,
            'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
            'tanggal_kembali_rencana' => $this->request->getPost('tanggal_kembali_rencana'),
            'keperluan' => $this->request->getPost('keperluan'),
            'status' => 'pending',
        ];

        if ($this->peminjamanModel->insert($data)) {
            $this->logModel->addLog(
                $this->session->get('user_id'),
                'Ajukan Peminjaman',
                'Mengajukan peminjaman alat: ' . $alat['nama_alat'] . ' (' . $data['kode_peminjaman'] . ')'
            );
            return redirect()->to('/peminjaman')->with('success', 'Pengajuan peminjaman berhasil. Menunggu persetujuan.');
        }

        return redirect()->back()->withInput()->with('errors', $this->peminjamanModel->errors());
    }

    public function pending()
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Peminjaman Menunggu Persetujuan',
            'user' => $this->getUserData(),
            'peminjaman' => $this->peminjamanModel->getPeminjamanByStatus('pending'),
        ];

        return view('peminjaman/pending', $data);
    }

    public function approve($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $peminjaman = $this->peminjamanModel->getPeminjamanWithDetails($id);
        if (!$peminjaman || $peminjaman['status'] !== 'pending') {
            return redirect()->to('/peminjaman/pending')->with('error', 'Data peminjaman tidak valid');
        }

        // Cek ketersediaan alat
        $alat = $this->alatModel->find($peminjaman['alat_id']);
        if ($alat['stok_tersedia'] < $peminjaman['jumlah_pinjam']) {
            return redirect()->to('/peminjaman/pending')->with('error', 'Stok alat tidak mencukupi');
        }

        // Update status peminjaman
        $this->peminjamanModel->update($id, [
            'status' => 'disetujui',
            'approved_by' => $this->session->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
            'catatan_approval' => $this->request->getPost('catatan'),
        ]);

        // Kurangi stok alat
        $this->alatModel->updateStok($peminjaman['alat_id'], $peminjaman['jumlah_pinjam'], 'pinjam');

        $this->logModel->addLog(
            $this->session->get('user_id'),
            'Setujui Peminjaman',
            'Menyetujui peminjaman: ' . $peminjaman['kode_peminjaman']
        );

        return redirect()->to('/peminjaman/pending')->with('success', 'Peminjaman berhasil disetujui');
    }

    public function reject($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman || $peminjaman['status'] !== 'pending') {
            return redirect()->to('/peminjaman/pending')->with('error', 'Data peminjaman tidak valid');
        }

        $this->peminjamanModel->update($id, [
            'status' => 'ditolak',
            'approved_by' => $this->session->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'),
            'catatan_approval' => $this->request->getPost('catatan'),
        ]);

        $this->logModel->addLog(
            $this->session->get('user_id'),
            'Tolak Peminjaman',
            'Menolak peminjaman: ' . $peminjaman['kode_peminjaman']
        );

        return redirect()->to('/peminjaman/pending')->with('success', 'Peminjaman ditolak');
    }

    public function handover($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman || $peminjaman['status'] !== 'disetujui') {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak valid');
        }

        $this->peminjamanModel->update($id, [
            'status' => 'dipinjam',
        ]);

        $this->logModel->addLog(
            $this->session->get('user_id'),
            'Serah Terima',
            'Menyerahkan alat untuk peminjaman: ' . $peminjaman['kode_peminjaman']
        );

        return redirect()->to('/peminjaman')->with('success', 'Alat berhasil diserahkan kepada peminjam');
    }

    public function return($id)
    {
        if (!$this->isLoggedIn() || !$this->hasRole(['admin', 'petugas'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman || !in_array($peminjaman['status'], ['dipinjam', 'terlambat'])) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak valid');
        }

        $kondisi = $this->request->getPost('kondisi_saat_kembali') ?? 'baik';

        $this->peminjamanModel->update($id, [
            'status' => 'dikembalikan',
            'tanggal_kembali_aktual' => date('Y-m-d'),
            'kondisi_saat_kembali' => $kondisi,
            'catatan_pengembalian' => $this->request->getPost('catatan'),
        ]);

        // Kembalikan stok alat
        $this->alatModel->updateStok($peminjaman['alat_id'], $peminjaman['jumlah_pinjam'], 'kembali');

        // Update kondisi alat jika ada kerusakan
        if ($kondisi !== 'baik') {
            $this->alatModel->update($peminjaman['alat_id'], ['kondisi' => $kondisi]);
        }

        $this->logModel->addLog(
            $this->session->get('user_id'),
            'Pengembalian Alat',
            'Menerima pengembalian untuk peminjaman: ' . $peminjaman['kode_peminjaman']
        );

        return redirect()->to('/peminjaman')->with('success', 'Alat berhasil dikembalikan');
    }

    public function detail($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $peminjaman = $this->peminjamanModel->getPeminjamanWithDetails($id);
        if (!$peminjaman) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak ditemukan');
        }

        // User biasa hanya bisa lihat peminjaman sendiri
        $role = $this->session->get('role');
        if ($role === 'user' && $peminjaman['user_id'] != $this->session->get('user_id')) {
            return redirect()->to('/peminjaman')->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Detail Peminjaman',
            'user' => $this->getUserData(),
            'peminjaman' => $peminjaman,
        ];

        return view('peminjaman/detail', $data);
    }
}
