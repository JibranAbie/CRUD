<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nik', 'nama_karyawan', 'alamat', 'telepon', 'gender'];

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'nik', 'nik');
    }

    public function pemakaianBarang(): HasMany
    {
        return $this->hasMany(PemakaianBarang::class, 'nik', 'nik');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'nik', 'nik');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'nik', 'nik');
    }
}
