<?php

namespace App\Models;

use CodeIgniter\Model;

class SpesimenModel extends Model
{
    protected $table = 'spesimen';
    protected $primaryKey = 'id_spesimen';
    protected $allowedFields = ['nama_spesimen', 'harga_spesimen_umum', 'harga_spesimen_mahasiswa', 'satuan', 'status_spesimen'];
    protected $useTimestamps = false;

    // Method untuk mendapatkan spesimen dengan status aktif
    public function getSpesimenAktif()
    {
        // Mengambil spesimen dengan status_spesimen = 'aktif'
        return $this->where('status_spesimen', 'aktif')->findAll();
    }

    public function getProducts()
    {
        return $this->findAll(); // Mengambil semua data dari tabel
    }
}
