<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kategori;

class DataMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Siswa Dummy
        Siswa::create(['nis' => 12345, 'kelas' => 'XII RPL 1']);
        Siswa::create(['nis' => 13579, 'kelas' => 'XII RPL 2']);
        Siswa::create(['nis' => 14710, 'kelas' => 'XII DKV 1']);
        Siswa::create(['nis' => 15811, 'kelas' => 'XII DKV 2']);


        // 2. Buat Data Kategori Dummy
        Kategori::create(['id_kategori' => 1, 'ket_kategori' => 'Fasilitas Sekolah']);
        Kategori::create(['id_kategori' => 2, 'ket_kategori' => 'Pelayanan Guru']);
        Kategori::create(['id_kategori' => 3, 'ket_kategori' => 'Keamanan Lingkungan']);
    }
}