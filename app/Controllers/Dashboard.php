<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();

        // Memeriksa apakah user sudah login
        if (!$session->get('is_logged_in')) {
            return redirect()->to('dashboard');
        }

        // Menampilkan halaman dashboard jika sudah login
        return view('dashboard');
    }
}
