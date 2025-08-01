<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class JadwalPengambilanIjazah
 * 
 * @property int $id
 * @property int $siswa_id
 * @property Carbon $jadwal_pengambilan
 * @property string $status
 * @property Carbon|null $pengajuan_ulang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Siswa $siswa
 *
 * @package App\Models
 */
class JadwalPengambilanIjazah extends Model
{
	protected $table = 'jadwal_pengambilan_ijazahs';

	protected $casts = [
		'siswa_id' => 'int',
		'jadwal_pengambilan' => 'datetime',
		'pengajuan_ulang' => 'datetime'
	];

	protected $fillable = [
		'siswa_id',
		'jadwal_pengambilan',
		'status',
		'pengajuan_ulang'
	];

	public function siswa()
	{
		return $this->belongsTo(Siswa::class);
	}
}
