<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class RegisterController extends Controller
{
    public function register()
    {
        return view('pages/register');
    }

    public function registerSave()
    {
        // Ambil data dari form
        $data = [
            'nama_user'     => $this->request->getPost('nama_user'),
            'username'      => $this->request->getPost('username'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'level_pengguna' => $this->request->getPost('level_pengguna'), // default level, bisa disesuaikan
            'status_user'   => 'Aktif',
        ];

        // Simpan data user ke database
        $userModel = new UserModel();
        $userModel->save($data);

        // Redirect atau tampilkan success
        return redirect()->to('/')->with('success', 'Registrasi berhasil, silakan login!');
    }
}
