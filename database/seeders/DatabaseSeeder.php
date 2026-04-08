<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder yang sudah kita buat
        $this->call([
            DataMasterSeeder::class, // Seeder Siswa & Kategori (dari langkah sebelumnya)
            AdminSeeder::class,      // Seeder Admin
        ]);
    }
}