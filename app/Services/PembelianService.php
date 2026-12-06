<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Barang;
use App\Models\Pembelian;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh perubahan pembelian + stok dilakukan dalam satu DB::transaction.
 * Stok dihitung dari SELISIH jumlah lama vs baru per barang, sehingga tidak pernah bertambah dua kali.
 */
class PembelianService
{
    public function create(array $data): Pembelian
    {
        return DB::transaction(function () use ($data) {
            $pembelian = Pembelian::create([
                'tanggal' => $data['tanggal'],
                'id_supplier' => $data['id_supplier'],
                'nik' => $data['nik'],
                'total' => 0,
            ]);

            $this->sync($pembelian, $data['items']);

            return $pembelian;
        });
    }

    public function update(Pembelian $pembelian, array $data): Pembelian
    {
        return DB::transaction(function () use ($pembelian, $data) {
            $pembelian = Pembelian::lockForUpdate()->findOrFail($pembelian->getKey());
            $pembelian->update(Arr::only($data, ['tanggal', 'id_supplier', 'nik']));

            $this->sync($pembelian, $data['items']);

            return $pembelian;
        });
    }

    /** Pembatalan: stok dikembalikan (dikurangi). Ditolak bila stok akan menjadi negatif. */
    public function delete(Pembelian $pembelian): void
    {
        DB::transaction(function () use ($pembelian) {
            $pembelian = Pembelian::lockForUpdate()->findOrFail($pembelian->getKey());

            $this->sync($pembelian, []);
            $pembelian->delete();
        });
    }

    /**
     * @param  array<int, array{kode_barang:string,jumlah:int|string,harga_satuan:float|int|string}>  $lines
     */
    private function sync(Pembelian $pembelian, array $lines): void
    {
        $lines = array_values($lines);

        $old = $pembelian->rincian()->get()
            ->groupBy('kode_barang')
            ->map(fn ($rows) => (int) $rows->sum('jumlah'))
            ->all();

        $new = [];
        foreach ($lines as $line) {
            $new[(string) $line['kode_barang']] = ($new[(string) $line['kode_barang']] ?? 0) + (int) $line['jumlah'];
        }

        $codes = array_map('strval', array_unique(array_merge(array_keys($old), array_keys($new))));
        sort($codes, SORT_STRING); // urutan kunci konsisten untuk menghindari deadlock

        $barang = Barang::whereIn('kode_barang', $codes)->orderBy('kode_barang')->lockForUpdate()->get()->keyBy('kode_barang');

        foreach ($codes as $code) {
            $delta = ($new[$code] ?? 0) - ($old[$code] ?? 0);

            if ($delta === 0) {
                continue;
            }

            $item = $barang->get($code);

            if (! $item) {
                throw new InsufficientStockException("Barang {$code} tidak ditemukan.");
            }

            if ($item->stok + $delta < 0) {
                throw new InsufficientStockException(
                    "Perubahan ditolak: stok {$item->nama_barang} akan menjadi negatif (stok saat ini {$item->stok}, perubahan {$delta}). Barang ini kemungkinan sudah terpakai."
                );
            }

            $item->stok += $delta;
            $item->save();
        }

        $pembelian->rincian()->delete();

        $total = 0;
        foreach ($lines as $line) {
            $subtotal = round((int) $line['jumlah'] * (float) $line['harga_satuan'], 2);
            $total += $subtotal;

            $pembelian->rincian()->create([
                'kode_barang' => $line['kode_barang'],
                'jumlah' => (int) $line['jumlah'],
                'harga_satuan' => $line['harga_satuan'],
                'subtotal' => $subtotal,
            ]);
        }

        $pembelian->update(['total' => $total]);
    }
}
