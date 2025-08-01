<?php

namespace App\Models\Traits;

/**
 * Trait ini menyediakan local scope 'search' yang dapat digunakan kembali
 * untuk model-model yang memiliki kolom nik, no_kk, dan nama.
 */
trait Searchable
{
    /**
     * Scope untuk melakukan pencarian berdasarkan NIK, No. KK, atau Nama.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $term
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $term)
    {
        // Jika term pencarian kosong, kembalikan query aslinya tanpa modifikasi.
        if (empty($term)) {
            return $query;
        }

        // Bungkus query dalam klausa where() untuk mengelompokkan kondisi OR
        // dan mencegahnya bentrok dengan klausa where() lain di luar scope ini.
        return $query->where(function ($q) use ($term) {
            // Siapkan term pencarian untuk digunakan dengan LIKE
            $searchTerm = "%$term%";

            // Lakukan pencarian berdasarkan Nis, Nisn dan Nama
            $q->where('nis', 'like', $searchTerm)
                ->orWhere('nisn', 'like', $searchTerm)
                ->orWhere('nama', 'like', $searchTerm);

        });
    }
}
