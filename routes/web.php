<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);

Route::controller(AdminController::class)->group(function () {
    Route::get('admin', 'index');
    Route::get('admin/kategori', 'kategori');
    Route::get('admin/tambahkategori', 'tambahkategori');
    Route::post('admin/simpankategori', 'simpankategori');
    Route::get('admin/ubahkategori/{id}', 'ubahkategori');
    Route::post('admin/updatekategori/{id}', 'updatekategori');
    Route::get('admin/hapuskategori/{id}', 'hapuskategori');

    Route::get('admin/produk', 'produk');
    Route::get('admin/tambahproduk', 'tambahproduk');
    Route::post('admin/simpanproduk', 'simpanproduk');
    Route::get('admin/ubahproduk/{id}', 'ubahproduk');
    Route::post('admin/updateproduk/{id}', 'updateproduk');
    Route::get('admin/hapusproduk/{id}', 'hapusproduk');

    Route::get('admin/logout', 'logout');

    Route::get('admin/pembelian', 'pembelian');
    Route::get('admin/pembeliantambah', 'pembeliantambah');
    Route::post('admin/pembeliantambah', 'pembeliantambahsimpan');

    // hapus pembelian
    Route::get('admin/pembelianhapus/{id}', 'pembelianhapus');
    Route::get('admin/pembayaran/{id}', 'pembayaran');
    Route::post('admin/simpanpembayaran/{id}', 'simpanpembayaran');

    Route::get('admin/subkategoridaftar', 'subkategoridaftar');
    Route::get('admin/subkategoritambah', 'subkategoritambah');
    Route::post('admin/subkategoritambahsimpan', 'subkategoritambahsimpan');
    Route::get('admin/subkategoriedit/{id}', 'subkategoriedit');
    Route::post('admin/subkategorieditsimpan/{id}', 'subkategorieditsimpan');
    Route::get('admin/subkategorihapus/{id}', 'subkategorihapus');
    Route::get('admin/mejadaftar', 'mejadaftar');
    Route::get('admin/mejatambah', 'mejatambah');
    Route::post('admin/mejatambahsimpan', 'mejatambahsimpan');
    Route::get('admin/mejaedit/{id}', 'mejaedit');
    Route::post('admin/mejaeditsimpan/{id}', 'mejaeditsimpan');
    Route::get('admin/mejahapus/{id}', 'mejahapus');

    // Route untuk laporan keuangan
    Route::get('admin/financial', 'financial')->name('admin.financial'); // Pastikan ini ada dan diberi nama
});

Route::controller(HomeController::class)->group(function () {
    Route::get('home', 'index');
    Route::get('home/produk', 'produk');
    Route::get('home/kategori/{id}', 'kategori');
    Route::get('home/produkdetail/{id}', 'produkdetail');
    Route::get('home/meja', 'meja');
    Route::post('home/cekmeja', 'cekmeja');
    Route::get('home/mejadetail/{id}', 'mejadetail');

    Route::get('home/login', 'login');
    Route::post('home/dologin', 'dologin');

    Route::get('home/keranjang', 'keranjang');
    Route::get('home/hapuskeranjang/{id}', 'hapuskeranjang');
    Route::get('home/hapuskeranjangmeja', 'hapuskeranjangmeja');
    Route::get('home/ubahstatusmidtransinternal/{id}/{status}', 'ubahstatusmidtransinternal');
    Route::get('home/checkout', 'checkout');
    Route::post('home/docheckout', 'docheckout');
    Route::get('home/riwayat', 'riwayat');
    Route::get('home/setmeja', 'setMeja');
    Route::get('home/logout', 'logout');

    Route::post('home/setnohp', 'setNoHp');

    Route::post('home/pesan', 'pesan');
    Route::post('home/pesanmeja', 'pesanmeja');
    Route::get('home/transaksidetail/{id}', 'transaksidetail');
    Route::get('home/notacetak/{id}', 'notacetak');
    Route::post('home/pembayaransimpan', 'pembayaransimpan');
    Route::post('home/selesai', 'selesai');
    Route::post('home/updatekeranjang', 'updatekeranjang');
    Route::post('home/hapuskeranjang', 'hapuskeranjang');
    Route::get('home/faq', 'faq');
    Route::get('home/tentang', 'tentang');
    Route::get('home/kontak', 'kontak');
});

Route::get('ubahstatusmidtransinternal/{id}/{status}', [HomeController::class, 'ubahstatusmidtransinternal']);