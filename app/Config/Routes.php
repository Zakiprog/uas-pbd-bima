<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// routes login dan register
$routes->get('/', 'AuthController::login');  // Menampilkan form login
$routes->post('authenticate', 'AuthController::authenticate');  // Proses login
$routes->get('logout', 'AuthController::logout');  // Proses logout
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth']);  // Halaman dashboard, hanya bisa diakses jika login
$routes->get('/register', 'RegisterController::register'); // Menampilkan form registrasi
$routes->post('/register', 'RegisterController::registerSave'); // Menyimpan data registrasi
// end

// spesimen routes
$routes->get('spesimen', 'SpesimenController::index',  ['filter' => 'auth']);
$routes->get('spesimen/data', 'SpesimenController::getData');
$routes->post('spesimen/store', 'SpesimenController::store');
$routes->post('spesimen/update/(:segment)', 'SpesimenController::update/$1');
$routes->post('spesimen/delete/(:segment)', 'SpesimenController::delete/$1');
// routes end


// routes untuk transaksi-umum
$routes->get('transaksi-umum', 'TransactionController::transaksiUmum', ['filter' => 'auth']);
$routes->get('transaction/getDataTransaksi', 'TransactionController::getDataTransaksi');
$routes->get('transaction/getSpesimenData', 'TransactionController::getSpesimenData');
$routes->post('transaction/tambahSpesimen', 'TransactionController::tambahSpesimen');
$routes->post('transaction/hapusSpesimen/(:segment)', 'TransactionController::hapusSpesimen/$1');
// end

// routes transaksi mahasiswa
$routes->get('transaksi-mahasiswa', 'TransactionMahasiswaController::transaksiMahasiswa', ['filter' => 'auth']);
$routes->get('transaction/getTransaksiDataMahasiswa', 'TransactionMahasiswaController::getDataTransaksi');
$routes->get('transaction/getSpesimenDataMahasiswa', 'TransactionMahasiswaController::getSpesimenData');
$routes->post('nota-mahasiswa', 'TransactionMahasiswaController::tambahSpesimen');
$routes->get('transaction/getTransaksiSementara', 'TransactionMahasiswaController::getTransaksiSementara');
$routes->post('transaction/hapusSpesimenMahasiswa/(:segment)', 'TransactionMahasiswaController::hapusSpesimen/$1');
// end

// routes kalab
$routes->get('kalab', 'KalabController::index', ['filter' => 'auth']);
$routes->get('kalab/getData', 'KalabController::getData');
$routes->get('kalab/edit/(:num)', 'KalabController::edit/$1');
$routes->post('kalab/update/(:num)', 'KalabController::update/$1');
$routes->post('kalab/delete/(:num)', 'KalabController::delete/$1');
// end

// save data customer ke nota-pengujian
$routes->get('nota_pengujian', 'NotaController::index', ['filter' => 'auth']);
$routes->get('nota/getTransaksiData', 'NotaController::getTransaksiData'); /* untuk meload data nota */
$routes->post('nota/save', 'NotaController::save');
$routes->post('hapusNota/(:num)', 'NotaController::hapusNota/$1');
// end

// edit nota routes
$routes->get('nota/getNotaData/(:num)', 'NotaController::getNotaData/$1'); /*load data customer*/
$routes->post('nota/updateNotaData', 'NotaController::updateNotaData'); /*update data customer di nota */
$routes->get('transaksi/getSpesimenByNota/(:any)', 'NotaController::getSpesimenByNota/$1'); /* load data customer di edit */
$routes->get('getSpesimenHarga', 'NotaController::getSpesimenHarga'); /* load option data spesimen */
$routes->post('transaksi/tambahSpesimen', 'NotaController::tambahSpesimen');/*tambah data transaksi di edit */
$routes->post('transaksi/deleteSpesimen/(:num)', 'NotaController::deleteSpesimen/$1');/* delete data transaksi di edit */
// end

// cetak routes
$routes->get('cetak-nota(:num)', 'NotaController::showInvoice/$1');
// end
