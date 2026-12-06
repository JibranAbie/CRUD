<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarif extends Model
{
    protected $table = 'tarif';
    protected $primaryKey = 'id_jenis_pakaian';

    protected $fillable = ['nama_pakaian', 'tarif', 'id_jenis_laundry'];

    protected $casts = ['tarif' => 'decimal:2'];

    public function jenisLaundry(): BelongsTo
    {
        return $this->belongsTo(JenisLaundry::class, 'id_jenis_laundry', 'id_jenis_laundry');
    }

    public function rincianTransaksi(): HasMany
    {
        return $this->hasMany(RincianTransaksi::class, 'id_jenis_pakaian', 'id_jenis_pakaian');
    }
}
