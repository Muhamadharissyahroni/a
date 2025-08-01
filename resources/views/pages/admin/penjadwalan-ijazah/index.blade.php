<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\DaftarSd;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\JadwalPengambilanIjazah;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Masmerise\Toaster\Toastable;
use App\Imports\SiswasImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Exports\SiswaPenjadawalanExport;

new class extends Component {
    use WithPagination, Toastable, WithFileUploads;

    public DaftarSd $sekolah;
    public string $search = '';
    public ?int $filterTahunAjaran = null;
    public string $filterStatus = '';
    public bool $allStudentsScheduled = false;

    // Properti Modal Tambah Siswa
    public bool $showAddSiswaModal = false;
    public string $nama = '';
    public string $nisn = '';
    public string $kelas = '';
    public ?int $addTahunAjaranId = null;

    // Properti Modal Edit Siswa
    public bool $showEditSiswaModal = false;
    public ?Siswa $editingSiswa = null;
    public string $editNama = '';
    public string $editNisn = '';
    public string $editKelas = '';
    public ?int $editTahunAjaranId = null;

    // Properti Modal Impor Excel
    public bool $showImportModal = false;
    public $file;
    public ?int $importTahunAjaranId = null;

    // Properti Modal Generate Jadwal
    public bool $showGenerateModal = false;
    public ?string $tanggalGenerate = null;

    // Properti untuk Modal Kelola Jadwal
    public bool $showKelolaJadwalModal = false;
    public ?JadwalPengambilanIjazah $editingJadwal = null;
    public string $editJadwalTanggal = '';
    public string $editJadwalStatus = '';

		public $data_siswa;

    public function mount(DaftarSd $id)
    {
        $user = auth('admin')->user();
        if (in_array($user->role, ['admin', 'operator'])) {
            if ($user->sd_id != $id->id) {
                abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
            }
        }
        $this->sekolah = $id;
        $latestTahunAjaran = TahunAjaran::orderBy('tahun_ajaran', 'desc')->first();
        if ($latestTahunAjaran) {
            $this->filterTahunAjaran = $latestTahunAjaran->id;
        }
    }

    public function updating($property): void
    {
        if (in_array($property, ['search', 'filterTahunAjaran', 'filterStatus'])) {
            $this->resetPage();
        }
    }

    public function exportExcel()
    {
        $fileName = 'data_siswa_penjadwalan_' . now()->format('d-m-Y');
				$excel = new SiswaPenjadawalanExport($this->data_siswa, $fileName);
        return $excel->excel();
    }

    // --- LOGIKA GENERATE JADWAL ---
    public function openGenerateModal()
    {
        $this->reset('tanggalGenerate');
        $this->resetErrorBag();
        $this->tanggalGenerate = Carbon::now()->addDays(3)->format('Y-m-d');
        $this->showGenerateModal = true;
    }

    public function generateJadwal()
    {
        $this->validate(['tanggalGenerate' => 'required|date']);
        $tanggal = Carbon::parse($this->tanggalGenerate);
        if ($tanggal->isWeekend()) {
            $this->addError('tanggalGenerate', 'Tanggal yang dipilih tidak boleh hari Sabtu atau Minggu.');
            return;
        }

        $studentsToSchedule = $this->sekolah->siswas()->where('tahun_ajaran_id', $this->filterTahunAjaran)->whereDoesntHave('jadwalPengambilanIjazahs')->get();
        if ($studentsToSchedule->isEmpty()) {
            $this->success('Semua siswa yang difilter sudah memiliki jadwal.');
            $this->showGenerateModal = false;
            return;
        }

        $schedulesToInsert = [];
        foreach ($studentsToSchedule as $siswa) {
            $schedulesToInsert[] = ['siswa_id' => $siswa->id, 'jadwal_pengambilan' => $this->tanggalGenerate, 'status' => 'dijadwalkan', 'created_at' => now(), 'updated_at' => now()];
        }

        if (!empty($schedulesToInsert)) {
            JadwalPengambilanIjazah::insert($schedulesToInsert);
            $this->success('Jadwal berhasil dibuat untuk ' . count($schedulesToInsert) . ' siswa.');
        }
        $this->showGenerateModal = false;
    }

    // --- LOGIKA CRUD SISWA ---
    public function addSiswa()
    {
        $this->reset(['nama', 'nisn', 'kelas', 'addTahunAjaranId']);
        $this->resetErrorBag();
        $this->showAddSiswaModal = true;
    }

    public function saveSiswa()
    {
        $validated = $this->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|numeric|digits_between:10,20|unique:siswas,nisn',
            'kelas' => 'nullable|string|max:20',
            'addTahunAjaranId' => 'required|integer|exists:tahun_ajarans,id',
        ]);
        Siswa::create(['nama' => $validated['nama'], 'nisn' => $validated['nisn'], 'kelas' => $validated['kelas'], 'tahun_ajaran_id' => $validated['addTahunAjaranId'], 'sd_id' => $this->sekolah->id]);
        $this->success('Siswa baru berhasil ditambahkan.');
        $this->showAddSiswaModal = false;
    }

    public function editSiswa(Siswa $siswa)
    {
        $this->editingSiswa = $siswa;
        $this->editNama = $siswa->nama;
        $this->editNisn = $siswa->nisn;
        $this->editKelas = $siswa->kelas;
        $this->editTahunAjaranId = $siswa->tahun_ajaran_id;
        $this->resetErrorBag();
        $this->showEditSiswaModal = true;
    }

    public function updateSiswa()
    {
        $validated = $this->validate([
            'editNama' => 'required|string|max:255',
            'editNisn' => ['required', 'numeric', 'digits_between:10,20', Rule::unique('siswas', 'nisn')->ignore($this->editingSiswa->id)],
            'editKelas' => 'nullable|string|max:20',
            'editTahunAjaranId' => 'required|integer|exists:tahun_ajarans,id',
        ]);
        $this->editingSiswa->update(['nama' => $validated['editNama'], 'nisn' => $validated['editNisn'], 'kelas' => $validated['editKelas'], 'tahun_ajaran_id' => $validated['editTahunAjaranId']]);
        $this->success('Data siswa berhasil diperbarui.');
        $this->showEditSiswaModal = false;
    }

    public function deleteSiswa(Siswa $siswa)
    {
        if ($siswa->jadwalPengambilanIjazahs()->exists()) {
            $this->error('Siswa ini tidak dapat dihapus karena sudah memiliki jadwal.');
            return;
        }
        $siswa->delete();
        $this->success('Siswa berhasil dihapus.');
    }

    // --- LOGIKA KELOLA JADWAL ---
    public function kelolaJadwal(Siswa $siswa)
    {
        $jadwal = $siswa->jadwalPengambilanIjazahs()->first();
        if (!$jadwal) {
            $this->error('Siswa ini belum memiliki jadwal untuk dikelola.');
            return;
        }
        $this->editingJadwal = $jadwal;
        $this->editJadwalTanggal = $jadwal->status === 'diajukan_ulang' && $jadwal->pengajuan_ulang ? Carbon::parse($jadwal->pengajuan_ulang)->format('Y-m-d') : Carbon::parse($jadwal->jadwal_pengambilan)->format('Y-m-d');
        $this->editJadwalStatus = $jadwal->status;
        $this->resetErrorBag();
        $this->dispatch('reset-flatpickr-date', date: $this->editJadwalTanggal);
        $this->showKelolaJadwalModal = true;
    }

    public function updateJadwal()
    {
        $validated = $this->validate([
            'editJadwalTanggal' => 'required|date',
            'editJadwalStatus' => ['required', Rule::in(['dijadwalkan', 'terlewat', 'diajukan_ulang', 'selesai'])],
        ]);

        $tanggal = Carbon::parse($validated['editJadwalTanggal']);
        if ($tanggal->isWeekend()) {
            $this->addError('editJadwalTanggal', 'Tanggal yang dipilih tidak boleh hari Sabtu atau Minggu.');
            return;
        }
        $pengajuanUlang = $this->editingJadwal->pengajuan_ulang;
        if ($this->editingJadwal->status === 'diajukan_ulang' && $validated['editJadwalStatus'] !== 'diajukan_ulang') {
            $pengajuanUlang = null;
        }
        $this->editingJadwal->update(['jadwal_pengambilan' => $validated['editJadwalTanggal'], 'status' => $validated['editJadwalStatus'], 'pengajuan_ulang' => $pengajuanUlang]);
        $this->success('Jadwal siswa berhasil diperbarui.');
        $this->showKelolaJadwalModal = false;
    }

    // --- Logika Modal Impor Excel ---
    public function importExcel()
    {
        $this->reset(['file', 'importTahunAjaranId']);
        $this->resetErrorBag();
        $latestTahunAjaran = TahunAjaran::orderBy('tahun_ajaran', 'desc')->first();
        if ($latestTahunAjaran) {
            $this->importTahunAjaranId = $latestTahunAjaran->id;
        }
        $this->showImportModal = true;
    }

    public function uploadExcel()
    {
        $this->validate(['file' => 'required|mimes:xls,xlsx|max:10240', 'importTahunAjaranId' => 'required|integer|exists:tahun_ajarans,id']);
        try {
            Excel::import(new SiswasImport($this->sekolah->id, $this->importTahunAjaranId), $this->file);
            $this->success('Data siswa berhasil diimpor.');
            $this->showImportModal = false;
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            $this->addError('file', implode('; ', $errorMessages));
            $this->error('Gagal mengimpor: ' . implode('; ', $errorMessages));
        } catch (\Exception $e) {
            $this->error('Terjadi kesalahan saat mengimpor file. Pastikan format sudah benar.');
        }
    }

    public function with(): array
    {
        $siswasQuery = $this->sekolah->siswas()->with(['tahunAjaran', 'jadwalPengambilanIjazahs']);
        $siswasQuery->when($this->search, fn($q) => $q->where(fn($sq) => $sq->where('nama', 'like', "%{$this->search}%")->orWhere('nisn', 'like', "%{$this->search}%")));
        if ($this->filterTahunAjaran) {
            $siswasQuery->where('tahun_ajaran_id', $this->filterTahunAjaran);
            $this->allStudentsScheduled = !$siswasQuery->clone()->whereDoesntHave('jadwalPengambilanIjazahs')->exists();
        } else {
            $this->allStudentsScheduled = false;
        }
        $siswasQuery->when($this->filterStatus, function ($query) {
            if ($this->filterStatus === 'belum_dijadwalkan') {
                $query->whereDoesntHave('jadwalPengambilanIjazahs');
            } else {
                $query->whereHas('jadwalPengambilanIjazahs', fn($q) => $q->where('status', $this->filterStatus));
            }
        });

				$this->data_siswa = $siswasQuery->get();
        return [
            'siswas' => $siswasQuery->orderBy('nama', 'asc')->paginate(15),
            'tahunAjarans' => TahunAjaran::orderBy('tahun_ajaran', 'desc')->get(),
        ];
    }
}; ?>

