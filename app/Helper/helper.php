<?php
use Illuminate\Support\Str;

if (!function_exists('format_rupiah')) {
    function format_rupiah($value, $default = '-')
    {
        if ($value === null || $value == 0) {
            return $default;
        }
        return 'Rp. ' . number_format($value, 0, ',', '.');
    }
}

if (!function_exists('formatNumberShort')) {
    function formatNumberShort($number)
    {
        if ($number >= 1000000000) {
            return round($number / 1000000000, 1) . 'M'; // Miliar
        } elseif ($number >= 1000000) {
            return round($number / 1000000, 1) . 'JT'; // Juta
        } elseif ($number >= 1000) {
            return round($number / 1000, 1) . 'K'; // Ribu
        }

        return $number;
    }
}

if (!function_exists('generateSidebar')) {
    function generateSidebar($basePath = null)
    {
        if ($basePath === null) {
            $basePath = app_path('Geomlive/Pages');
        }
        $menus = [];

        foreach (scandir($basePath) as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $fullPath = $basePath . DIRECTORY_SEPARATOR . $item;

            if (is_dir($fullPath)) {
                $menus[$item] = [];
                foreach (scandir($fullPath) as $file) {
                    if (str_ends_with($file, '.php')) {
                        $name = pathinfo($file, PATHINFO_FILENAME);
                        $slug = Str::slug($name);
                        $menus[$item][$name] = [
                            'slug' => $slug,
                            'role' => $item === 'Admin' ? 'admin' : 'all',
                        ];
                    }
                }
            } elseif (str_ends_with($item, '.php')) {
                $name = pathinfo($item, PATHINFO_FILENAME);
                $slug = Str::slug($name);
                $menus[$name] = [
                    'slug' => $slug,
                    'role' => 'all',
                ];
            }
        }

        return $menus;
    }
}