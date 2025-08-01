<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\UsersWaliSiswa;
use App\Models\JadwalPengambilanIjazah;
use Masmerise\Toaster\Toastable;

new class extends Component {
    use Toastable;

    // Properti untuk modal
    public bool $showAjukanUlangModal = false;
    public ?string $tanggal_pengajuan_ulang = null;

    // Properti untuk data
    public UsersWaliSiswa $wali;
    public $siswa;
    public $jadwal;

    // Properti untuk form Edit Profil
    public string $nama_wali = '';
    public string $email = '';

    // Properti untuk form Ubah Password
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        // Ambil data wali yang sedang login beserta relasi siswanya
        $this->wali = Auth::guard('wali_siswa')->user()->load('siswa.daftarSd', 'siswa.tahunAjaran', 'siswa.jadwalPengambilanIjazahs');

        // Inisialisasi properti
        if ($this->wali) {
            $this->siswa = $this->wali->siswa;
            $this->jadwal = $this->siswa?->jadwalPengambilanIjazahs->first();
            $this->nama_wali = $this->wali->nama_wali;
            $this->email = $this->wali->email;
        } else {
            // Redirect jika data tidak ditemukan (misal, sesi aneh)
            return redirect()->route('wali-siswa.login');
        }
    }

    /**
     * Membuka modal untuk mengajukan penjadwalan ulang.
     */
    public function openAjukanUlangModal()
    {
        // Set tanggal default ke 3 hari dari sekarang untuk kenyamanan
        $this->tanggal_pengajuan_ulang = now()->addDays(3)->format('Y-m-d');
        $this->resetErrorBag();
        $this->showAjukanUlangModal = true;
    }

    /**
     * Memperbarui profil wali murid.
     */
    public function updateProfile()
    {
        $validated = $this->validate([
            'nama_wali' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users_wali_siswas')->ignore($this->wali->id)],
        ]);

        $this->wali->update($validated);
        $this->success('Profil berhasil diperbarui.');
    }

    /**
     * Mengubah password wali murid.
     */
    public function updatePassword()
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $this->wali->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->success('Password berhasil diubah.');
    }

    /**
     * Mengajukan penjadwalan ulang.
     */
    public function ajukanUlang()
    {
        // Validasi tanggal yang dipilih
        $this->validate([
            'tanggal_pengajuan_ulang' => 'required|date|after_or_equal:today',
        ]);

        $tanggal = \Carbon\Carbon::parse($this->tanggal_pengajuan_ulang);
        if ($tanggal->isWeekend()) {
            $this->addError('tanggal_pengajuan_ulang', 'Tanggal yang dipilih tidak boleh hari Sabtu atau Minggu.');
            return;
        }

        if ($this->jadwal && $this->jadwal->status === 'terlewat') {
            $this->jadwal->update([
                'status' => 'diajukan_ulang',
                'pengajuan_ulang' => $this->tanggal_pengajuan_ulang,
            ]);

            // Refresh data jadwal
            $this->jadwal = $this->jadwal->fresh();
            $this->success('Permintaan penjadwalan ulang berhasil dikirim.');
            $this->showAjukanUlangModal = false; // Tutup modal setelah berhasil
        } else {
            $this->error('Aksi tidak diizinkan.');
        }
    }

    /**
     * Logout dari sistem.
     */
    public function logout()
    {
        Auth::guard('wali_siswa')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('landing');
    }
}; ?>

