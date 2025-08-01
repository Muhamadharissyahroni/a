<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

$routes = [
    'guest' => [
        'middleware' => ['guest:admin'],
        'uris' => [
            // Login
            [
                'route' => 'login',
                'name' => 'login',
                'component' => 'pages.admin.auth.login',
            ],
        ],
    ],
    'auth' => [
        'middleware' => ['auth:admin', 'role:admin,superadmin,operator'],
        'uris' => [
            // Dashboard
            [
                'route' => '/',
                'name' => 'dashboard',
                'component' => 'pages.admin.dashboard',
            ],

            // Penjadwalan' admin
            [
                'route' => '/penjadwalan-ijazah/{id}',
                'name' => 'penjadwalan-ijazah.index',
                'component' => 'pages.admin.penjadwalan-ijazah.index',
            ],
            [
                'route' => '/penjadwalan-ijazah/create',
                'name' => 'penjadwalan-ijazah.create',
                'component' => 'pages.admin.penjadwalan-ijazah.create',
            ],
            [
                'route' => '/penjadwalan-ijazah/show/{id}',
                'name' => 'penjadwalan-ijazah.show',
                'component' => 'pages.admin.penjadwalan-ijazah.show',
            ],
            [
                'route' => '/penjadwalan-ijazah/edit/{id}',
                'name' => 'penjadwalan-ijazah.edit',
                'component' => 'pages.admin.penjadwalan-ijazah.edit',
            ],

            // Pengaturan
            [
                'route' => 'settings',
                'name' => 'settings.index',
                'component' => 'pages.admin.settings.index',
            ],

            // Profile
            [
                'route' => 'profile',
                'name' => 'profile',
                'component' => 'pages.profile',
            ],
        ],
    ],
];

// Prefix Route: admin
Route::prefix('admin')
    ->name('admin.')
    ->group(function () use ($routes) {
        foreach ($routes as $group) {
            foreach ($group['uris'] as $url) {
                if (!isset($url['route']) || !isset($url['name'])) continue;
                $middleware = $url['middleware'] ?? $group['middleware'];
                Route::middleware($middleware)->group(function () use ($url) {
                    if (isset($url['class'])) {
                        Route::get($url['route'], $url['class'])->name($url['name']);
                    } else {
                        Volt::route($url['route'], $url['component'])->name($url['name']);
                    }
                });
            }
        }
    });
