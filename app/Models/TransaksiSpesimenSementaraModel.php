<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiSpesimenSementaraModel extends Model
{
    protected $table = 'transaksi_spesimen_sementara';
    protected $primaryKey = 'id_transaksi_spesimen';
    protected $allowedFields = ['id_spesimen', 'harga', 'jumlah_spesimen', 'total_biaya', 'id_pengguna', 'nama_spesimen', 'status_user'];
    protected $useTimestamps = false;

    public function getTransaksiSementara($id_pengguna)
    {
        return $this->select('transaksi_spesimen_sementara.*, spesimen.nama_spesimen')
            ->join('spesimen', 'spesimen.id_spesimen = transaksi_spesimen_sementara.id_spesimen')
            ->where('transaksi_spesimen_sementara.id_pengguna', $id_pengguna)
            ->findAll();
    }

}