<div>
  <title>Dashboard Wali Murid</title>

  <div class="container mx-auto p-4">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-3">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Wali Murid</h1>
        <p class="text-gray-600">Selamat datang, <span class="font-semibold">{{ $wali->nama_wali }}</span>!</p>
      </div>
      <button wire:click="logout" class="btn btn-outline btn-error btn-sm sm:btn-md">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
      {{-- KOLOM KIRI: JADWAL & DATA SISWA --}}
      <div class="lg:col-span-2 space-y-8">
        {{-- Jadwal Pengambilan Ijazah --}}
        <div class="card bg-base-100 shadow-xl border border-primary/20">
          <div class="card-body">
            <h2 class="card-title text-primary"><i class="fa-solid fa-calendar-check mr-2"></i> Jadwal Pengambilan
              Ijazah</h2>
            @if ($jadwal)
              @php
                $statusInfo = [
                    'dijadwalkan' => ['badge' => 'badge-info', 'icon' => 'fa-clock', 'text' => 'Dijadwalkan'],
                    'terlewat' => [
                        'badge' => 'badge-warning',
                        'icon' => 'fa-exclamation-triangle',
                        'text' => 'Terlewat',
                    ],
                    'diajukan_ulang' => [
                        'badge' => 'badge-accent',
                        'icon' => 'fa-paper-plane',
                        'text' => 'Menunggu Jadwal Ulang',
                    ],
                    'selesai' => ['badge' => 'badge-success', 'icon' => 'fa-check-circle', 'text' => 'Selesai'],
                ];
                $currentStatus = $statusInfo[$jadwal->status] ?? [
                    'badge' => 'badge-ghost',
                    'icon' => 'fa-question-circle',
                    'text' => 'Status Tidak Dikenal',
                ];
              @endphp
              <div class="mt-4 space-y-4">
                <div class="text-center">
                  <p class="text-lg font-semibold">
                    {{ \Carbon\Carbon::parse($jadwal->jadwal_pengambilan)->translatedFormat('l, d F Y') }}
                  </p>
                  <p class="text-gray-500">Tanggal Pengambilan</p>
                </div>
                <div class="divider">Status</div>
                <div class="text-center">
                  <span class="badge {{ $currentStatus['badge'] }} badge-lg gap-3">
                    <i class="fa {{ $currentStatus['icon'] }}"></i>
                    {{ $currentStatus['text'] }}
                  </span>
                </div>

                {{-- Aksi Ajukan Ulang --}}
                @if ($jadwal->status === 'terlewat')
                  <div class="alert alert-warning mt-6">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                      <h3 class="font-bold">Jadwal Terlewat!</h3>
                      <div class="text-xs">Jadwal pengambilan ijazah telah terlewat. Silakan ajukan jadwal ulang.</div>
                    </div>
                    {{-- Tombol ini sekarang membuka modal --}}
                    <button wire:click="openAjukanUlangModal" class="btn btn-sm btn-primary">
                      Ajukan Ulang Jadwal
                    </button>
                  </div>
                @elseif($jadwal->status === 'diajukan_ulang')
                  <div class="alert alert-info mt-6">
                    <i class="fa-solid fa-hourglass-half"></i>
                    <div>
                      <h3 class="font-bold">Permintaan Terkirim</h3>
                      <div class="text-xs">Permintaan penjadwalan ulang Anda sedang diproses oleh admin. Mohon ditunggu.
                      </div>
                    </div>
                  </div>
                @endif
              </div>
            @else
              <div class="alert alert-info mt-4">
                <i class="fa-solid fa-info-circle"></i>
                <span>Belum ada jadwal pengambilan ijazah yang ditentukan untuk siswa ini.</span>
              </div>
            @endif
          </div>
        </div>

        {{-- Data Siswa --}}
        <div class="card bg-base-100 shadow-xl">
          <div class="card-body">
            <h2 class="card-title"><i class="fa-solid fa-user-graduate mr-2"></i> Data Putra/Putri Anda</h2>
            <div class="overflow-x-auto mt-4">
              <table class="table">
                <tbody>
                  <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $siswa->nama ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>NISN</th>
                    <td>{{ $siswa->nisn ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>Asal Sekolah</th>
                    <td>{{ $siswa->daftarSd->nama_sd ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>Tahun Lulus</th>
                    <td>{{ $siswa->tahunAjaran->tahun_ajaran ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>Kelas Terakhir</th>
                    <td>{{ $siswa->kelas ?? 'N/A' }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {{-- KOLOM KANAN: PENGATURAN AKUN --}}
      <div class="space-y-8">
        {{-- Edit Profil --}}
        <div class="card bg-base-100 shadow-xl">
          <form wire:submit="updateProfile" class="card-body">
            <h2 class="card-title"><i class="fa-solid fa-user-pen mr-2"></i> Edit Profil</h2>
            <div class="form-control">
              <label class="label"><span class="label-text">Nama Wali</span></label>
              <input type="text" class="input input-bordered" wire:model="nama_wali" />
              @error('nama_wali')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Email</span></label>
              <input type="email" class="input input-bordered" wire:model="email" />
              @error('email')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>
            <div class="card-actions justify-end mt-2">
              <button type="submit" class="btn btn-primary">Simpan Profil</button>
            </div>
          </form>
        </div>

        {{-- Ubah Password --}}
        <div class="card bg-base-100 shadow-xl">
          <form wire:submit="updatePassword" class="card-body">
            <h2 class="card-title"><i class="fa-solid fa-key mr-2"></i> Ubah Password</h2>
            <div class="form-control">
              <label class="label"><span class="label-text">Password Saat Ini</span></label>
              <input type="password" class="input input-bordered" wire:model="current_password" />
              @error('current_password')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Password Baru</span></label>
              <input type="password" class="input input-bordered" wire:model="password" />
              @error('password')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Konfirmasi Password Baru</span></label>
              <input type="password" class="input input-bordered" wire:model="password_confirmation" />
            </div>
            <div class="card-actions justify-end mt-2">
              <button type="submit" class="btn btn-primary">Ubah Password</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- MODAL UNTUK AJUKAN ULANG JADWAL --}}
  <x-modal id="ajukan-ulang-modal" title="Ajukan Jadwal Pengambilan Ulang" wire:model="showAjukanUlangModal" separator>
    <p class="text-sm mb-4">Silakan pilih tanggal baru yang Anda inginkan untuk pengambilan ijazah. Permintaan Anda akan
      ditinjau oleh admin.</p>
    <form wire:submit="ajukanUlang">
      <div class="form-control">
        <label for="tanggal_pengajuan_ulang" class="label"><span class="label-text">Pilih Tanggal
            Pengajuan</span></label>
        {{-- Menggunakan Flatpickr untuk input tanggal --}}
        <div wire:ignore x-data x-init="flatpickr($refs.input, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd F Y',
            minDate: 'today',
            defaultDate: @js($tanggal_pengajuan_ulang),
            onChange: function(selectedDates, dateStr) {
                @this.set('tanggal_pengajuan_ulang', dateStr);
            }
        });">
          <input x-ref="input" type="text" placeholder="Pilih tanggal..."
            class="input input-bordered w-full @error('tanggal_pengajuan_ulang') input-error @enderror" />
        </div>
        @error('tanggal_pengajuan_ulang')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>

      <div class="modal-action">
        <button type="button" class="btn" wire:click="$set('showAjukanUlangModal', false)">Batal</button>
        <button type="submit" class="btn btn-primary">
          <span wire:loading.remove wire:target="ajukanUlang">Kirim Permintaan</span>
          <span wire:loading wire:target="ajukanUlang" class="loading loading-spinner"></span>
        </button>
      </div>
    </form>
  </x-modal>
</div>
