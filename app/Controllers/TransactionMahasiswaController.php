<?php

namespace App\Controllers;

use App\Models\SpesimenModel;
use App\Models\TransaksiSpesimenSementaraModel;
use App\Models\TransaksiSpesimenModel;

class TransactionMahasiswaController extends BaseController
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

    // Menampilkan halaman transaksi untuk mahasiswa
    public function transaksiMahasiswa()
    {
        // Ambil data transaksi sementara untuk status Mahasiswa
        $data = [
            'data' => $this->transaksiSpesimenSementaraModel->where('status_user', 'Mahasiswa')->findAll(),
            'spesimen' => $this->spesimenModel->findAll()
        ];

        // Jika data kosong, kirim pesan bahwa tidak ada data
        if (empty($data['data'])) {
            $data['message'] = 'Data transaksi mahasiswa tidak ditemukan';
        } else {
            $data['message'] = '';  // Tidak ada pesan error jika data ditemukan
        }

        // Kembalikan tampilan transaksi mahasiswa dengan data transaksi dan spesimen
        return view('pages/transaksi-mahasiswa', $data);  // Pastikan path view sudah benar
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


    // load tabel data spesimen di option
    public function getSpesimenData()
    {
        $spesimen = $this->spesimenModel->findAll();
        return $this->response->setJSON($spesimen);
    }

    // Menambahkan data transaksi mahasiswa
    public function tambahSpesimen()
    {
        $id_pengguna = session()->get('id');  // Ambil id pengguna dari session
        if (!$id_pengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengguna belum login.']);
        }

        // Ambil data dari form POST
        $id_spesimen = $this->request->getPost('id_spesimen');
        $jumlah = $this->request->getPost('jumlah');
        $status_user = 'Mahasiswa';  // Set status pengguna sebagai Mahasiswa

        // Validasi data input
        if (!$id_spesimen || !$jumlah || $jumlah <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap atau jumlah tidak valid.']);
        }

        // Ambil data spesimen berdasarkan id
        $spesimen = $this->spesimenModel->find($id_spesimen);
        if (!$spesimen) {
            return $this->response->setJSON(['success' => false, 'message' => 'Spesimen tidak ditemukan.']);
        }

        // Menghitung harga berdasarkan status mahasiswa
        $harga = $this->getHargaByStatus($id_spesimen, $status_user);
        $total_biaya = $harga * $jumlah;

        // Menyimpan transaksi sementara
        $data = [
            'id_spesimen' => $id_spesimen,
            'nama_spesimen' => $spesimen['nama_spesimen'],
            'harga' => $harga,
            'jumlah_spesimen' => $jumlah,
            'total_biaya' => $total_biaya,
            'id_pengguna' => $id_pengguna,
            'status_user' => 'Mahasiswa'
        ];

        // Simpan transaksi sementara
        if ($this->transaksiSpesimenSementaraModel->save($data)) {
            // Ambil data transaksi terbaru setelah disimpan
            $newData = [
                'id_transaksi_spesimen' => $this->transaksiSpesimenSementaraModel->getInsertID(),
                'nama_spesimen' => $spesimen['nama_spesimen'],
                'jumlah_spesimen' => $jumlah,
                'harga' => $harga,
                'total_biaya' => $total_biaya,
                'status_user' => 'Mahasiswa'
            ];

            return $this->response->setJSON(['success' => true, 'data' => $newData]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan data transaksi.']);
    }


    // Mengambil harga spesimen berdasarkan status pengguna (Mahasiswa atau Umum)
    private function getHargaByStatus($id_spesimen, $status_user)
    {
        $spesimen = $this->spesimenModel->find($id_spesimen);
        if (!$spesimen) {
            return 0;  // Jika spesimen tidak ditemukan, harga 0
        }

        // Mengambil harga sesuai dengan status pengguna (Mahasiswa)
        return $status_user == 'Mahasiswa' ? $spesimen['harga_spesimen_mahasiswa'] : $spesimen['harga_spesimen_umum'];
    }


    // Menghapus data transaksi sementara
    public function hapusSpesimen($id_transaksi_spesimen)
    {
        if ($this->transaksiSpesimenSementaraModel->delete($id_transaksi_spesimen)) {
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false]);
    }
}
