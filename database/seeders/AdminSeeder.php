<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin default untuk pertama kali.
     * Jalankan: php artisan db:seed --class=AdminSeeder
     */
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@fremnet.com'],
            [
                'name'     => 'Fremnet',
                'password' => Hash::make('password123'), // GANTI password ini setelah login!
            ]
        );

        $this->command->info('Admin berhasil dibuat: admin@fremnet.com / password123');
        $this->command->warn('SEGERA GANTI PASSWORD setelah login pertama!');
    }
}
