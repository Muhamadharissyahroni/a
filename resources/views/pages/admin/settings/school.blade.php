<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\DaftarSd;
use App\Models\TahunAjaran; // Import model TahunAjaran
use Illuminate\Validation\Rule;
use Masmerise\Toaster\Toastable;

new class extends Component {
    use WithPagination;
    use Toastable;

    // ============== PROPERTI UNTUK SEKOLAH ==============
    public string $searchSekolah = '';
    public bool $showSekolahModal = false;
    public ?int $sekolahId = null;
    public string $nama_sd = '';

    // ============== PROPERTI UNTUK TAHUN AJARAN ==============
    public bool $showTahunAjaranModal = false;
    public ?int $tahunAjaranId = null;
    public string $tahun_ajaran = '';

    // ============== METHOD UNTUK SEKOLAH ==============
    public function updatingSearchSekolah(): void
    {
        $this->resetPage('sekolahsPage'); // Reset pagination khusus sekolah
    }

    public function addSekolah()
    {
        $this->reset(['sekolahId', 'nama_sd']);
        $this->resetErrorBag();
        $this->showSekolahModal = true;
    }

    public function editSekolah(DaftarSd $sekolah)
    {
        $this->sekolahId = $sekolah->id;
        $this->nama_sd = $sekolah->nama_sd;
        $this->resetErrorBag();
        $this->showSekolahModal = true;
    }

    public function saveSekolah()
    {
        $validated = $this->validate(['nama_sd' => ['required', 'string', 'max:255', Rule::unique('daftar_sds')->ignore($this->sekolahId)]]);
        if ($this->sekolahId) {
            DaftarSd::find($this->sekolahId)->update($validated);
            $this->success('Data sekolah berhasil diperbarui.');
        } else {
            DaftarSd::create($validated);
            $this->success('Sekolah baru berhasil ditambahkan.');
        }
        $this->showSekolahModal = false;
    }

    public function deleteSekolah(DaftarSd $sekolah)
    {
        if ($sekolah->siswas()->count() > 0) {
            $this->error('Sekolah ini tidak dapat dihapus karena masih memiliki siswa terdaftar.');
            return;
        }
        $sekolah->delete();
        $this->success('Sekolah berhasil dihapus.');
    }

    // ============== METHOD UNTUK TAHUN AJARAN ==============
    public function addTahunAjaran()
    {
        $this->reset(['tahunAjaranId', 'tahun_ajaran']);
        $this->resetErrorBag();
        $this->showTahunAjaranModal = true;
    }

    public function editTahunAjaran(TahunAjaran $ta)
    {
        $this->tahunAjaranId = $ta->id;
        $this->tahun_ajaran = $ta->tahun_ajaran;
        $this->resetErrorBag();
        $this->showTahunAjaranModal = true;
    }

    public function saveTahunAjaran()
    {
        $validated = $this->validate(['tahun_ajaran' => ['required', 'string', 'max:15', Rule::unique('tahun_ajarans')->ignore($this->tahunAjaranId)]]);
        if ($this->tahunAjaranId) {
            TahunAjaran::find($this->tahunAjaranId)->update($validated);
            $this->success('Tahun ajaran berhasil diperbarui.');
        } else {
            TahunAjaran::create($validated);
            $this->success('Tahun ajaran baru berhasil ditambahkan.');
        }
        $this->showTahunAjaranModal = false;
    }

    public function deleteTahunAjaran(TahunAjaran $ta)
    {
        if ($ta->siswas()->count() > 0) {
            $this->error('Tahun ajaran ini tidak dapat dihapus karena masih digunakan oleh data siswa.');
            return;
        }
        $ta->delete();
        $this->success('Tahun ajaran berhasil dihapus.');
    }

    // ============== DATA PROVIDER ==============
    public function with(): array
    {
        return [
            'sekolahs' => DaftarSd::withCount('siswas')
                ->when($this->searchSekolah, fn($q) => $q->where('nama_sd', 'like', '%' . $this->searchSekolah . '%'))
                ->orderBy('nama_sd', 'asc')
                ->paginate(5, ['*'], 'sekolahsPage'), // 5 item per halaman

            'tahunAjarans' => TahunAjaran::withCount('siswas')
                ->orderBy('tahun_ajaran', 'desc')
                ->paginate(5, ['*'], 'tahunAjaransPage'),
        ];
    }
}; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
  {{-- ==================== KOLOM KIRI: MANAJEMEN SEKOLAH ==================== --}}
  <div class="space-y-6">
    <div class="card bg-base-100 shadow-lg">
      <div class="card-body">
        <h2 class="card-title"><i class="fa fa-school mr-2"></i>Manajemen Sekolah</h2>
        {{-- Toolbar Sekolah --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mt-2">
          <div class="w-full md:w-2/3">
            <input type="text" placeholder="Cari nama sekolah..." class="input input-bordered w-full"
              wire:model.live.debounce.300ms="searchSekolah" />
          </div>
          <button class="btn btn-primary w-full md:w-auto" wire:click="addSekolah">
            <i class="fa fa-plus"></i> Tambah
          </button>
        </div>
        {{-- Tabel Sekolah --}}
        <div class="overflow-x-auto mt-4">
          <table class="table w-full">
            <thead class="bg-base-200">
              <tr>
                <th>Nama Sekolah</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($sekolahs as $sekolah)
                <tr class="hover" wire:key="sekolah-{{ $sekolah->id }}">
                  <td>
                    <div>{{ $sekolah->nama_sd }}</div>
                    <div class="text-xs opacity-60">{{ $sekolah->siswas_count }} Siswa</div>
                  </td>
                  <td class="text-center space-x-1">
                    <button class="btn btn-xs btn-outline btn-info"
                      wire:click="editSekolah({{ $sekolah->id }})">Edit</button>
                    <button class="btn btn-xs btn-outline btn-error" wire:click="deleteSekolah({{ $sekolah->id }})"
                      wire:confirm="Anda yakin ingin menghapus sekolah '{{ $sekolah->nama_sd }}'?">Hapus</button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="text-center py-4 text-gray-500">Data sekolah tidak ditemukan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="mt-4">{{ $sekolahs->links() }}</div>
      </div>
    </div>
  </div>

  {{-- ==================== KOLOM KANAN: MANAJEMEN TAHUN AJARAN ==================== --}}
  <div class="space-y-6">
    <div class="card bg-base-100 shadow-lg">
      <div class="card-body">
        <h2 class="card-title"><i class="fa fa-calendar-alt mr-2"></i>Manajemen Tahun Ajaran</h2>
        {{-- Toolbar Tahun Ajaran --}}
        <div class="text-right mt-2">
          <button class="btn btn-primary" wire:click="addTahunAjaran">
            <i class="fa fa-plus"></i> Tambah Tahun Ajaran
          </button>
        </div>
        {{-- Tabel Tahun Ajaran --}}
        <div class="overflow-x-auto mt-4">
          <table class="table w-full">
            <thead class="bg-base-200">
              <tr>
                <th>Tahun Ajaran</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($tahunAjarans as $ta)
                <tr class="hover" wire:key="ta-{{ $ta->id }}">
                  <td>
                    <div>{{ $ta->tahun_ajaran }}</div>
                    <div class="text-xs opacity-60">{{ $ta->siswas_count }} Siswa</div>
                  </td>
                  <td class="text-center space-x-1">
                    <button class="btn btn-xs btn-outline btn-info"
                      wire:click="editTahunAjaran({{ $ta->id }})">Edit</button>
                    <button class="btn btn-xs btn-outline btn-error"
                      wire:click="deleteTahunAjaran({{ $ta->id }})"
                      wire:confirm="Anda yakin ingin menghapus tahun ajaran '{{ $ta->tahun_ajaran }}'?">Hapus</button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="text-center py-4 text-gray-500">Data tahun ajaran tidak ditemukan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="mt-4">{{ $tahunAjarans->links() }}</div>
      </div>
    </div>
  </div>

  {{-- ==================== MODALS ==================== --}}
  {{-- Modal untuk Sekolah --}}
  <x-modal id="sekolah-modal" :title="$sekolahId ? 'Edit Sekolah' : 'Tambah Sekolah Baru'" wire:model="showSekolahModal" separator>
    <form wire:submit="saveSekolah">
      <div class="py-4"><input type="text" placeholder="Contoh: SDN 1 Karawang"
          class="input input-bordered w-full @error('nama_sd') input-error @enderror" wire:model="nama_sd" />
        @error('nama_sd')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="modal-action">
        <button type="button" class="btn" wire:click="$set('showSekolahModal', false)">Batal</button><button
          type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
  </x-modal>

  {{-- Modal untuk Tahun Ajaran --}}
  <x-modal id="tahun-ajaran-modal" :title="$tahunAjaranId ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran Baru'" wire:model="showTahunAjaranModal" separator>
    <form wire:submit="saveTahunAjaran">
      <div class="py-4"><input type="text" placeholder="Contoh: 2023/2024"
          class="input input-bordered w-full @error('tahun_ajaran') input-error @enderror" wire:model="tahun_ajaran" />
        @error('tahun_ajaran')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="modal-action">
        <button type="button" class="btn" wire:click="$set('showTahunAjaranModal', false)">Batal</button><button
          type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
  </x-modal>
</div>
