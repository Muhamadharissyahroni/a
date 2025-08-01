<?php
use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;
/**
 * wali_siswa Routes
 */

$routes = [
    'guest' => [
        'middleware' => ['guest:wali_siswa'],
        'uris' => [
            // Login
            [
                'route' => 'login',
                'name' => 'login',
                'component' => 'pages.wali-siswa.auth.login-wali-siswa',
            ],

            // Register
            [
                'route' => 'register',
                'name' => 'register',
                'component' => 'pages.wali-siswa.auth.register-wali-siswa',
            ],

            // Forgot Password
            [
                'route' => 'forgot-password',
                'name' => 'password.request',
                'component' => 'pages.wali-siswa.auth.forgot-password',
            ],

            // Reset Password
            [
                'route' => 'reset-password/{token}',
                'name' => 'password.reset',
                'component' => 'pages.wali-siswa.auth.reset-password',
            ],
        ],
    ],
    'auth' => [
        'middleware' => ['auth:wali_siswa'],
        'uris' => [
            // Dashboard
            [
                'route' => '/',
                'name' => 'dashboard',
                'component' => 'pages.wali-siswa.dashboard',
            ],
        ],
    ],
];

// Prefix Route: wali_siswa
Route::prefix('wali-siswa')
    ->name('wali-siswa.')
    ->group(function () use ($routes) {
        foreach ($routes as $group) {
            Route::middleware($group['middleware'])->group(function () use ($group) {
                foreach ($group['uris'] as $url) {
                    if (isset($url['class'])) {
                        Route::get($url['route'], $url['class'])->name($url['name']);
                    } else {
                        Volt::route($url['route'], $url['component'])->name($url['name']);
                    }
                }
            });
        }
    });
