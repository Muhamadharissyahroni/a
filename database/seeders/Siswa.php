<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Siswa extends Seeder
{
    public function run(): void
    {
        DB::table('siswa')->insert([
            ['id' => 1, 'nama' => 'AHMAD JAELANI', 'kelas' => '', 'nisn' => '202101001', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 2, 'nama' => 'ALDIANSYAH ROSADI', 'kelas' => '', 'nisn' => '', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 3, 'nama' => 'ANISAH', 'kelas' => '', 'nisn' => '202101003', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 4, 'nama' => 'CANDRA ARI WIJAYA RAHMADANI', 'kelas' => '', 'nisn' => '202101004', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 5, 'nama' => 'CITRA RAHMADANI', 'kelas' => '', 'nisn' => '202101005', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 6, 'nama' => 'FATIMAH AZZAHRA', 'kelas' => '', 'nisn' => '202101006', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 7, 'nama' => 'JIBRAN AN-NAHL', 'kelas' => '', 'nisn' => '202101007', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 8, 'nama' => 'MUHAMAD ALDIAN PERMANA', 'kelas' => '', 'nisn' => '202101008', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 9, 'nama' => 'MUHAMAD ARYA WINATA KUSUMA', 'kelas' => '', 'nisn' => '202101013', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 10, 'nama' => 'MUHAMAD FADHLI', 'kelas' => '', 'nisn' => '202101014', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 11, 'nama' => 'MUHAMAD FARIDRIZKYA', 'kelas' => '', 'nisn' => '202101009', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 12, 'nama' => 'MUHAMAD REJA SAPUTRA', 'kelas' => '', 'nisn' => '202101010', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 13, 'nama' => 'MUHAMAD RIZKI ADITYA', 'kelas' => '', 'nisn' => '202101011', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 14, 'nama' => 'MUHAMAD SYAHRUL GUNAWAN', 'kelas' => '', 'nisn' => '202101012', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 15, 'nama' => 'MUHAMMAD SARIF', 'kelas' => '', 'nisn' => '202101015', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 16, 'nama' => 'NAFLA SYAKIRA IRWANSYAH', 'kelas' => '', 'nisn' => '202101016', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 17, 'nama' => 'RAHMA DEWI', 'kelas' => '', 'nisn' => '202101017', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 18, 'nama' => 'RUMANAH', 'kelas' => '', 'nisn' => '202101018', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 19, 'nama' => 'SALAMAH', 'kelas' => '', 'nisn' => '202101021', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 20, 'nama' => 'SILVIA LESTARI', 'kelas' => '', 'nisn' => '202101019', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 21, 'nama' => 'SILVIA NURUL PADILAH', 'kelas' => '', 'nisn' => '202101020', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 22, 'nama' => 'TATI JULIANTI', 'kelas' => '', 'nisn' => '202101022', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 23, 'nama' => 'WARNO SANTOSA', 'kelas' => '', 'nisn' => '202101023', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 24, 'nama' => 'WILDAN KUSUMA WIJAYA', 'kelas' => '', 'nisn' => '202101025', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 25, 'nama' => 'ZAIDHAN AZKA ALKHAIRI', 'kelas' => '', 'nisn' => '202101024', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 26, 'nama' => 'AHMAD NURZAENI', 'kelas' => '', 'nisn' => '242505002', 'tahun_ajaran' => '', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 27, 'nama' => 'NYAI SEKAR KANEGARAN', 'kelas' => 'V (LIMA)', 'nisn' => '0148357316', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 28, 'nama' => 'RAMA SAPUTRA', 'kelas' => 'V (LIMA)', 'nisn' => '3137504019', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 29, 'nama' => 'REZA PERMANA', 'kelas' => 'V (LIMA)', 'nisn' => '3139383859', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 30, 'nama' => 'RIDWAN ARDIANSYAH', 'kelas' => 'V (LIMA)', 'nisn' => '3135177656', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 31, 'nama' => 'RIRIN RIYANTI', 'kelas' => 'V (LIMA)', 'nisn' => '3133438975', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 32, 'nama' => 'RISMA APRILIA', 'kelas' => 'V (LIMA)', 'nisn' => '0146611632', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 33, 'nama' => 'RITA LUSIANA', 'kelas' => 'V (LIMA)', 'nisn' => '0146707155', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 34, 'nama' => 'RIZKY NUR AROFAH', 'kelas' => 'V (LIMA)', 'nisn' => '0131567414', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 35, 'nama' => 'RIZWAN ABDULLAH', 'kelas' => 'V (LIMA)', 'nisn' => '3128189092', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 36, 'nama' => 'SAHRUL GUNAWAN', 'kelas' => 'V (LIMA)', 'nisn' => '3135776972', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 37, 'nama' => 'SALWA SALSABILA', 'kelas' => 'V (LIMA)', 'nisn' => '0145044481', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 38, 'nama' => 'SANDRA AULIA', 'kelas' => 'V (LIMA)', 'nisn' => '0146838308', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 39, 'nama' => 'SIDQI JAGAT AL JABBAR', 'kelas' => 'V (LIMA)', 'nisn' => '3139796953', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 40, 'nama' => 'SITI NURPADILAH', 'kelas' => 'V (LIMA)', 'nisn' => '3138214867', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 41, 'nama' => 'TESYA MAHDA HIDAYAH', 'kelas' => 'V (LIMA)', 'nisn' => '0145198832', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 42, 'nama' => 'TITA APRILIYANA', 'kelas' => 'V (LIMA)', 'nisn' => '0145029463', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 43, 'nama' => 'TUTI KARLINA', 'kelas' => 'V (LIMA)', 'nisn' => '0146677861', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 2'],
            ['id' => 44, 'nama' => 'WA OMIN', 'kelas' => 'V (LIMA)', 'nisn' => '0145059164', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
            ['id' => 45, 'nama' => 'WISNU AJI WIBOWO', 'kelas' => 'V (LIMA)', 'nisn' => '3134772294', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
            ['id' => 46, 'nama' => 'YANTI SARTIKA', 'kelas' => 'V (LIMA)', 'nisn' => '0146709122', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
            ['id' => 47, 'nama' => 'YENI SUSANTI', 'kelas' => 'V (LIMA)', 'nisn' => '0146789400', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
            ['id' => 48, 'nama' => 'YULIANA YULIANTI', 'kelas' => 'V (LIMA)', 'nisn' => '3138438590', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
            ['id' => 49, 'nama' => 'ZULFA NURFADILAH', 'kelas' => 'V (LIMA)', 'nisn' => '0146719647', 'tahun_ajaran' => '2025/2026', 'nama_sd' => 'SD LEMAH MAKMUR 3'],
        ]);
    }
}
