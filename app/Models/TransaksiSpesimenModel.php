<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiSpesimenModel extends Model
{
    protected $table = 'transaksi_spesimen';
    protected $primaryKey = 'id_transaksi_spesimen';
    protected $allowedFields = ['nota', 'no_notanya', 'id_spesimen', 'harga', 'jumlah_spesimen', 'total_biaya', 'id_pengguna', 'nama_spesimen'];
    protected $useTimestamps = false;
}
