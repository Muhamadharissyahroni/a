<?php

use Livewire\Volt\Component;
use App\Models\Siswa;
use App\Models\DaftarSd;
use App\Models\UsersWaliSiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;

new class extends Component {
    // Properti untuk statistik ringkas di bagian atas
    public int $totalSiswa = 0;
    public int $totalSekolah = 0;
    public int $totalWali = 0;

    /**
     * Method mount() berjalan sekali saat komponen pertama kali diinisialisasi.
     */
    public function mount(): void
    {
        $this->hitungStatistikRingkas();
    }

    /**
     * Menghitung data statistik ringkas untuk kartu di atas.
     */
    protected function hitungStatistikRingkas(): void
    {
        $this->totalSiswa = Siswa::count();
        $this->totalSekolah = DaftarSd::count();
        $this->totalWali = UsersWaliSiswa::count();
    }

    /**
     * Method with() menyediakan data ke view.
     * Ini cara yang bagus untuk menyediakan data yang akan di-loop di view.
     */
    public function with(): array
    {
        return [
            // Mengambil semua sekolah dan menghitung jumlah siswa terkaitnya.
            // Data ini akan digunakan untuk membuat kartu statistik per sekolah.
            'sekolahStats' => DaftarSd::withCount('siswas')
                                ->orderBy('nama_sd')
                                ->get(),
        ];
    }
};
?>


<div>
  <title>Dashboard - {{ config('app.name', 'Laravel') }}</title>
  <div class="container flex flex-col gap-2 px-2 mx-auto pb-4">

    <div class="sm:pb-6 px-2 lg:pb-8 pt-2">
      {{-- Judul Halaman Dashboard --}}
      <h2 class="text-2xl font-bold text-gray-800">
        <i class="fa fa-tachometer-alt text-primary"></i>
        Dashboard Admin
      </h2>
      <p class="text-gray-500">Selamat datang, {{ Auth::user()->full_name ?? 'Admin' }}!</p>
      <div class="divider my-4"></div>

      <!-- Kartu Statistik Utama (Tetap Sama) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="stats shadow bg-blue-500 text-white rounded-lg">
          <div class="stat">
            <div class="stat-figure"><i class="fa fa-user-graduate text-4xl opacity-70"></i></div>
            <div class="stat-title text-blue-200">Total Siswa</div>
            <div class="stat-value">{{ number_format($totalSiswa) }}</div>
            <div class="stat-desc text-blue-200">Siswa terdaftar di sistem</div>
          </div>
        </div>
        <div class="stats shadow bg-green-500 text-white rounded-lg">
          <div class="stat">
            <div class="stat-figure"><i class="fa fa-school text-4xl opacity-70"></i></div>
            <div class="stat-title text-green-200">Total Sekolah</div>
            <div class="stat-value">{{ number_format($totalSekolah) }}</div>
            <div class="stat-desc text-green-200">Sekolah asal terdaftar</div>
          </div>
        </div>
        <div class="stats shadow bg-orange-500 text-white rounded-lg">
          <div class="stat">
            <div class="stat-figure"><i class="fa fa-users text-4xl opacity-70"></i></div>
            <div class="stat-title text-orange-200">Total Akun Wali</div>
            <div class="stat-value">{{ number_format($totalWali) }}</div>
            <div class="stat-desc text-orange-200">Akun wali siswa aktif</div>
          </div>
        </div>
      </div>

      <!-- (BARU) Bagian Statistik Siswa per Sekolah -->
      <div class="card bg-base-100 shadow-xl mt-6">
        <div class="card-body">
          <h2 class="card-title">Statistik Siswa per Sekolah</h2>
          
          {{-- Grid untuk menampilkan kartu statistik setiap sekolah --}}
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-4">

            @forelse ($sekolahStats as $sekolah)
              {{-- Kartu statistik untuk satu sekolah --}}
              <div class="stat bg-base-200 rounded-lg border border-gray-200">
                <div class="stat-figure text-secondary">
                  <i class="fa fa-school text-3xl"></i>
                </div>
                <div class="stat-title truncate" title="{{ $sekolah->nama_sd }}">{{ $sekolah->nama_sd }}</div>
                <div class="stat-value">{{ number_format($sekolah->siswas_count) }}</div>
                <div class="stat-desc">Siswa</div>
              </div>
            @empty
              {{-- Pesan ini akan muncul jika tabel `daftar_sds` kosong --}}
              <div class="md:col-span-2 lg:col-span-3 xl:col-span-4 p-4 text-center text-gray-500">
                <p>Belum ada data sekolah yang terdaftar di sistem.</p>
              </div>
            @endforelse

          </div>
        </div>
      </div>

    </div>
  </div>
</div>