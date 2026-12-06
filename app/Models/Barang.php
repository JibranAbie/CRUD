<?php

namespace App\Models;

use App\Models\Concerns\GeneratesCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use GeneratesCode;

    public const CODE_PREFIX = 'BRG-';
    public const LOW_STOCK_THRESHOLD = 10;

    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode_barang', 'nama_barang', 'stok', 'tanggal_update_stok'];

    protected $casts = ['stok' => 'integer', 'tanggal_update_stok' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (Barang $barang) {
            if (! $barang->exists || $barang->isDirty('stok')) {
                $barang->tanggal_update_stok = now()->toDateString();
            }
        });
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('stok', '<=', self::LOW_STOCK_THRESHOLD);
    }

    public function rincianPembelian(): HasMany
    {
        return $this->hasMany(RincianPembelian::class, 'kode_barang', 'kode_barang');
    }

    public function pemakaianBarang(): HasMany
    {
        return $this->hasMany(PemakaianBarang::class, 'kode_barang', 'kode_barang');
    }
}
