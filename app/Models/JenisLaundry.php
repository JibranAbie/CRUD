<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisLaundry extends Model
{
    protected $table = 'jenis_laundry';
    protected $primaryKey = 'id_jenis_laundry';

    protected $fillable = ['nama_jenis_laundry'];

    public function tarif(): HasMany
    {
        return $this->hasMany(Tarif::class, 'id_jenis_laundry', 'id_jenis_laundry');
    }
}
