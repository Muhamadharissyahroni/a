<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\JadwalPengambilanIjazah;
use App\Models\DaftarSd; // <-- Tambahkan import model DaftarSd
use Illuminate\Support\Carbon;

new class extends Component {
    use WithPagination;

    // Properti untuk filter dan pencarian
    public string $search = '';
    public ?string $tanggal = null;
    public ?int $sd_id = null; // <-- Tambahkan properti untuk filter sekolah

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTanggal(): void
    {
        $this->resetPage();
    }

    // <-- Tambahkan lifecycle hook untuk filter sekolah
    public function updatingSdId(): void
    {
        $this->resetPage();
    }

    /**
     * Method untuk mereset semua filter yang ada.
     */
    public function resetFilters(): void
    {
        // <-- Tambahkan sd_id ke reset
        $this->reset('search', 'tanggal', 'sd_id');
        $this->resetPage();
    }

    /**
     * Method with() menyediakan data ke view.
     */
    public function with(): array
    {
        $query = JadwalPengambilanIjazah::query()
            // Eager load relasi siswa, dan relasi daftarSd di dalam siswa
            // Ini sangat efisien untuk menghindari query N+1
            ->with('siswa.daftarSd');

        // Terapkan filter pencarian nama/nisn
        $query->when($this->search, function ($q) {
            $q->whereHas('siswa', function ($subQuery) {
                $subQuery->where('nama', 'like', '%' . $this->search . '%')->orWhere('nisn', 'like', '%' . $this->search . '%');
            });
        });

        // Terapkan filter tanggal
        $query->when($this->tanggal, function ($q) {
            $q->whereDate('jadwal_pengambilan', $this->tanggal);
        });

        // <-- Tambahkan filter berdasarkan sekolah (sd_id)
        $query->when($this->sd_id, function ($q) {
            // Gunakan whereHas untuk memfilter berdasarkan relasi siswa
            $q->whereHas('siswa', function ($subQuery) {
                $subQuery->where('sd_id', $this->sd_id);
            });
        });

        $jadwals = $query->orderBy('jadwal_pengambilan', 'desc')->paginate(10);

        return [
            'jadwals' => $jadwals,
            // <-- Ambil semua data sekolah untuk mengisi dropdown filter
            'sekolahs' => DaftarSd::orderBy('nama_sd')->get(),
        ];
    }
}; ?>

<div>
  <title>Jadwal Pengambilan Ijazah - {{ config('app.name', 'Laravel') }}</title>

  <div class="container mx-auto px-4 py-8">
    <div class="card bg-base-100 shadow-xl">
      <div class="card-body">
        <div class="flex justify-between items-center mb-6">
          <h2 class="card-title text-2xl font-bold mb-4">
            Daftar Jadwal Pengambilan Ijazah
          </h2>

          {{-- Tombbol Login  --}}
          <div class="flex gap-2">
            @if (!auth()->guard('wali_siswa')->check())
              <a href="{{ route('wali-siswa.login') }}" class="btn btn-primary" wire:navigate>
                <i class="fa fa-sign-in mr-2"></i> Login Siswa
              </a>
            @else
              <a href="{{ route('wali-siswa.dashboard') }}" class="btn btn-error" wire:navigate>
                <i class="fa fa-home mr-2"></i> Dashboard
              </a>
            @endif
            @if (!auth()->guard('admin')->check())
              <a href="{{ route('admin.login') }}" class="btn btn-success" wire:navigate>
                <i class="fa fa-sign-in mr-2"></i> Login Admin
              </a>
            @else
              <a href="{{ route('admin.dashboard') }}" class="btn btn-error" wire:navigate>
                <i class="fa fa-home mr-2"></i> Dashboard
              </a>
            @endif

          </div>
        </div>

        {{-- Bagian Filter dan Pencarian --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 items-end">
          {{-- Input Pencarian --}}
          <div class="form-control">
            <label class="label"><span class="label-text">Cari Nama / NISN</span></label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Ketik nama atau NISN..."
              class="input input-bordered w-full">
          </div>

          {{-- (BARU) Filter Sekolah --}}
          <div class="form-control">
            <label class="label"><span class="label-text">Filter Berdasarkan Sekolah</span></label>
            <select wire:model.live="sd_id" class="select select-bordered w-full">
              <option value="">Semua Sekolah</option>
              @foreach ($sekolahs as $sekolah)
                <option value="{{ $sekolah->id }}">{{ $sekolah->nama_sd }}</option>
              @endforeach
            </select>
          </div>

          {{-- Input Filter Tanggal --}}
          <div class="form-control">
            <label class="label"><span class="label-text">Filter Tanggal Pengambilan</span></label>
            <div wire:ignore x-data x-init="flatpickr($refs.input, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd F Y',
                onChange: function(selectedDates, dateStr, instance) {
                    @this.set('tanggal', dateStr);
                }
            });">
              <input x-ref="input" type="text" placeholder="Pilih tanggal..." class="input input-bordered w-full">
            </div>
          </div>

          {{-- Tombol Reset Filter --}}
          <div class="form-control">
            <button wire:click="resetFilters" class="btn btn-outline btn-neutral w-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 9a9 9 0 0114.22-5.78L20 5M20 15a9 9 0 01-14.22 5.78L4 19" />
              </svg>
              Reset Filter
            </button>
          </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
          <table class="table w-full">
            <thead class="bg-base-200">
              <tr>
                <th>No.</th>
                <th>Nama Siswa</th>
                <th>NISN</th>
                <th>Asal Sekolah</th> {{-- <-- Kolom Baru --}}
                <th>Jadwal Pengambilan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($jadwals as $index => $jadwal)
                <tr class="hover">
                  <th>{{ $jadwals->firstItem() + $index }}</th>
                  <td>{{ $jadwal->siswa->nama ?? 'Siswa tidak ditemukan' }}</td>
                  <td>{{ $jadwal->siswa->nisn ?? 'N/A' }}</td>
                  {{-- <-- (BARU) Tampilkan data sekolah asal --}}
                  {{-- Menggunakan null-safe operator (?->) untuk keamanan jika ada data siswa/sekolah yang null --}}
                  <td>{{ $jadwal->siswa?->daftarSd?->nama_sd ?? 'N/A' }}</td>
                  <td>{{ Carbon::parse($jadwal->jadwal_pengambilan)->translatedFormat('l, d F Y - H:i') }}</td>
                  <td>
                    <span
                      class="badge
                      @class(['badge-error' => $jadwal->status === 'Belum diambil', 'badge-success' => $jadwal->status === 'Sudah diambil'])">
                      {{ ucfirst($jadwal->status) }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr>
                  {{-- <-- Ganti colspan menjadi 6 --}}
                  <td colspan="6" class="text-center py-4 text-gray-500">
                    Tidak ada data jadwal yang ditemukan.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-6">
          {{ $jadwals->links("pagination::daisyui") }}
        </div>
      </div>
    </div>
  </div>
</div>
