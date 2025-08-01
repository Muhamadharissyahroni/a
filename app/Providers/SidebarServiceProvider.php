<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\DaftarSd;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth; // Penting untuk mendapatkan user yang login

class SidebarServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // 1. Ambil struktur menu dasar dari file konfigurasi.
            $menu = config('menuitems');

            // 2. Cek apakah ada user yang login dengan guard 'admin'.
            $user = Auth::guard('admin')->user();
            
            // Jika tidak ada user yang login, jangan lakukan apa-apa.
            if (!$user) {
                $view->with('menuItems', collect($menu));
                return;
            }

            // 3. Siapkan blok menu dinamis berdasarkan peran user.
            $dynamicMenu = [];
            if ($user->role === 'superadmin') {
                $dynamicMenu = $this->getSuperAdminSchoolMenu();
            } elseif (in_array($user->role, ['admin', 'operator']) && $user->sd_id) {
                $dynamicMenu = $this->getOperatorSchoolMenu($user);
            }
            
            // 4. Jika blok menu dinamis tidak kosong, injeksikan ke posisi yang tepat.
            if (!empty($dynamicMenu)) {
                $menu = $this->injectMenu($menu, $dynamicMenu, 'landing');
            }

            // 5. Kirim data menu yang sudah final ke semua view.
            $view->with('menuItems', collect($menu));
        });
    }

    /**
     * Membuat grup menu COLLAPSE untuk Superadmin.
     *
     * @return array
     */
    private function getSuperAdminSchoolMenu(): array
    {
        if (!Schema::hasTable('daftar_sds')) return [];

        $sds = DaftarSd::orderBy('nama_sd')->get();
        if ($sds->isEmpty()) return [];

        $children = $sds->map(fn($sd) => [
            'route' => 'admin.penjadwalan-ijazah.index',
            'params' => ['id' => str($sd->id)],
            'segment' => "admin/penjadwalan-ijazah/{$sd->id}",
            'text' => $sd->nama_sd,
            'icon' => 'fa fa-calendar-days',
        ])->toArray();

        return [
            'text' => 'Daftar Penjadwalan Ijazah',
            'icon' => 'fa fa-certificate',
            'segment' => 'admin/penjadwalan-ijazah/*',
            'children' => $children,
            'role' => ['superadmin'],
        ];
    }

    /**
     * Membuat item menu TUNGGAL untuk Operator/Admin.
     *
     * @param \App\Models\UsersAdmin $user
     * @return array
     */
    private function getOperatorSchoolMenu($user): array
    {
        // Eager load relasi daftarSd untuk efisiensi
        $user->load('daftarSd');

        // Jika user tidak terhubung ke sekolah atau sekolahnya tidak ada, jangan tampilkan menu.
        if (!$user->daftarSd) {
            return [];
        }

        // Kembalikan struktur item menu tunggal.
        return [
            'route' => 'admin.penjadwalan-ijazah.index',
            'params' => ['id' => $user->sd_id],
            'segment' => "admin/penjadwalan-ijazah/{$user->sd_id}", // Segment dibuat lebih umum untuk admin/operator
            'text' => $user->daftarSd->nama_sd, // Teks menu adalah nama sekolahnya
            'icon' => 'fa fa-calendar-check', // Ikon yang berbeda untuk menandakan akses langsung
            'role' => ['admin', 'operator'],
        ];
    }
    
    /**
     * Menginjeksikan satu item menu ke dalam array menu utama.
     * (Fungsi ini tidak berubah)
     */
    private function injectMenu(array $menu, array $itemToInject, string $afterRoute): array
    {
        $targetIndex = -1;
        foreach ($menu as $index => $item) {
            if (isset($item['route']) && $item['route'] === $afterRoute) {
                $targetIndex = $index;
                break;
            }
        }
        
        if ($targetIndex !== -1) {
            array_splice($menu, $targetIndex + 1, 0, [$itemToInject]);
        } else {
            $menu[] = $itemToInject;
        }

        return $menu;
    }
}