<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TahunAjaran
 * 
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Siswa[] $siswas
 *
 * @package App\Models
 */
class TahunAjaran extends Model
{
	protected $table = 'tahun_ajarans';

	protected $guarded = [
		'id'
	];

	public function siswas()
	{
		return $this->hasMany(Siswa::class);
	}
}
