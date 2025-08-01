<?php

namespace Database\Seeders;

use App\Models\DaftarSd;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sekolah = [
            [
                'nama_sd' => 'SD 1 LEMAH MAKMUR',
            ],
            [
                'nama_sd' => 'SD 2 LEMAH MAKMUR',
            ],
            [
                'nama_sd' => 'SD 3 LEMAH MAKMUR',
            ],
        ];

        DaftarSd::insert($sekolah);
    }
}
