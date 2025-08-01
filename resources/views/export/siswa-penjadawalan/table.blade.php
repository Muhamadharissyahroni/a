<table class="table table-zebra w-full">
  <thead>
    <tr>
      <th class="text-nowrap">No.</th>
      <th class="text-nowrap">Nama Siswa</th>
      <th class="text-nowrap">NISN</th>
      <th class="text-nowrap">Jadwal Pengambilan</th>
      <th class="text-nowrap">Status Jadwal</th>
      <th class="text-nowrap">Status</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($data as $siswa)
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
        <th>{{ $loop->iteration }}</th>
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
<td></td>
      </tr>
    @endforeach
  </tbody>
</table>
