<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Siswa
 * 
 * @property int $id
 * @property string $nama
 * @property string $nisn
 * @property string|null $kelas
 * @property int $sd_id
 * @property int $tahun_ajaran_id
 * @property int|null $wali_siswa_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property DaftarSd $daftar_sd
 * @property TahunAjaran $tahun_ajaran
 * @property UsersWaliSiswa|null $users_wali_siswa
 * @property Collection|JadwalPengambilanIjazah[] $jadwal_pengambilan_ijazahs
 *
 * @package App\Models
 */
class Siswa extends Model
{
	protected $table = 'siswas';

	protected $casts = [
		'sd_id' => 'int',
		'tahun_ajaran_id' => 'int',
		'wali_siswa_id' => 'int'
	];

	protected $fillable = [
		'nama',
		'nisn',
		'kelas',
		'sd_id',
		'tahun_ajaran_id',
	];

	public function daftarSd()
	{
		return $this->belongsTo(DaftarSd::class, 'sd_id');
	}

	public function tahunAjaran()
	{
		return $this->belongsTo(TahunAjaran::class);
	}

	public function users_wali_siswa()
	{
		return $this->hasOne(UsersWaliSiswa::class, 'siswa_id');
	}

	public function jadwalPengambilanIjazahs()
	{
		return $this->hasMany(JadwalPengambilanIjazah::class);
	}
}
