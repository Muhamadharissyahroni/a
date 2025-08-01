<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

// use 

/**
 * Class UsersAdmin
 * 
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $role
 * @property Carbon|null $last_activity
 * @property string|null $full_name
 * @property string|null $profile_picture_url
 * @property string $online_status
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class UsersAdmin extends Authenticatable
{
	use HasFactory;
	protected $table = 'users_admin';

	protected $casts = [
		'last_activity' => 'datetime',
		'password' => 'hashed',
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'username',
		'password',
		'role',
		'last_activity',
		'full_name',
		'sd_id',
		'profile_picture_url',
		'online_status',
		'remember_token'
	];

	public function daftarSd()
	{
		return $this->belongsTo(DaftarSd::class, 'sd_id');
	}

}
