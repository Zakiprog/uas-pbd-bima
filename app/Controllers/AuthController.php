<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        // Jika pengguna sudah login, redirect ke halaman utama
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('pages/login');
    }

    public function authenticate()
    {
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->getUserByUsername($username);

        if ($user) {
            log_message('debug', 'Password di database: ' . $user['password']);
        }

        if ($user && password_verify($password, $user['password'])) {
            // Set session data jika login berhasil
            session()->set([
                'id' => $user['id_user'],
                'username' => $user['username'],
                'isLoggedIn' => true
            ]);
            return redirect()->to('/dashboard');
        } else {
            // Jika username atau password salah
            session()->setFlashdata('error', 'Username atau password salah');
            return redirect()->to('/');
        }
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
