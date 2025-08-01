<?php

use App\Models\ActivityLog;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[On('resetPagination')]
    public function resetPagination()
    {
        $this->resetPage();
    }

    public function clearToday()
    {
        ActivityLog::whereDate('timestamp', now()->toDateString())->delete();
    }

    public function clearThisWeek()
    {
        ActivityLog::whereBetween('timestamp', [now()->startOfWeek(), now()->endOfWeek()])->delete();
    }

    public function clearThisMonth()
    {
        ActivityLog::whereMonth('timestamp', now()->month)->whereYear('timestamp', now()->year)->delete();
    }

    public function clearAll()
    {
        ActivityLog::truncate();
    }

    public function with()
    {
        return [
            'logs' => ActivityLog::query()
                ->when(
                    $this->search,
                    fn($query) => $query
                        ->where('username', 'like', '%' . $this->search . '%')
                        ->orWhere('role', 'like', '%' . $this->search . '%')
                        ->orWhere('page_visited', 'like', '%' . $this->search . '%'),
                )
                ->latest('timestamp')
                ->paginate(10),
        ];
    }
};
?>

<div class="space-y-6">
  <div class="card">
    <div class="card-body">
      <h2 class="card-title text-lg font-semibold">Log Aktivitas Pengguna</h2>

      <div class="flex flex-wrap gap-2 items-center mb-4">
        {{-- Tombol Clear --}}
        <button class="btn btn-sm btn-error" wire:click="clearToday" wire:loading.attr="disabled">
          <i class="fa fa-trash"></i> Hapus Hari Ini
        </button>
        <button class="btn btn-sm btn-warning" wire:click="clearThisWeek" wire:loading.attr="disabled">
          <i class="fa fa-trash"></i> Hapus Minggu Ini
        </button>
        <button class="btn btn-sm btn-warning" wire:click="clearThisMonth" wire:loading.attr="disabled">
          <i class="fa fa-trash"></i> Hapus Bulan Ini
        </button>
        <button class="btn btn-sm btn-outline" wire:click="clearAll" wire:loading.attr="disabled">
          <i class="fa fa-ban"></i> Hapus Semua
        </button>
      </div>

      <div class="flex items-center w-full">
        <input type="text" wire:model.debounce.500ms="search" placeholder="Cari username, role, atau halaman..."
          class="input input-bordered w-full" />
      </div>
    </div>



    <div class="overflow-x-auto">
      <table class="table w-full">
        <thead>
          <tr class="bg-base-200 text-base-content">
            <th>#</th>
            <th>Username</th>
            <th>Role</th>
            <th>Page Visited</th>
            <th>IP Address</th>
            <th>Timestamp</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($logs as $index => $log)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $log->username }}</td>
              <td>{{ $log->role }}</td>
              <td>{{ $log->page_visited }}</td>
              <td>{{ $log->ip_address }}</td>
              <td>{{ $log->timestamp->format('d M Y H:i:s') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-gray-500">Belum ada aktivitas</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      {{ $logs->links('pagination::daisyui') }}
    </div>
  </div>
