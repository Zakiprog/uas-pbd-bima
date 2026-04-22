<?php

namespace App\Controllers;

use App\Models\SpesimenModel;
use App\Models\TransaksiSpesimenSementaraModel;
use App\Models\TransaksiSpesimenModel;

class TransactionController extends BaseController
{
    protected $spesimenModel;
    protected $transaksiSpesimenSementaraModel;
    protected $transaksiSpesimenModel;

    public function __construct()
    {
        $this->spesimenModel = new SpesimenModel();
        $this->transaksiSpesimenSementaraModel = new TransaksiSpesimenSementaraModel();
        $this->transaksiSpesimenModel = new TransaksiSpesimenModel();
    }

    // load data halaman transaksi-umum
    public function transaksiUmum()
    {
        $data = [
            'data' => $this->transaksiSpesimenSementaraModel->where('status_user', 'Umum')->findAll(),
            'spesimen' => $this->spesimenModel->findAll()
        ];

        // Jika data kosong, kirim pesan bahwa tidak ada data
        if (empty($data['data'])) {
            $data['message'] = 'Data tidak ditemukan';
        } else {
            $data['message'] = '';  // Tidak ada pesan error
        }

        return view('pages/transaksi-umum', $data); // Pastikan path sesuai dengan folder dan nama file view
    }


    // load tabel data spesimen di option
    public function getSpesimenData()
    {
        $spesimen = $this->spesimenModel->findAll();
        return $this->response->setJSON($spesimen);
    }

    // load data tabel data transaksi
    public function getDataTransaksi()
    {
        $id_pengguna = session()->get('id');
        $data = ['success' => true, 'data' => []]; // Set success true walaupun data kosong

        // Ambil data transaksi sementara berdasarkan pengguna
        $transaksi = $this->transaksiSpesimenSementaraModel->getTransaksiSementara($id_pengguna);

        if ($transaksi) {
            foreach ($transaksi as $item) {
                $data['data'][] = [
                    'id_transaksi_spesimen' => $item['id_transaksi_spesimen'],
                    'nama_spesimen' => $item['nama_spesimen'],
                    'jumlah_spesimen' => $item['jumlah_spesimen'],
                    'harga' => number_format($item['harga'], 0, ',', '.'),
                    'total_biaya' => number_format($item['total_biaya'], 0, ',', '.'),
                    'status_user' => $item['status_user']
                ];
            }
        }

        return $this->response->setJSON($data);
    }


    // mendapatkan harga sesuai dengan status
    private function getHargaByStatus($id_spesimen, $status_user)
    {
        $spesimen = $this->spesimenModel->find($id_spesimen);
        if (!$spesimen) {
            return 0;
        }

        // Menentukan harga berdasarkan status pengguna
        return $status_user == 'Mahasiswa' ? $spesimen['harga_spesimen_mahasiswa'] : $spesimen['harga_spesimen_umum'];
    }

    // tambah spesimen
    public function tambahSpesimen()
    {
        $id_pengguna = session()->get('id');
        if (!$id_pengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengguna belum login.']);
        }

        $id_spesimen = $this->request->getPost('id_spesimen');
        $jumlah = $this->request->getPost('jumlah');
        $status_user = 'Umum';  // Status pengguna adalah mahasiswa

        // Validasi dan proses penyimpanan data
        if (!$id_spesimen || !$jumlah || $jumlah <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap atau jumlah tidak valid.']);
        }

        $spesimen = $this->spesimenModel->find($id_spesimen);
        if (!$spesimen) {
            return $this->response->setJSON(['success' => false, 'message' => 'Spesimen tidak ditemukan.']);
        }

        // Mengambil harga berdasarkan status pengguna (Mahasiswa)
        $harga = $this->getHargaByStatus($id_spesimen, $status_user);
        $total_biaya = $harga * $jumlah;

        // Menyimpan data transaksi sementara
        $data = [
            'id_spesimen' => $id_spesimen,
            'nama_spesimen' => $spesimen['nama_spesimen'],
            'harga' => $harga,  // Harga yang sudah disesuaikan untuk mahasiswa
            'jumlah_spesimen' => $jumlah,
            'total_biaya' => $total_biaya,
            'id_pengguna' => $id_pengguna,
            'status_user' => 'Umum'  // Status pengguna adalah Mahasiswa
        ];

        if ($this->transaksiSpesimenSementaraModel->save($data)) {
            // Ambil data transaksi terbaru setelah disimpan
            $newData = [
                'id_transaksi_spesimen' => $this->transaksiSpesimenSementaraModel->getInsertID(),
                'nama_spesimen' => $spesimen['nama_spesimen'],
                'jumlah_spesimen' => $jumlah,  // Mengirimkan jumlah sebagai integer
                'harga' => $harga,  // Mengirimkan harga untuk mahasiswa
                'total_biaya' => $total_biaya,  // Mengirimkan total biaya untuk mahasiswa
                'status_user' => 'Umum'
            ];

            return $this->response->setJSON(['success' => true, 'data' => $newData]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan data transaksi.']);
    }


    // hapus data transaksi
    public function hapusSpesimen($id_transaksi_spesimen)
    {
        if ($this->transaksiSpesimenSementaraModel->delete($id_transaksi_spesimen)) {
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false]);
    }
}
