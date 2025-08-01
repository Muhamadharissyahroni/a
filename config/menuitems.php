<?php

return [
    /**
     * Setiap item dalam array ini adalah satu baris di sidebar.
     * 'segment' akan digunakan dengan wildcard (*) untuk mencocokkan URL.
     * 'role' (opsional) bisa berupa string atau array untuk membatasi akses.
     */
    [
        'route' => 'admin.dashboard',
        'segment' => 'admin',
        'icon' => 'fa-duotone fa-solid fa-house',
        'text' => 'Dashboard',
    ],
    [
        'route' => 'landing',
        'segment' => '/',
        'icon' => 'fa fa-globe',
        'text' => 'Daftar Jadwalan',
    ],
    [
        'route' => 'admin.settings.index',
        'segment' => 'admin/settings',
        'icon' => 'fa fa-cogs',
        'text' => 'Pengaturan',
        'role' => ['superadmin'],
    ],
];
