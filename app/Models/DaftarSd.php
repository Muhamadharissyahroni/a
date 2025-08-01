<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DaftarSd
 *
 * @property int $id
 * @property string $nama_sd
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Siswa[] $siswas
 *
 * @package App\Models
 */
class DaftarSd extends Model
{
    protected $table = 'daftar_sds';

    protected $fillable = ['nama_sd'];

    

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'sd_id');
    }

    public function usersAdmin()
    {
        return $this->hasOne(UsersAdmin::class, 'sd_id');
    }
}
