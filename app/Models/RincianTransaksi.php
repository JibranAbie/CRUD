<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianTransaksi extends Model
{
    protected $table = 'rincian_transaksi';
    protected $primaryKey = 'id_rincian';

    protected $fillable = ['no_transaksi', 'id_jenis_pakaian', 'jumlah', 'harga_satuan', 'subtotal'];

    protected $casts = ['jumlah' => 'integer', 'harga_satuan' => 'decimal:2', 'subtotal' => 'decimal:2'];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'no_transaksi', 'no_transaksi');
    }

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'id_jenis_pakaian', 'id_jenis_pakaian');
    }
}
