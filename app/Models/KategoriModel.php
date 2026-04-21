<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['nama_kategori', 'deskripsi'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'nama_kategori' => 'required|min_length[2]|max_length[100]',
    ];

    protected $validationMessages = [
        'nama_kategori' => [
            'required' => 'Nama kategori harus diisi',
        ],
    ];

    public function getKategoriWithCount()
    {
        return $this->select('kategori.*, COUNT(alat.id) as jumlah_alat')
            ->join('alat', 'alat.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->findAll();
    }
}
