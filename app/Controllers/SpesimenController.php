<?php

namespace App\Controllers;

use App\Models\SpesimenModel;

class SpesimenController extends BaseController
{
    protected $spesimenModel;

    public function __construct()
    {
        $this->spesimenModel = new SpesimenModel();
    }

    // load halaman jenis uji
    public function index()
    {
        $data = $this->spesimenModel->findAll();
        return view('pages/jenis-uji', ['data' => $data]);
    }

    // Method untuk mengambil data spesimen dalam format JSON
    public function getData()
    {
        $data = $this->spesimenModel->findAll();
        return $this->response->setJSON($data);  // Mengembalikan data sebagai JSON
    }

    // tambah spesimen
    public function store()
    {
        $id_spesimen = $this->request->getPost('id_spesimen');
        $data = [
            'nama_spesimen' => $this->request->getPost('nama_spesimen'),
            'harga_spesimen_umum' => $this->request->getPost('harga_spesimen_umum'),
            'harga_spesimen_mahasiswa' => $this->request->getPost('harga_spesimen_mahasiswa'),
            'satuan' => $this->request->getPost('satuan'),
            'status_spesimen' => $this->request->getPost('status_spesimen'),
        ];

        if ($id_spesimen) {
            // Jika ID ada, lakukan update
            $this->spesimenModel->update($id_spesimen, $data);
        } else {
            // Jika ID tidak ada, lakukan insert
            $this->spesimenModel->insert($data);
        }

        return $this->response->setJSON(['status' => 'success']);
    }


    // edit spesimen
    public function edit($id)
    {
        $data = $this->spesimenModel->find($id);
        return $this->response->setJSON($data);
    }

    // update data spesimen
    public function update($id)
    {
        $data = [
            'nama_spesimen' => $this->request->getPost('nama_spesimen'),
            'harga_spesimen_umum' => $this->request->getPost('harga_spesimen_umum'),
            'harga_spesimen_mahasiswa' => $this->request->getPost('harga_spesimen_mahasiswa'),
            'satuan' => $this->request->getPost('satuan'),
            'status_spesimen' => $this->request->getPost('status_spesimen'),
        ];
        $this->spesimenModel->update($id, $data);
        return $this->response->setJSON(['status' => 'success']);
    }

    // delete spesimen
    public function delete($id)
    {
        $this->spesimenModel->delete($id);
        return $this->response->setJSON(['status' => 'success']);
    }
}
