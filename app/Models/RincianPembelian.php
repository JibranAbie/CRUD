<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianPembelian extends Model
{
    protected $table = 'rincian_pembelian';
    protected $primaryKey = 'no_rincian';

    protected $fillable = ['no_pembelian', 'kode_barang', 'jumlah', 'harga_satuan', 'subtotal'];

    protected $casts = ['jumlah' => 'integer', 'harga_satuan' => 'decimal:2', 'subtotal' => 'decimal:2'];

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'no_pembelian', 'no_pembelian');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }
}
