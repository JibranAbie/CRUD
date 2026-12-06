<?php

namespace App\Models;

use App\Models\Concerns\GeneratesCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsumen extends Model
{
    use GeneratesCode;

    public const CODE_PREFIX = 'KSM-';

    protected $table = 'konsumen';
    protected $primaryKey = 'kode_konsumen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode_konsumen', 'nama', 'alamat', 'telepon'];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'kode_konsumen', 'kode_konsumen');
    }
}
