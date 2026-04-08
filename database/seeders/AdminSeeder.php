<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 akun admin default
        Admin::create([
            'username' => 'admin_sekolah',
            'email'    => 'admin@gmail.com', // Kolom email untuk login
            'password' => Hash::make('admin123'),
        ]);
    }
}
