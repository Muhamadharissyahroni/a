<?php

use Livewire\Volt\Component;
use App\Models\UsersWaliSiswa;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Masmerise\Toaster\Toastable;
new class extends Component {
    use Toastable;
    // Properti untuk Pencarian Siswa
    public string $search = '';
    public $searchResults = [];
    public bool $showDropdown = false;

    // Properti untuk menampung siswa yang dipilih
    public ?Siswa $siswaTerpilih = null;
    public ?int $siswa_id = null; // Ini yang akan divalidasi dan disimpan

    // Properti untuk data form wali siswa
    public string $nama_wali = '';
    public string $email = '';
    public string $no_wa = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Dijalankan setiap kali input 'search' diperbarui.
     */
    public function updatedSearch($value)
    {
        // Hanya cari jika input lebih dari 2 karakter
        if (strlen($value) >= 3) {
            $this->showDropdown = true;
            // Cari di model Siswa berdasarkan nama ATAU nisn
            $this->searchResults = Siswa::with('daftarSd') // Eager load untuk menampilkan nama sekolah
                ->where('nama', 'like', "%{$value}%")
                ->orWhere('nisn', 'like', "%{$value}%")
                ->limit(5)
                ->get();
        } else {
            $this->showDropdown = false;
            $this->searchResults = [];
        }
    }

    /**
     * Dijalankan saat wali memilih siswa dari dropdown hasil pencarian.
     */
    public function selectSiswa($id)
    {
        $siswa = Siswa::find($id);
        if ($siswa) {
            $this->siswaTerpilih = $siswa;
            $this->siswa_id = $siswa->id; // Simpan ID siswa
            $this->resetSearch();
        }
    }

    /**
     * Mereset UI pencarian.
     */
    public function resetSearch()
    {
        $this->reset('search', 'searchResults', 'showDropdown');
    }

    /**
     * Mereset seluruh form dan pilihan siswa.
     */
    public function resetAll()
    {
        $this->reset(); // Mereset semua properti publik ke nilai awal
    }

    /**
     * Aturan validasi untuk form registrasi.
     */
    protected function rules(): array
    {
        return [
            // Pastikan siswa_id ada dan valid dari tabel siswas
            'siswa_id' => ['required', 'integer', 'exists:siswas,id'],
            'nama_wali' => ['required', 'string', 'max:255'],
            'no_wa' => ['nullable', 'string', 'max:20'],
            // Pastikan email unik di tabel users_wali_siswas
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users_wali_siswas,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * Method utama untuk memproses registrasi.
     */
    public function register()
    {
        $this->validate();

        UsersWaliSiswa::create([
            'nama_wali' => $this->nama_wali,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'no_wa' => $this->no_wa,
            'siswa_id' => $this->siswa_id,
        ]);

        $this->resetAll();
        $this->success('Pendaftaran akun wali siswa berhasil.');

        return redirect()->route('wali-siswa.login');
    }
}; ?>

<div class="card-body">
  <title>Daftar Akun Wali Siswa - {{ config('app.name', 'Laravel') }}</title>

  <h1 class="text-2xl font-bold text-center text-primary">
    <i class="fa fa-user-shield"></i> Pendaftaran Akun Wali Siswa
  </h1>
  <p class="text-center text-gray-500 mb-6">Daftarkan diri Anda untuk memantau jadwal pengambilan ijazah putra/putri
    Anda.</p>

  {{-- LANGKAH 1: CARI SISWA --}}
  <div class="card bg-base-100 shadow-lg border border-gray-200">
    <div class="card-body">
      <h2 class="card-title text-lg">Langkah 1: Cari Data Siswa</h2>
      <p class="text-sm text-gray-600 mb-2">Silakan cari nama atau NISN putra/putri Anda yang terdaftar di sistem.</p>

      <div class="form-control dropdown dropdown-bottom">
        <input type="text" placeholder="Ketik Nama atau NISN Siswa..." class="input input-bordered input-primary"
          wire:model.live.debounce.300ms="search" @if ($siswaTerpilih) disabled @endif />

        {{-- Tampilkan dropdown hasil pencarian --}}
        @if ($showDropdown && count($searchResults) > 0)
          <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-full mt-2 border z-50">
            @foreach ($searchResults as $result)
              <li wire:key="search-{{ $result->id }}">
                <a wire:click="selectSiswa('{{ $result->id }}')">
                  <div>
                    <span class="font-bold">{{ $result->nama }}</span> - NISN: {{ $result->nisn }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ $result->daftarSd->nama_sd ?? 'Sekolah tidak diketahui' }}
                  </div>
                </a>
              </li>
            @endforeach
          </ul>
        @elseif($showDropdown && strlen($search) >= 3)
          <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-full mt-2 border z-50">
            <li><span class="text-gray-500">Siswa tidak ditemukan.</span></li>
          </ul>
        @endif
      </div>
    </div>
  </div>

  {{-- Tampilkan form registrasi HANYA JIKA siswa sudah terpilih --}}
  @if ($siswaTerpilih)
    <form wire:submit="register" class="mt-6">
      <div class="card bg-base-100 shadow-lg border border-gray-200">
        <div class="card-body">
          <h2 class="card-title text-lg">Langkah 2: Lengkapi Data Diri & Akun</h2>

          {{-- Info siswa yang terpilih --}}
          <div class="alert alert-info my-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
              class="stroke-current shrink-0 w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
              <h3 class="font-bold">Siswa Terpilih:</h3>
              <div class="text-xs">{{ $siswaTerpilih->nama }} (NISN: {{ $siswaTerpilih->nisn }})</div>
            </div>
            <button type="button" wire:click="resetAll" class="btn btn-sm btn-ghost">Pilih Siswa Lain</button>
          </div>

          <div class="space-y-4">
            <div class="form-control">
              <label class="label"><span class="label-text">Nama Lengkap Wali<span
                    class="text-error ml-1">*</span></span></label>
              <input type="text" placeholder="Nama lengkap Anda" class="input input-bordered" wire:model="nama_wali"
                required />
              @error('nama_wali')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>

            <div class="form-control">
              <label class="label"><span class="label-text">Nomor WhatsApp Aktif <span
                    class="text-gray-400">(Opsional)</span></span></label>
              <input type="tel" placeholder="Contoh: 08123456789" class="input input-bordered" wire:model="no_wa" />
              @error('no_wa')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>

            <div class="form-control">
              <label class="label"><span class="label-text">Alamat Email<span
                    class="text-error ml-1">*</span></span></label>
              <input type="email" placeholder="email@contoh.com" class="input input-bordered" wire:model="email"
                required />
              <small class="text-xs text-gray-500 mt-1">Email ini akan digunakan untuk login.</small>
              @error('email')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="form-control">
                <label class="label"><span class="label-text">Password<span
                      class="text-error ml-1">*</span></span></label>
                <input type="password" placeholder="Minimal 8 karakter" class="input input-bordered"
                  wire:model="password" required />
                @error('password')
                  <span class="text-error text-xs mt-1">{{ $message }}</span>
                @enderror
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Konfirmasi Password<span
                      class="text-error ml-1">*</span></span></label>
                <input type="password" placeholder="Ulangi password" class="input input-bordered"
                  wire:model="password_confirmation" required />
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="form-control mt-6">
        <button type="submit" class="btn btn-primary">
          <i class="fa fa-paper-plane"></i>
          <span wire:loading.remove wire:target="register">Daftarkan Akun</span>
          <span wire:loading wire:target="register" class="loading loading-spinner"></span>
        </button>
      </div>
    </form>
  @endif

  <div class="text-center mt-4">
    <span class="text-sm">Sudah punya akun?</span>
    <a href="{{ route('wali-siswa.login') }}" wire:navigate class="link link-hover text-sm text-primary">Login di
      sini</a>
  </div>

</div>
