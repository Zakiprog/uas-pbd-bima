<?php
namespace App\Controllers;

use App\Models\KalabModel;

class KalabController extends BaseController
{
    protected $kalabModel;

    public function __construct()
    {
        $this->kalabModel = new KalabModel();
    }

    public function index()
    {
        // Ambil data dari model
        $data = $this->kalabModel->findAll();

        // Cek apakah data kosong
        if (empty($data)) {
            $data = [
                'data' => [],
                'message' => 'Data tidak ditemukan' // Pesan untuk ditampilkan jika data kosong
            ];
        } else {
            $data = [
                'data' => $data,
                'message' => '' // Tidak ada pesan jika data ada
            ];
        }

        return view('pages/kepala-lab', $data);
    }

    public function getData()
    {
        $data = $this->kalabModel->findAll();
        return $this->response->setJSON($data);
    }

    public function create()
    {
        return view('pages/tambah-kalab');
    }

    public function store()
    {
        // Validasi input
        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama_kalab' => 'required|min_length[3]',
            'nis' => 'required|numeric',
            'status' => 'required'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Simpan data ke database
        $data = [
            'nama_kalab' => $this->request->getPost('nama_kalab'),
            'nis' => $this->request->getPost('nis'),
            'status' => $this->request->getPost('status'),
        ];

        $this->kalabModel->save($data);

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id)
    {
        $data = $this->kalabModel->find($id);
        return $this->response->setJSON($data);
    }

    public function update($id)
    {
        $data = [
            'nama_kalab' => $this->request->getPost('nama_kalab'),
            'nis' => $this->request->getPost('nis'),
            'status' => $this->request->getPost('status'),
        ];
        $this->kalabModel->update($id, $data);
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->kalabModel->delete($id);
        return $this->response->setJSON(['status' => 'success']);
    }
}

