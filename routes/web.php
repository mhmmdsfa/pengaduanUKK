<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

//ROUTE UNTUK SISWA (TANPA LOGIN)

// Menampilkan halaman utama (beranda) layanan aspirasi
Route::get('/', [AspirasiController::class, 'index'])->name('home');

// Menampilkan halaman formulir bagi siswa untuk membuat laporan baru
Route::get('/aspirasi/tambah', [AspirasiController::class, 'create'])->name('aspirasi.create');

// Menangkap dan menyimpan data laporan baru (termasuk foto) ke database
Route::post('/aspirasi/simpan', [AspirasiController::class, 'store'])->name('aspirasi.store');

// Menampilkan halaman pencarian untuk mengecek riwayat dan status laporan berdasarkan NIS
Route::get('/histori', [AspirasiController::class, 'histori'])->name('aspirasi.histori');


//ROUTE UNTUK ADMIN (WAJIB LOGIN)
Route::middleware(['auth'])->group(function () {

    // Menampilkan halaman dashboard admin (berisi daftar semua laporan dan fitur filter)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Fitur Tanggapi (Status & Feedback)
    // Menampilkan detail laporan spesifik beserta formulir untuk memberi tanggapan
    Route::get('/tanggapi/{id_pelaporan}', [AdminController::class, 'tanggapi'])->name('admin.tanggapi');

    // Menyimpan pembaruan status (Menunggu/Proses/Selesai) dan umpan balik ke database
    Route::post('/tanggapi/simpan/{id_pelaporan}', [AdminController::class, 'simpanTanggapan'])->name('admin.simpan_tanggapan');

    // FITUR BARU: Kelola Kategori
    // Menampilkan daftar tabel seluruh kategori pengaduan yang ada
    Route::get('/kategori', [AdminController::class, 'kategoriIndex'])->name('admin.kategori.index');

    // Menampilkan halaman formulir untuk menambahkan kategori baru
    Route::get('/kategori/tambah', [AdminController::class, 'kategoriCreate'])->name('admin.kategori.create');

    // Menyimpan data nama kategori baru tersebut ke database
    Route::post('/kategori/simpan', [AdminController::class, 'kategoriStore'])->name('admin.kategori.store');

    // Route bawaan Laravel Breeze untuk menampilkan, mengedit, dan menghapus profil akun admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';