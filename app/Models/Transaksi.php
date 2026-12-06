<?php

namespace App\Models;

use App\Models\Concerns\GeneratesCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use GeneratesCode;

    public const CODE_PREFIX = 'TR-';

    protected $table = 'transaksi';
    protected $primaryKey = 'no_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_transaksi', 'tanggal', 'tanggal_ambil', 'diskon', 'jumlah_pembayaran', 'status', 'kode_konsumen', 'nik',
    ];

    protected $casts = [
        'tanggal' => 'date', 'tanggal_ambil' => 'date', 'diskon' => 'decimal:2', 'jumlah_pembayaran' => 'decimal:2',
    ];

    public function konsumen(): BelongsTo
    {
        return $this->belongsTo(Konsumen::class, 'kode_konsumen', 'kode_konsumen');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'nik', 'nik');
    }

    public function rincian(): HasMany
    {
        return $this->hasMany(RincianTransaksi::class, 'no_transaksi', 'no_transaksi');
    }
}
