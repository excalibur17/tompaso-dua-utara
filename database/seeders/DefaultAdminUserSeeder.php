<?php

namespace Database\Seeders;

// database/seeders/DefaultAdminUserSeeder.php

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Model User sudah di-import
use Illuminate\Support\Facades\Hash; // Untuk hash password

class DefaultAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menghapus user admin lama (opsional, untuk memastikan data bersih)
        User::where('email', 'admin@desa.com')->delete();

        // Membuat user admin baru dengan password yang di-hash
        User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@desa.com', // <-- Gunakan email ini untuk login
            'password' => Hash::make('password123'), // <-- Password sementara: password123
            'role' => 'admin', // <-- Role dijamin benar
        ]);
        
        // Opsional: Buat user biasa untuk testing
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@desa.com',
            'password' => Hash::make('password123'),
            'role' => 'user', // Tidak akan bisa login ke /admin
        ]);
    }
}
