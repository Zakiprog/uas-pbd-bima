<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function dashboard(): string
    {
        return view('pages/index');
    }
    public function jenisUji()
    {
        return view('pages/jenis-uji');
    }
    public function kepalaLab()
    {
        return view('pages/kepala-lab');
    }
    public function notaPengujian()
    {
        return view('pages/nota-pengujian');
    }
    public function login()
    {
        return view('pages/login');
    }
    public function register()
    {
        return view('pages/register');
    }
    public function transaksiUmum()
    {
        return view('pages/transaksi_umum');
    }
}
    