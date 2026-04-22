<?php

namespace App\Controllers;

use App\Models\NotaModel;
use App\Models\SpesimenModel;
use App\Models\TransaksiSpesimenModel;
use App\Models\TransaksiSpesimenSementaraModel;

class NotaController extends BaseController
{
    protected $notaModel;
    protected $transaksiModel;
    protected $sementaraModel;
    protected $spesimenModel;

    public function __construct()
    {
        $this->notaModel = new NotaModel();
        $this->transaksiModel = new TransaksiSpesimenModel();
        $this->sementaraModel = new TransaksiSpesimenSementaraModel();
        $this->spesimenModel = new SpesimenModel();
    }

    // Method untuk menampilkan halaman nota_pengujian
    public function index()
    {
        $data['transaksi'] = $this->notaModel->findAll(); // Dapatkan semua transaksi
        return view('pages/nota-pengujian', $data); // Kirim data ke view nota-pengujian
    }

    // Method untuk mendapatkan data transaksi secara dinamis via AJAX
    public function getTransaksiData()
    {
        $transaksiData = $this->notaModel->findAll(); // Dapatkan data transaksi

        return $this->response->setJSON($transaksiData); // Kembalikan data dalam format JSON
    }

    // Method untuk menyimpan nota dan memindahkan data transaksi
    public function save()
    {
        $id_pengguna = session()->get('id');
        if (!$id_pengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengguna belum login.']);
        }

        $notaModel = new NotaModel();
        $transaksiModel = new TransaksiSpesimenModel();
        $sementaraModel = new TransaksiSpesimenSementaraModel();

        // Ambil nilai counter terakhir dari tabel nota
        $lastNota = $notaModel->orderBy('id_nota', 'DESC')->first();
        $counter = $lastNota ? $lastNota['id_nota'] + 1 : 1;

        // Format angka urut dengan leading zero
        $formattedCounter = str_pad($counter, 5, '0', STR_PAD_LEFT);

        // Generate nomor nota
        $noNota = 'INV-' . $formattedCounter . '.' . date('dmY');

        // Ambil data dari request
        $status_user = $this->request->getPost('status_user');
        $nama_penerima = $this->request->getPost('nama_penerima');
        $tanggal_nota = $this->request->getPost('tanggal_nota');

        // Data untuk disimpan ke tabel nota
        $notaId = $notaModel->insert([
            'no_nota' => $counter,
            'nota' => $noNota,
            'tanggal_nota' => $tanggal_nota,
            'nama_penerima' => $nama_penerima,
            'status_user' => $status_user // Masukkan status_user
        ]);

        // Ambil data transaksi sementara
        $transaksiSementara = $sementaraModel->findAll();

        foreach ($transaksiSementara as $item) {
            // Proses data transaksi dan masukkan ke transaksi_spesimen
            $transaksiModel->insert([
                'nota' => $noNota,
                'no_notanya' => $notaId,
                'id_spesimen' => $item['id_spesimen'],
                'harga' => $item['harga'],
                'nama_spesimen' => $item['nama_spesimen'],
                'jumlah_spesimen' => $item['jumlah_spesimen'],
                'total_biaya' => $item['total_biaya'],
                'status_user' => $status_user,  // Gunakan status_user yang sama
                'id_pengguna' => $id_pengguna // Tentukan id_pengguna jika perlu
            ]);
        }

        // Hapus data dari tabel transaksi_spesimen_sementara setelah dipindahkan
        $sementaraModel->truncate();

        // Return response JSON
        return $this->response->setJSON(['success' => true, 'nota' => $noNota]);
    }

    public function hapusNota($id)
    {
        if ($this->notaModel->delete($id)) {
            return $this->response->setJSON(['status' => 'success']);
        }
        return $this->response->setJSON(['status' => 'error']);
    }



