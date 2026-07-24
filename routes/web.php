<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontCtrl;
use App\Http\Controllers\LoginCtrl;
use App\Http\Controllers\DashboardCtrl;
use App\Http\Controllers\FotoCtrl;
use App\Http\Controllers\KategoriCtrl;
use App\Http\Controllers\PaketCtrl;
use App\Http\Controllers\Paket2Ctrl;
use App\Http\Controllers\PemesananCtrl;
use App\Http\Controllers\PelangganCtrl;
use App\Http\Controllers\SlideCtrl;
use App\Http\Controllers\ChatCtrl;
use App\Http\Controllers\AdminCtrl;

Route::get('/', [FrontCtrl::class, 'index'])->name('beranda');
Route::get('/galeri', [FrontCtrl::class, 'galeri'])->name('galeri');
Route::get('/tentang', [FrontCtrl::class, 'tentang'])->name('tentang');
Route::get('/kontak', [FrontCtrl::class, 'kontak'])->name('kontak');

Route::get('/order', [FrontCtrl::class, 'order'])->name('order');
Route::post('/order/simpan', [FrontCtrl::class, 'order_simpan'])->name('order.simpan');
Route::post('/order/bukti/{id}', [FrontCtrl::class, 'order_bukti'])->name('order.bukti');

Route::get('/login', [FrontCtrl::class, 'login'])->name('login');
Route::post('/login/proses', [FrontCtrl::class, 'login_proses'])->name('login.proses');
Route::post('/login/buat', [FrontCtrl::class, 'login_buat'])->name('login.buat');
Route::get('/logout', [FrontCtrl::class, 'logout'])->name('logout');

Route::get('/profil', [FrontCtrl::class, 'profil'])->name('profil');
Route::get('/profil/ubah', [FrontCtrl::class, 'profil_ubah'])->name('profil.ubah');
Route::post('/profil/ubah/proses', [FrontCtrl::class, 'profil_ubah_proses'])->name('profil.ubah.proses');

Route::get('/chat', [FrontCtrl::class, 'chat'])->name('chat');
Route::post('/chat/kirim', [FrontCtrl::class, 'chat_kirim'])->name('chat.kirim');
Route::get('/chat/hapus/{id}', [FrontCtrl::class, 'chat_hapus'])->name('chat.hapus');

Route::get('/admin', [LoginCtrl::class, 'index'])->name('admin');
Route::post('/admin/login', [LoginCtrl::class, 'login'])->name('admin.login');
Route::get('/admin/logout', [LoginCtrl::class, 'logout'])->name('admin.logout');

Route::group(['middleware' => 'auth'], function () {

Route::get('/admin/dashboard', [DashboardCtrl::class, 'index'])->name('admin.dashboard');
Route::get('/admin/ubah', [DashboardCtrl::class, 'ubah'])->name('admin.ubah');
Route::post('/admin/ubah/proses', [DashboardCtrl::class, 'proses'])->name('admin.ubah.proses');

// Foto
Route::get('/admin/foto', [FotoCtrl::class, 'index'])->name('admin.foto');
Route::post('/admin/foto/tambah', [FotoCtrl::class, 'tambah'])->name('admin.foto.tambah');
Route::post('/admin/foto/ubah/{id}', [FotoCtrl::class, 'ubah'])->name('admin.foto.ubah');
Route::get('/admin/foto/hapus/{id}', [FotoCtrl::class, 'hapus'])->name('admin.foto.hapus');

// Kategori
Route::get('/admin/kategori', [KategoriCtrl::class, 'index'])->name('admin.kategori');
Route::post('/admin/kategori/tambah', [KategoriCtrl::class, 'tambah'])->name('admin.kategori.tambah');
Route::post('/admin/kategori/ubah/{id}', [KategoriCtrl::class, 'ubah'])->name('admin.kategori.ubah');
Route::get('/admin/kategori/hapus/{id}', [KategoriCtrl::class, 'hapus'])->name('admin.kategori.hapus');

// Paket
Route::get('/admin/paket/data/{ktg}', [PaketCtrl::class, 'index'])->name('admin.paket');
Route::post('/admin/paket/tambah/{ktg}', [PaketCtrl::class, 'tambah'])->name('admin.paket.tambah');
Route::post('/admin/paket/ubah/{id}', [PaketCtrl::class, 'ubah'])->name('admin.paket.ubah');
Route::get('/admin/paket/hapus/{id}', [PaketCtrl::class, 'hapus'])->name('admin.paket.hapus');

// Paket2
Route::get('/admin/paket2', [Paket2Ctrl::class, 'index'])->name('admin.paket2');
Route::post('/admin/paket2/tambah', [Paket2Ctrl::class, 'tambah'])->name('admin.paket2.tambah');
Route::post('/admin/paket2/ubah/{id}', [Paket2Ctrl::class, 'ubah'])->name('admin.paket2.ubah');

// Pemesanan
Route::get('/admin/pemesanan', [PemesananCtrl::class, 'index'])->name('admin.pemesanan');
Route::post('/admin/pemesanan/ubah/{id}', [PemesananCtrl::class, 'ubah'])->name('admin.pemesanan.ubah');
Route::get('/admin/pemesanan/hapus/{id}', [PemesananCtrl::class, 'hapus'])->name('admin.pemesanan.hapus');

// Pelanggan
Route::get('/admin/pelanggan', [PelangganCtrl::class, 'index'])->name('admin.pelanggan');
Route::post('/admin/pelanggan/ubah/{id}', [PelangganCtrl::class, 'ubah'])->name('admin.pelanggan.ubah');
Route::get('/admin/pelanggan/hapus/{id}', [PelangganCtrl::class, 'hapus'])->name('admin.pelanggan.hapus');

// Slide Foto
Route::get('/admin/slide', [SlideCtrl::class, 'index'])->name('admin.slide');
Route::post('/admin/slide/tambah', [SlideCtrl::class, 'tambah'])->name('admin.slide.tambah');
Route::post('/admin/slide/ubah/{id}', [SlideCtrl::class, 'ubah'])->name('admin.slide.ubah');
Route::get('/admin/slide/hapus/{id}', [SlideCtrl::class, 'hapus'])->name('admin.slide.hapus');

// Chat
Route::get('/admin/chat', [ChatCtrl::class, 'index'])->name('admin.chat');
Route::get('/admin/chat/isi/{id}', [ChatCtrl::class, 'isi'])->name('admin.chat.isi');
Route::get('/admin/chat/hapus/{id}', [ChatCtrl::class, 'hapus'])->name('admin.chat.hapus');
Route::post('/admin/chat/kirim/{id}', [ChatCtrl::class, 'kirim'])->name('admin.chat.kirim');

// Admin
Route::get('/admin/admin', [AdminCtrl::class, 'index'])->name('admin.admin');
Route::post('/admin/admin/tambah', [AdminCtrl::class, 'tambah'])->name('admin.admin.tambah');
Route::post('/admin/admin/ubah/{id}', [AdminCtrl::class, 'ubah'])->name('admin.admin.ubah');
Route::get('/admin/admin/hapus/{id}', [AdminCtrl::class, 'hapus'])->name('admin.admin.hapus');

});