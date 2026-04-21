<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'kode_peminjaman',
        'user_id',
        'alat_id',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'keperluan',
        'status',
        'approved_by',
        'approved_at',
        'catatan_approval',
        'catatan_pengembalian',
        'kondisi_saat_kembali'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'alat_id' => 'required|integer',
        'jumlah_pinjam' => 'required|integer|greater_than[0]',
        'tanggal_pinjam' => 'required|valid_date',
        'tanggal_kembali_rencana' => 'required|valid_date',
    ];

    public function getPeminjamanWithDetails($id = null)
    {
        $builder = $this->select('peminjaman.*, alat.nama_alat, alat.kode_alat, 
                                  users.nama as nama_peminjam,
                                  approver.nama as nama_approver')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->join('users as approver', 'approver.id = peminjaman.approved_by', 'left');

        if ($id !== null) {
            return $builder->where('peminjaman.id', $id)->first();
        }

        return $builder->orderBy('peminjaman.created_at', 'DESC')->findAll();
    }

    public function getPeminjamanByUser($userId)
    {
        return $this->select('peminjaman.*, alat.nama_alat, alat.kode_alat')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->where('peminjaman.user_id', $userId)
            ->orderBy('peminjaman.created_at', 'DESC')
            ->findAll();
    }

    public function getPeminjamanByStatus($status)
    {
        return $this->select('peminjaman.*, alat.nama_alat, alat.kode_alat, 
                              users.nama as nama_peminjam')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->where('peminjaman.status', $status)
            ->orderBy('peminjaman.created_at', 'DESC')
            ->findAll();
    }

    public function getPendingCount()
    {
        return $this->where('peminjaman.status', 'pending')->countAllResults();
    }

    public function getOverdueLoans()
    {
        return $this->select('peminjaman.*, alat.nama_alat, users.nama as nama_peminjam')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->where('peminjaman.status', 'dipinjam')
            ->where('peminjaman.tanggal_kembali_rencana <', date('Y-m-d'))
            ->findAll();
    }

    public function generateKodePeminjaman()
    {
        $prefix = 'PJM-' . date('Ymd') . '-';
        $lastPeminjaman = $this->like('kode_peminjaman', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $lastNumber = $lastPeminjaman ? intval(substr($lastPeminjaman['kode_peminjaman'], -3)) : 0;
        return $prefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    public function countByStatus($status)
    {
        return $this->where('peminjaman.status', $status)->countAllResults();
    }

    public function getMonthlyStats($year = null, $month = null)
    {
        $year = $year ?? date('Y');
        $month = $month ?? date('m');

        return $this->select('status, COUNT(*) as total')
            ->where('YEAR(created_at)', $year)
            ->where('MONTH(created_at)', $month)
            ->groupBy('status')
            ->findAll();
    }

    public function getRecentPeminjaman($limit = 5)
    {
        return $this->select('peminjaman.*, alat.nama_alat, users.nama as nama_peminjam')
            ->join('alat', 'alat.id = peminjaman.alat_id', 'left')
            ->join('users', 'users.id = peminjaman.user_id', 'left')
            ->orderBy('peminjaman.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