    // load data customer
    public function getNotaData($id_nota)
    {
        $model = new NotaModel();

        // Ambil data nota berdasarkan ID
        $notaData = $model->find($id_nota);

        // Cek jika data ada
        if ($notaData) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $notaData
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data not found'
            ]);
        }
    }


    public function updateNotaData()
    {
        try {
            // Ambil data dari POST
            $id_nota = $this->request->getPost('id_nota');
            $data = [];

            $nota = $this->request->getPost('nota');
            $tanggal_nota = $this->request->getPost('tanggal_nota');
            $nama_penerima = $this->request->getPost('nama_penerima');

            if (!empty($nota)) {
                $data['nota'] = $nota;
            }
            if (!empty($tanggal_nota)) {
                $data['tanggal_nota'] = $tanggal_nota;
            }
            if (!empty($nama_penerima)) {
                $data['nama_penerima'] = $nama_penerima;
            }

            // Validasi ID Nota
            if (!$id_nota || empty($data)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'ID Nota tidak valid atau tidak ada data untuk diubah.']);
            }

            // Load model
            $model = $this->notaModel;

            // Cek ID di database
            if (!$model->find($id_nota)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
            }

            // Update data dengan WHERE
            $model->where('id_nota', $id_nota)->set($data)->update();

            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }


    public function getSpesimenHarga()
    {
        // Ambil data spesimen dari model
        $spesimen = $this->spesimenModel->findAll();

        // Kirimkan data dalam format JSON
        return $this->response->setJSON($spesimen);
    }


    // load data transaksi spesimen dengan join tabel spesimen
    public function getSpesimenByNota($nota)
    {
        log_message('debug', 'Parameter nota: ' . $nota);

        try {
            $model = new TransaksiSpesimenModel();
            $data = $model->select('transaksi_spesimen.*, spesimen.nama_spesimen, nota.status_user')
                ->join('spesimen', 'spesimen.id_spesimen = transaksi_spesimen.id_spesimen', 'left')
                ->join('nota', 'nota.nota = transaksi_spesimen.nota', 'left')
                ->where('transaksi_spesimen.nota', $nota)
                ->findAll();

            // Debug hasil query
            log_message('debug', 'Query Result: ' . print_r($data, true));

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ]);
        }
    }



    public function tambahSpesimen()
    {
        $nota = $this->request->getPost('nota'); // Ambil nomor nota dari request
        $id_spesimen = $this->request->getPost('id_spesimen');
        $jumlah = $this->request->getPost('jumlah');

        // Validasi input
        if (!$nota || !$id_spesimen || !$jumlah || $jumlah <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap atau jumlah tidak valid.']);
        }

        // Ambil status_user dari tabel nota berdasarkan nomor nota
        $notaData = $this->notaModel->where('nota', $nota)->first();
        if (!$notaData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nota tidak ditemukan.']);
        }
        
        $no_nota = $notaData['no_nota'];

        $status_user = $notaData['status_user'];

        // Ambil data spesimen
        $spesimen = $this->spesimenModel->find($id_spesimen);
        if (!$spesimen) {
            return $this->response->setJSON(['success' => false, 'message' => 'Spesimen tidak ditemukan.']);
        }

        // Tentukan harga berdasarkan status_user
        $harga = ($status_user === 'Mahasiswa') ? $spesimen['harga_spesimen_mahasiswa'] : $spesimen['harga_spesimen_umum'];
        $total_biaya = $harga * $jumlah;

        // Data yang akan disimpan
        $data = [
            'nota' => $nota,
            'no_notanya' => $no_nota,
            'id_spesimen' => $id_spesimen,
            'nama_spesimen' => $spesimen['nama_spesimen'],
            'harga' => $harga,
            'jumlah_spesimen' => $jumlah,
            'total_biaya' => $total_biaya,
            'id_pengguna' => session()->get('id')
        ];

        // Simpan data
        if ($this->transaksiModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil ditambahkan.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan data transaksi.']);
    }


    public function deleteSpesimen($id)
    {
        $transaksiModel = new TransaksiSpesimenModel();

        // Cari data berdasarkan ID
        $transaksi = $transaksiModel->find($id);
        if (!$transaksi) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan.']);
        }

        // Hapus data
        if ($transaksiModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus data.']);
        }
    }


    public function showInvoice($id_nota)
    {
        // Ambil data nota berdasarkan id_nota
        $nota = $this->notaModel->find($id_nota);

        // Validasi: jika nota tidak ditemukan
        if (!$nota) {
            return redirect()->to('nota_pengujian')->with('error', 'Nota tidak ditemukan.');
        }

        // Ambil data transaksi spesimen dan join ke tabel spesimen untuk mendapatkan nama_spesimen
        $transaksiSpesimen = $this->transaksiModel
            ->select('transaksi_spesimen.*, spesimen.nama_spesimen') // Ambil data transaksi dan kolom nama_spesimen
            ->join('spesimen', 'spesimen.id_spesimen = transaksi_spesimen.id_spesimen') // Join ke tabel spesimen
            ->where('nota', $nota['nota']) // Filter berdasarkan kolom "nota"
            ->findAll();

        // Kirim data ke view
        return view('pages/cetak-nota', [
            'nota' => $nota,                   // Data nota
            'transaksiSpesimen' => $transaksiSpesimen // Data transaksi spesimen yang sudah di-join
        ]);
    }
}
