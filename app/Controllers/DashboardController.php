<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        // Periksa apakah user sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/'); // Redirect ke halaman login
        }

        // Ambil level pengguna dari session
        $levelPengguna = session()->get('level_pengguna');

        // Pilih view sesuai dengan level pengguna
        if ($levelPengguna === 'Admin') {
            return view('dashboard-admin', ['nama_user' => session()->get('nama_user')]);
        } elseif ($levelPengguna === 'Mahasiswa') {
            return view('dashboard-mahasiswa', ['nama_user' => session()->get('nama_user')]);
        } elseif ($levelPengguna === 'Umum') {
            return view('dashboard-umum', ['nama_user' => session()->get('nama_user')]);
        } else {
            return redirect()->to('/')->with('error', 'Level pengguna tidak valid.');
        }
    }
}
