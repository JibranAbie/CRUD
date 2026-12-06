<?php

namespace App\Models;

use App\Models\Concerns\GeneratesCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemakaianBarang extends Model
{
    use GeneratesCode;

    public const CODE_PREFIX = 'PK-';

    protected $table = 'pemakaian_barang';
    protected $primaryKey = 'kode_pengeluaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode_pengeluaran', 'tanggal', 'jumlah', 'kode_barang', 'nik'];

    protected $casts = ['tanggal' => 'date', 'jumlah' => 'integer'];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'nik', 'nik');
    }
}
