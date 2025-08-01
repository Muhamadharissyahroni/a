<div>
    <title>Report</title>
    <div class="breadcrumbs text-sm mt-4">
        <ul>
            <li>
                <button wire:navigate href="{{ route('report') }}"
                    class="rounded-full font-semibold capitalize link link-hover">
                    <i class="fa fa-share-from-square mr-1"></i>
                    Report
                </button>
            </li>
        </ul>
    </div>
    <div class="divider my-1"></div>
    <div class="flex justify-between mb-4 items-center">
        <div>
            <h1 class="text-3xl font-bold">Report (Laporan)</h1>
            <p class="text-sm">Pengelolahan laporan import excel atau pdf</p>
        </div>
    </div>

    <div class="mb-4">
        <div class="space-y-4">
            {{-- Filter Section --}}
            <div class="card p-4 bg-white shadow rounded-box">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                    {{-- Jenis Report --}}
                    <div>
                        <label class="label">Jenis Report</label>
                        <select wire:model.lazy="jenisReport" class="select select-bordered w-full">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                            <option value="semua">Semua</option>
                        </select>
                    </div>

                    {{-- Date --}}
                    <div>
                        <div x-data x-init="
                        flatpickr($refs.rangeInput, {
                        mode: 'range',
                        dateFormat: 'Y-m-d',
                        onChange: function(selectedDates) {
                            if (selectedDates.length === 2) {
                            @this.set('tanggalAwal', selectedDates[0].toISOString().slice(0,10));
                            @this.set('tanggalAkhir', selectedDates[1].toISOString().slice(0,10));
                            }
                        }
                        });
                    ">
                            <label class="label">Tanggal Dari - Sampai</label>
                            <input x-ref="rangeInput" type="text" class="input input-bordered w-full"
                                placeholder="Pilih rentang tanggal" />
                        </div>
                    </div>

                    {{-- Created By --}}
                    <div>
                        <label class="label">Dibuat Oleh</label>
                        <select wire:model.lazy="createdBy" class="select select-bordered w-full">
                            <option value="">-- Semua User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Tombol Generate --}}
            <div class="mt-4">
                <button wire:click="generateReport" class="btn btn-primary" @disabled(!$this->isInputValid)>
                    Generate
                </button>
            </div>

            {{-- Error Message --}}
            @error('generateError')
                <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <div class="divider"></div>
        {{-- Report Data Table --}}
        @if($isGenerated)
            @if(count($reportData) > 0)
                <div class="card bg-white shadow rounded-box p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold">Data Report</h2>
                        <div class="flex gap-2">
                            <button wire:click="export('excel')" class="btn btn-light">
                                <div class="w-10 h-10flex items-center justify-center">
                                    <img src="{{ asset('icon/excel-icon.png') }}" alt="" draggable="false"
                                        class="w-11 h-11 object-cover">
                                </div>
                                <span class="hidden md:block">Export Excel</span>
                            </button>
                            <button wire:click="export('pdf')" class="btn btn-light">
                                <div class="w-10 h-10flex items-center justify-center">
                                    <img src="{{ asset('icon/pdf-icon.jpg') }}" alt="" draggable="false"
                                        class="w-8 h-8 rounded-lg object-cover">
                                </div>
                                <span class="hidden md:block">Export PDF</span>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr>
                                    <th>Tipe</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $item)
                                    <tr>
                                        <td class="whitespace-nowrap">{{ $item['tipe'] }}</td>
                                        <td class="whitespace-nowrap">{{ $item['tanggal'] }}</td>
                                        <td class="whitespace-nowrap">Rp {{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                                        <td>{{ $item['created_by'] }}</td>
                                        <td>{{ $item['keterangan'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="alert alert-warning">
                    Tidak ada data ditemukan untuk filter tersebut.
                </div>
            @endif
        @endif
    </div>
</div>