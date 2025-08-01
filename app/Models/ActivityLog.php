<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ActivityLog
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string|null $username
 * @property string|null $role
 * @property string|null $page_visited
 * @property string|null $ip_address
 * @property Carbon|null $timestamp
 *
 * @package App\Models
 */
class ActivityLog extends Model
{
	protected $table = 'activity_log';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'timestamp' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'username',
		'role',
		'page_visited',
		'ip_address',
		'timestamp'
	];
}
