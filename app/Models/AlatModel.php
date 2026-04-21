<?php

namespace App\Models;

use CodeIgniter\Model;

class AlatModel extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'kode_alat',
        'nama_alat',
        'kategori_id',
        'deskripsi',
        'jumlah_total',
        'stok_tersedia',
        'kondisi',
        'lokasi',
        'foto'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'kode_alat' => 'required|is_unique[alat.kode_alat,id,{id}]',
        'nama_alat' => 'required|min_length[3]|max_length[100]',
        'kategori_id' => 'required|integer',
        'jumlah_total' => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'kode_alat' => [
            'required' => 'Kode alat harus diisi',
            'is_unique' => 'Kode alat sudah digunakan',
        ],
        'nama_alat' => [
            'required' => 'Nama alat harus diisi',
        ],
    ];

    public function getAlatWithKategori($id = null)
    {
        $builder = $this->select('alat.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = alat.kategori_id', 'left');

        if ($id !== null) {
            return $builder->where('alat.id', $id)->first();
        }

        return $builder->findAll();
    }

    public function getAvailableAlat()
    {
        return $this->select('alat.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = alat.kategori_id', 'left')
            ->where('stok_tersedia >', 0)
            ->findAll();
    }

    public function getAlatByKategori($kategoriId)
    {
        return $this->where('kategori_id', $kategoriId)->findAll();
    }

    public function updateStok($id, $jumlahPinjam, $action = 'pinjam')
    {
        $alat = $this->find($id);
        if (!$alat) return false;

        if ($action === 'pinjam') {
            $newTersedia = $alat['stok_tersedia'] - $jumlahPinjam;
        } else {
            $newTersedia = $alat['stok_tersedia'] + $jumlahPinjam;
        }

        return $this->update($id, ['stok_tersedia' => max(0, $newTersedia)]);
    }

    public function generateKodeAlat()
    {
        $lastAlat = $this->orderBy('id', 'DESC')->first();
        $lastNumber = $lastAlat ? intval(substr($lastAlat['kode_alat'], 4)) : 0;
        return 'ALT-' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    public function countByKondisi($kondisi)
    {
        return $this->where('kondisi', $kondisi)->countAllResults();
    }

    public function getTotalAlat()
    {
        return $this->selectSum('jumlah_total')->first()['jumlah_total'] ?? 0;
    }

    public function getTotalTersedia()
    {
        return $this->selectSum('stok_tersedia')->first()['stok_tersedia'] ?? 0;
    }
}
