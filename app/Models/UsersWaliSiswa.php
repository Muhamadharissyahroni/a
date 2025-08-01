<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
/**
 * Class UsersWaliSiswa
 * 
 * @property int $id
 * @property string $nama_wali
 * @property string $email
 * @property string $password
 * @property int $siswa_id
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Siswa $siswa
 *
 * @package App\Models
 */
class UsersWaliSiswa extends Authenticatable
{
	protected $table = 'users_wali_siswas';

	protected $casts = [
		'siswa_id' => 'int',
		'password' => 'hashed'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'nama_wali',
		'email',
		'password',
		'siswa_id',
		'remember_token'
	];

	public function siswa()
	{
		return $this->belongsTo(Siswa::class);
	}
}
