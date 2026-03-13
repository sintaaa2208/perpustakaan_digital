<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
    
        User::updateOrCreate([
            'username' => 'admin',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'), 
            'nama_lengkap' => 'Administrator Utama',
            'alamat' => 'Kantor Perpustakaan Pusat',
            'role' => 'administrator'
        ]);

        User::updateOrCreate([
            'username' => 'petugas',
            'email' => 'petugas@perpustakaan.com',
            'password' => Hash::make('password123'), 
            'nama_lengkap' => 'Petugas Jaga',
            'alamat' => 'Meja Layanan Perpustakaan',
            'role' => 'petugas'
        ]);
    }
}