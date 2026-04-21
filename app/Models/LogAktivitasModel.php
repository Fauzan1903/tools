<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'aktivitas', 'detail', 'ip_address'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;


    public function addLog($userId, $aktivitas, $detail = null)
    {
        return $this->insert([
            'user_id'    => (int) $userId, // Paksa menjadi integer (0 jika null)
            'aktivitas'  => (string) $aktivitas,
            'detail'     => (string) $detail,
            'ip_address' => \Config\Services::request()->getIPAddress(),
        ]);
    }

    public function getLogsWithUser($limit = 50)
    {
        return $this->select('log_aktivitas.*, users.nama as nama_user')
            ->join('users', 'users.id = log_aktivitas.user_id', 'left')
            ->orderBy('log_aktivitas.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getLogsByUser($userId, $limit = 20)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