<div>
  <title>Penjadwalan Ijazah - {{ $sekolah->nama_sd }}</title>
  <div class="p-4 sm:p-6 lg:p-8 space-y-6">
    <div class="flex flex-col md:flex-row justify-between md:items-center gap-4">
      <div>
        <h1 class="text-3xl font-bold text-gray-800"><i class="fa fa-calendar-check mr-2"></i> Penjadwalan Ijazah</h1>
        <p class="mt-1 text-lg text-gray-600">Daftar Siswa dari: <span
            class="font-semibold text-primary">{{ $sekolah->nama_sd }}</span></p>
      </div>
      <div class="flex-shrink-0 flex items-center gap-2">
        <button class="btn btn-info" wire:click="importExcel"><i class="fa fa-file-import"></i> Impor Siswa</button>
        <button class="btn btn-primary" wire:click="addSiswa"><i class="fa fa-user-plus"></i> Tambah Siswa</button>
      </div>
    </div>

    <div class="card bg-base-100 shadow-lg">
      <div class="card-body">
        <div class="flex flex-col md:flex-row justify-between items-end gap-4">
          <div class="w-full md:w-auto flex-grow grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="form-control">
              <label class="label"><span class="label-text">Cari Nama / NISN</span></label>
              <input type="text" placeholder="Ketik untuk mencari..." class="input input-bordered w-full"
                wire:model.live.debounce.300ms="search" />
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Filter Tahun Ajaran</span></label>
              <select class="select select-bordered w-full" wire:model.live="filterTahunAjaran">
                <option value="">Semua Tahun Ajaran</option>
                @foreach ($tahunAjarans as $ta)
                  <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Filter Status Jadwal</span></label>
              <select class="select select-bordered w-full" wire:model.live="filterStatus">
                <option value="">Semua Status</option>
                <option value="belum_dijadwalkan">Belum Dijadwalkan</option>
                <option value="dijadwalkan">Dijadwalkan</option>
                <option value="terlewat">Terlewat</option>
                <option value="diajukan_ulang">Diajukan Ulang</option>
                <option value="selesai">Selesai</option>
              </select>
            </div>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <button class="btn btn-outline btn-success" wire:click="exportExcel"><i class="fa fa-file-export"></i>
            Export
          </button>
          <div class="tooltip"
            data-tip="{{ $allStudentsScheduled ? 'Semua siswa pada tahun ajaran ini sudah punya jadwal' : 'Buat jadwal untuk siswa yang belum punya' }}">
            <button class="btn btn-outline btn-secondary" wire:click="openGenerateModal"
              wire:disabled="{{ $allStudentsScheduled || !$filterTahunAjaran }}">
              <i class="fa fa-cogs"></i>
              Generate
            </button>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="table w-full table-zebra">
            <thead class="bg-base-200">
              <tr>
                <th class="text-nowrap">No.</th>
                <th class="text-nowrap">Nama Siswa</th>
                <th class="text-nowrap">NISN</th>
                <th class="text-nowrap">Jadwal Pengambilan</th>
                <th class="text-nowrap">Status Jadwal</th>
                <th class="text-nowrap text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($siswas as $index => $siswa)
                @php
                  $jadwal = $siswa->jadwalPengambilanIjazahs->first();
                  $statusBadge = [
                      'dijadwalkan' => 'badge-info',
                      'terlewat' => 'badge-warning',
                      'diajukan_ulang' => 'badge-accent',
                      'selesai' => 'badge-success',
                  ];
                @endphp
                <tr class="hover" wire:key="{{ $siswa->id }}">
                  <th>{{ $siswas->firstItem() + $index }}</th>
                  <td class="text-nowrap">{{ $siswa->nama }}</td>
                  <td>{{ $siswa->nisn }}</td>
                  <td class="text-nowrap">
                    @if ($jadwal)
                      {{ \Carbon\Carbon::parse($jadwal->jadwal_pengambilan)->translatedFormat('d M Y') }}
                      @if ($jadwal->status == 'diajukan_ulang' && $jadwal->pengajuan_ulang)
                        <div class="text-xs text-accent tooltip" data-tip="Tanggal Permintaan Wali"><i
                            class="fa-solid fa-bell"></i> Diajukan:
                          {{ \Carbon\Carbon::parse($jadwal->pengajuan_ulang)->translatedFormat('d M Y') }}</div>
                      @endif
                    @else
                      -
                    @endif
                  </td>
                  <td class="text-nowrap">
                    @if ($jadwal)
                      <span
                        class="badge {{ $statusBadge[$jadwal->status] ?? 'badge-ghost' }}">{{ str_replace('_', ' ', $jadwal->status) }}</span>
                    @else
                      <span class="badge badge-ghost">Belum Dijadwalkan</span>
                    @endif
                  </td>
                  <td class="text-center">
                    <x-dropdown-action class="w-max">
                      {{-- Ini akan masuk ke slot $trigger --}}
                      <x-slot name="trigger">
                        <i class="fa fa-ellipsis-v"></i>
                      </x-slot>

                      {{-- Ini akan masuk ke slot $content --}}
                      <x-slot name="content">
                        @if ($jadwal)
                          <li>
                            <button class="px-4 py-2 hover:bg-primary/50 flex items-center gap-2"
                              wire:click="kelolaJadwal({{ $siswa->id }})">Kelola Jadwal</button>
                          </li>
                        @endif
                        <li>
                          <button class="px-4 py-2 hover:bg-warning/50 flex items-center gap-2"
                            wire:click="editSiswa({{ $siswa->id }})">
                            Edit Siswa
                          </button>
                        </li>
                        <li>
                          <button
                            class="px-4 py-2 text-red-500 hover:bg-red-100 flex items-center gap-2 w-full text-left"
                            wire:click="deleteSiswa({{ $siswa->id }})"
                            wire:confirm="Anda yakin ingin menghapus siswa '{{ $siswa->nama }}'?">
                            Hapus
                          </button>
                        </li>
                      </x-slot>
                    </x-dropdown-action>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center py-4 text-gray-500">
                    @if ($search || $filterTahunAjaran || $filterStatus)
                      Tidak ada siswa yang cocok.
                    @else
                      Belum ada data siswa.
                    @endif
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="mt-6">{{ $siswas->links('pagination::daisyui') }}</div>
      </div>
    </div>
  </div>

  {{-- ==================== MODALS ==================== --}}
  <x-modal id="add-siswa-modal" title="Tambah Siswa Baru ke {{ $sekolah->nama_sd }}" wire:model="showAddSiswaModal"
    separator>
    <form wire:submit="saveSiswa">
      <div class="py-4 space-y-4">
        <div class="form-control"><label for="nama" class="label"><span class="label-text">Nama Lengkap
              Siswa</span></label><input type="text" id="nama" placeholder="Masukkan nama siswa"
            class="input input-bordered w-full @error('nama') input-error @enderror" wire:model="nama" />
          @error('nama')
            <span class="text-error text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div class="form-control"><label for="nisn" class="label"><span
              class="label-text">NISN</span></label><input type="number" id="nisn"
            placeholder="Masukkan NISN siswa (hanya angka)"
            class="input input-bordered w-full @error('nisn') input-error @enderror" wire:model="nisn" />
          @error('nisn')
            <span class="text-error text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div class="form-control"><label for="kelas" class="label"><span class="label-text">Kelas Terakhir
              (Opsional)</span></label><input type="text" id="kelas" placeholder="Contoh: VI A"
            class="input input-bordered w-full @error('kelas') input-error @enderror" wire:model="kelas" />
          @error('kelas')
            <span class="text-error text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div class="form-control"><label for="addTahunAjaranId" class="label"><span class="label-text">Tahun Ajaran
              Lulus</span></label><select id="addTahunAjaranId"
            class="select select-bordered w-full @error('addTahunAjaranId') select-error @enderror"
            wire:model="addTahunAjaranId">
            <option value="" disabled>-- Pilih Tahun Ajaran --</option>
            @foreach ($tahunAjarans as $ta)
              <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }}</option>
            @endforeach
          </select>
          @error('addTahunAjaranId')
            <span class="text-error text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>
      </div>
      <div class="modal-action"><button type="button" class="btn"
          wire:click="$set('showAddSiswaModal', false)">Batal</button><button type="submit"
          class="btn btn-primary"><span wire:loading.remove wire:target="saveSiswa">Simpan Siswa</span><span
            wire:loading wire:target="saveSiswa" class="loading loading-spinner"></span></button></div>
    </form>
  </x-modal>

  <x-modal id="edit-siswa-modal" title="Edit Data Siswa" wire:model="showEditSiswaModal" separator>
    @if ($editingSiswa)
      <form wire:submit="updateSiswa">
        <div class="py-4 space-y-4">
          <div class="form-control"><label for="editNama" class="label"><span class="label-text">Nama Lengkap
                Siswa</span></label><input type="text" id="editNama"
              class="input input-bordered w-full @error('editNama') input-error @enderror" wire:model="editNama" />
            @error('editNama')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-control"><label for="editNisn" class="label"><span
                class="label-text">NISN</span></label><input type="number" id="editNisn"
              class="input input-bordered w-full @error('editNisn') input-error @enderror" wire:model="editNisn" />
            @error('editNisn')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-control"><label for="editKelas" class="label"><span class="label-text">Kelas Terakhir
                (Opsional)</span></label><input type="text" id="editKelas"
              class="input input-bordered w-full @error('editKelas') input-error @enderror" wire:model="editKelas" />
            @error('editKelas')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-control"><label for="editTahunAjaranId" class="label"><span class="label-text">Tahun
                Ajaran Lulus</span></label><select id="editTahunAjaranId"
              class="select select-bordered w-full @error('editTahunAjaranId') select-error @enderror"
              wire:model="editTahunAjaranId">
              <option disabled>-- Pilih Tahun Ajaran --</option>
              @foreach ($tahunAjarans as $ta)
                <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }}</option>
              @endforeach
            </select>
            @error('editTahunAjaranId')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
        </div>
        <div class="modal-action"><button type="button" class="btn"
            wire:click="$set('showEditSiswaModal', false)">Batal</button><button type="submit"
            class="btn btn-primary"><span wire:loading.remove wire:target="updateSiswa">Simpan Perubahan</span><span
              wire:loading wire:target="updateSiswa" class="loading loading-spinner"></span></button></div>
      </form>
    @endif
  </x-modal>

  <x-modal id="import-excel-modal" title="Impor Data Siswa dari Excel" wire:model="showImportModal" separator
    boxClass="max-w-2xl">
    <form wire:submit="uploadExcel">
      <div class="alert alert-info"><i class="fa fa-info-circle"></i>
        <div>
          <h3 class="font-bold">Perhatian!</h3>
          <div class="text-xs">Pastikan file Excel Anda memiliki format kolom berikut (header di baris pertama):</div>
        </div>
      </div>
      <div class="overflow-x-auto my-4">
        <table class="table table-bordered table-xs">
          <thead class="bg-base-200">
            <tr>
              <th>Kolom A</th>
              <th>Kolom B</th>
              <th>Kolom C</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Nama Siswa</strong> (Wajib)</td>
              <td><strong>NISN</strong> (Wajib, Unik)</td>
              <td><strong>Kelas</strong> (Opsional)</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="form-control mb-4"><label for="importTahunAjaranId" class="label"><span class="label-text">Pilih
            Tahun Ajaran untuk data ini</span></label><select id="importTahunAjaranId"
          class="select select-bordered w-full @error('importTahunAjaranId') select-error @enderror"
          wire:model="importTahunAjaranId">
          <option value="" disabled>-- Pilih Tahun Ajaran --</option>
          @foreach ($tahunAjarans as $ta)
            <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }}</option>
          @endforeach
        </select>
        @error('importTahunAjaranId')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="py-4" x-data="{ isUploading: false, progress: 0, isDragging: false }" x-on:livewire-upload-start="isUploading = true"
        x-on:livewire-upload-finish="isUploading = false; progress = 0"
        x-on:livewire-upload-error="isUploading = false; progress = 0"
        x-on:livewire-upload-progress="progress = $event.detail.progress">
        <div
          class="relative flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-lg cursor-pointer bg-base-200 hover:bg-base-300 transition-colors"
          x-on:dragover.prevent="isDragging = true" x-on:dragleave.prevent="isDragging = false"
          x-on:drop="isDragging = false" x-bind:class="{ 'border-primary': isDragging }">
          <input type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" wire:model="file" />
          <div class="flex flex-col items-center justify-center text-center pointer-events-none">
            @if ($file && is_object($file) && method_exists($file, 'getClientOriginalName'))
              <i class="fa-solid fa-file-excel text-5xl text-success mb-3"></i>
              <p class="mb-2 text-sm font-semibold">{{ $file->getClientOriginalName() }}</p>
              <p class="text-xs text-gray-500">Ukuran: {{ round($file->getSize() / 1024, 2) }} KB</p><span
                class="text-xs text-info underline mt-2">Klik atau seret file lain untuk mengganti</span>
            @else
              <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-400 mb-3"></i>
              <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk memilih</span> atau seret
                file ke sini</p>
              <p class="text-xs text-gray-500">XLS, XLSX (MAX. 10MB)</p>
            @endif
          </div>
        </div>
        <div x-show="isUploading" class="w-full bg-gray-200 rounded-full h-2.5 mt-4">
          <div class="bg-primary h-2.5 rounded-full" :style="`width: ${progress}%`"></div>
        </div>
        @error('file')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="modal-action"><button type="button" class="btn"
          wire:click="$set('showImportModal', false)">Batal</button><button type="submit" class="btn btn-primary"
          @if (!$file || !$importTahunAjaranId) disabled @endif><span wire:loading.remove
            wire:target="uploadExcel, file">Proses Impor</span><span wire:loading wire:target="uploadExcel, file"
            class="loading loading-spinner"></span></button></div>
    </form>
  </x-modal>

  <x-modal id="generate-jadwal-modal" title="Generate Jadwal Pengambilan Ijazah" wire:model="showGenerateModal"
    separator>
    <p class="text-sm mb-4">Pilih satu tanggal untuk menjadwalkan semua siswa (yang belum punya jadwal) dari tahun
      ajaran yang sedang difilter.</p>
    <form wire:submit="generateJadwal">
      <div class="form-control">
        <label for="tanggalGenerate" class="label"><span class="label-text">Tanggal Pengambilan</span></label>
        <div wire:ignore x-data x-init="flatpickr($refs.input, { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd F Y', minDate: 'today', defaultDate: @js($tanggalGenerate), onChange: function(selectedDates, dateStr) { @this.set('tanggalGenerate', dateStr); } });">
          <input x-ref="input" type="text" placeholder="Pilih tanggal..."
            class="input input-bordered w-full @error('tanggalGenerate') input-error @enderror" />
        </div>
        @error('tanggalGenerate')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="modal-action"><button type="button" class="btn"
          wire:click="$set('showGenerateModal', false)">Batal</button><button type="submit"
          class="btn btn-primary"><span wire:loading.remove wire:target="generateJadwal">Generate Jadwal</span><span
            wire:loading wire:target="generateJadwal" class="loading loading-spinner"></span></button></div>
    </form>
  </x-modal>

  <x-modal id="kelola-jadwal-modal" title="Kelola Jadwal Siswa" wire:model="showKelolaJadwalModal" separator>
    @if ($editingJadwal)
      <p class="text-sm">Anda sedang mengelola jadwal untuk: <strong
          class="text-primary">{{ $editingJadwal->siswa->nama }}</strong></p>
      @if ($editingJadwal->status == 'diajukan_ulang' && $editingJadwal->pengajuan_ulang)
        <div class="alert alert-accent mt-4"><i class="fa-solid fa-bell"></i><span>Wali murid mengajukan pengambilan
            pada tanggal:
            <strong>{{ \Carbon\Carbon::parse($editingJadwal->pengajuan_ulang)->translatedFormat('d F Y') }}</strong></span>
        </div>
      @endif
      <form wire:submit="updateJadwal" class="mt-4">
        <div class="py-4 space-y-4">
          <div class="form-control">
            <label for="editJadwalTanggal" class="label"><span class="label-text">Tanggal Pengambilan
                Baru</span></label>
            <div wire:ignore x-data="{
                init() {
                    const picker = flatpickr(this.$refs.input, {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd F Y',
                        minDate: 'today',
                        defaultDate: @js($editJadwalTanggal),
                        onChange: (selectedDates, dateStr) => { @this.set('editJadwalTanggal', dateStr); }
                    });
                    Livewire.on('reset-flatpickr-date', (newDate) => { picker.setDate(newDate, true); });
                }
            }" x-init="init()">
              <input x-ref="input" type="text"
                class="input input-bordered w-full @error('editJadwalTanggal') input-error @enderror" />
            </div>
            @error('editJadwalTanggal')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-control">
            <label for="editJadwalStatus" class="label"><span class="label-text">Ubah Status Jadwal</span></label>
            <select id="editJadwalStatus"
              class="select select-bordered w-full @error('editJadwalStatus') select-error @enderror"
              wire:model="editJadwalStatus">
              <option value="dijadwalkan">Dijadwalkan</option>
              <option value="terlewat">Terlewat</option>
              <option value="diajukan_ulang">Diajukan Ulang</option>
              <option value="selesai">Selesai</option>
            </select>
            @error('editJadwalStatus')
              <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
        </div>
        <div class="modal-action"><button type="button" class="btn"
            wire:click="$set('showKelolaJadwalModal', false)">Batal</button><button type="submit"
            class="btn btn-primary"><span wire:loading.remove wire:target="updateJadwal">Simpan Jadwal</span><span
              wire:loading wire:target="updateJadwal" class="loading loading-spinner"></span></button></div>
      </form>
    @endif
  </x-modal>
</div>
