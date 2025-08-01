<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SiswasImport implements ToModel, WithStartRow, WithValidation
{
    private $sd_id;
    private $tahun_ajaran_id;

    // Constructor sekarang menerima sd_id DAN tahun_ajaran_id
    public function __construct(int $sd_id, int $tahun_ajaran_id)
    {
        $this->sd_id = $sd_id;
        $this->tahun_ajaran_id = $tahun_ajaran_id;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Siswa([
            'nama'            => trim($row[0]), // Kolom A
            'nisn'            => trim($row[1]), // Kolom B
            'kelas'           => trim($row[2]) ?? null, // Kolom C
            'tahun_ajaran_id' => $this->tahun_ajaran_id, // Gunakan ID dari constructor
            'sd_id'           => $this->sd_id,
        ]);
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2; // Mulai dari baris ke-2
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            '0' => 'required|string', // Kolom A (Nama)
            '1' => 'required|string|unique:siswas,nisn', // Kolom B (NISN), unik
        ];
    }
    
    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            '0.required' => 'Kolom Nama (A) tidak boleh kosong.',
            '1.required' => 'Kolom NISN (B) tidak boleh kosong.',
            '1.unique'   => 'NISN di kolom B sudah ada di database.',
        ];
    }
}