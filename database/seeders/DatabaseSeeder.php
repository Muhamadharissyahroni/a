<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder untuk User admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('Angeom.123'),
            'email_verified_at' => now(),
            'role' => 'admin',
        ]);

        // Panggil seeder siswa
        $this->call(Siswa::class);
    }
}
