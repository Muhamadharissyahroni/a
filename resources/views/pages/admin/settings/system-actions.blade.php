<?php

use Livewire\Volt\Component;
use Spatie\DbDumper\Databases\MySql;
use Illuminate\Support\Facades\File;
use Masmerise\Toaster\Toastable;

new class extends Component {
    use Toastable;

    public function backupDatabase()
    {
        try {
            $fileName = 'backup-db-' . now()->format('Y-m-d_H-i-s') . '.sql';
            $path = storage_path("app/backups/$fileName");
            File::ensureDirectoryExists(dirname($path));

            MySql::create()
            ->setDbName(config('database.connections.mysql.database'))
            ->setUserName(config('database.connections.mysql.username'))
            ->setDumpBinaryPath(config('database.connections.mysql.dump_binary_path'))
            ->setPassword(config('database.connections.mysql.password'))->dumpToFile($path);

            $this->success('Backup Database Berhasil');
            return response()->download($path)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            $this->error('Backup Database Gagal: ' . $e->getMessage());
        }
    }

    public function backupWebsite()
    {
        // Peringatan: Proses ini bisa sangat berat untuk situs besar.
        $this->info('Proses backup website dimulai, ini mungkin memakan waktu...', ['timer' => 5000]);

        try {
            $rootPath = base_path();
            $zipFileName = 'backup-website-' . now()->format('Y-m-d_H-i-s') . '.zip';
            $zipPath = storage_path("app/backups/$zipFileName");
            File::ensureDirectoryExists(dirname($zipPath));

            $zip = new ZipArchive();
            $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);

            foreach ($files as $file) {
                // Abaikan folder-folder berat dan tidak perlu
                $exclude = ['/vendor/', '/node_modules/', '/storage/framework/', '/storage/logs/', '/storage/app/backups/'];
                if (Str::contains($file->getRealPath(), $exclude)) {
                    continue;
                }

                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if ($file->isDir()) {
                    $zip->addEmptyDir($relativePath);
                } elseif ($file->isFile()) {
                    $zip->addFile($filePath, $relativePath);
                }
            }
            $zip->close();

            $this->success('Backup Website Berhasil');
            return response()->download($zipPath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            $this->error('Backup Website Gagal: ' . $e->getMessage());
        }
    }
}; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="card bg-base-100 shadow">
    <div class="card-body items-center text-center">
      <i class="fa fa-database text-4xl text-error mb-2"></i>
      <h2 class="card-title">Backup Database</h2>
      <p>Unduh salinan file SQL dari seluruh database.</p>
      <div class="card-actions">
        <button class="btn btn-error text-white" wire:click="backupDatabase"
          wire:confirm="Anda yakin ingin membuat dan mengunduh backup database sekarang?">
          {{-- State Default (tidak sedang loading) --}}
          <span wire:loading.remove wire:target="backupDatabase">
            <i class="fa fa-download mr-2"></i> Unduh Backup
          </span>

          {{-- State Loading (saat proses berjalan) --}}
          <span wire:loading wire:target="backupDatabase">
            <span class="loading loading-spinner loading-sm"></span>
            Memproses...
          </span>
        </button>
      </div>
    </div>
  </div>
  <div class="card bg-base-100 shadow">
    <div class="card-body items-center text-center">
      <i class="fa fa-folder-open text-4xl text-warning mb-2"></i>
      <h2 class="card-title">Backup Website</h2>
      <p>Unduh salinan ZIP dari semua file aplikasi.</p>
      <div class="card-actions">
        <button class="btn btn-warning text-white" wire:click="backupWebsite"
          wire:confirm="PERINGATAN!\n\nProses ini bisa sangat berat dan memakan waktu. Anda yakin ingin melanjutkan?">
          {{-- State Default (tidak sedang loading) --}}
          <span wire:loading.remove wire:target="backupWebsite">
            <i class="fa fa-download mr-2"></i> Unduh Backup
          </span>

          {{-- State Loading (saat proses berjalan) --}}
          <span wire:loading wire:target="backupWebsite">
            <span class="loading loading-spinner loading-sm"></span>
            Memproses...
          </span>
        </button>
      </div>
    </div>
  </div>
</div>
