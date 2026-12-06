<?php

namespace App\Models;

use App\Models\Concerns\GeneratesCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembelian extends Model
{
    use GeneratesCode;

    public const CODE_PREFIX = 'PB-';

    protected $table = 'pembelian';
    protected $primaryKey = 'no_pembelian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['no_pembelian', 'tanggal', 'total', 'id_supplier', 'nik'];

    protected $casts = ['tanggal' => 'date', 'total' => 'decimal:2'];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'nik', 'nik');
    }

    public function rincian(): HasMany
    {
        return $this->hasMany(RincianPembelian::class, 'no_pembelian', 'no_pembelian');
    }
}
