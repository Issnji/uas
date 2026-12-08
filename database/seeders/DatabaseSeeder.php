<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// BAB 4 (Seeder): jalankan dengan  php artisan migrate:fresh --seed
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal. Jika ADMIN_EMAIL diisi email Google Anda,
        // Anda juga bisa masuk sebagai admin lewat tombol Login dengan Google.
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mobilku.test')],
            ['name' => 'Admin Mobilku', 'password' => 'password', 'role' => 'admin']
        );

        // Akun buyer contoh untuk uji coba
        User::updateOrCreate(
            ['email' => 'buyer@mobilku.test'],
            ['name' => 'Budi Pembeli', 'password' => 'password', 'role' => 'buyer', 'phone' => '081234567890']
        );

        $this->call(MobilSeeder::class);
    }
}
