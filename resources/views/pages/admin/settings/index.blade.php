<?php
use Livewire\Volt\Component;

new class extends Component {
    public $activeTab = 'users';

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'users') {
            $this->redirect(route('admin.settings.index'), navigate: true);
        }
    }
};
?>

<div>
  <title>Pengaturan Sistem - {{ config('app.name', 'Laravel') }}</title>

  <div class="p-4 sm:p-6 lg:p-8">
    {{-- Header Utama --}}
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
      <h1 class="text-3xl font-bold text-gray-800">
        <i class="fa fa-cogs mr-2"></i>Pengaturan Sistem
      </h1>
    </div>

    {{-- Tabs Lifted --}}
    <div role="tablist" class="tabs tabs-lifted tabs-md md:tabs-lg">
      {{-- Tab 1 --}}
      <a role="tab" @class(['tab md:text-sm text-xs flex gap-3 items-center m-0', 'tab-active' => $activeTab === 'users']) wire:click="switchTab('users')">
        <i class="fa fa-users"></i>
        <span class="hidden md:inline">
          Manajemen Pengguna
        </span>
      </a>

      {{-- Tab 2 --}}
      <a role="tab" @class(['tab md:text-sm text-xs flex gap-3 items-center m-0', 'tab-active' => $activeTab === 'school']) wire:click="switchTab('school')">
        <i class="fa fa-school"></i>
        <span class="hidden md:inline">List Sekolah</span>
      </a>

      {{-- Tab 3 --}}
      <a role="tab" @class(['tab md:text-sm text-xs flex gap-3 items-center m-0', 'tab-active' => $activeTab === 'activity']) wire:click="switchTab('activity')">
        <i class="fa fa-history"></i>
        <span class="hidden md:inline">Log Aktifitas</span>
      </a>

      {{-- Tab 4 --}}
      <a role="tab" @class(['tab md:text-sm text-xs flex gap-3 items-center m-0', 'tab-active' => $activeTab === 'system']) wire:click="switchTab('system')">
        <i class="fa fa-cog"></i>
        <span class="hidden md:inline">Aksi Sistem</span>
      </a>
    </div>
    {{-- Konten Tab --}}
    <div class="bg-base-100 m-0 p-0 md:p-4">
      @if ($activeTab === 'users')
        <livewire:admin.settings.user-management :key="$activeTab === 'users' ? now()->timestamp : 'users'" />
      @elseif($activeTab === 'school')
        <livewire:admin.settings.school :key="$activeTab === 'school' ? now()->timestamp : 'school'" />
      @elseif($activeTab === 'system')
        <livewire:admin.settings.system-actions :key="$activeTab === 'system' ? now()->timestamp : 'system'" />
      @elseif($activeTab === 'activity')
        <livewire:admin.settings.activity-log :key="$activeTab === 'activity' ? now()->timestamp : 'activity'" />
      @endif
    </div>

  </div>
</div>
