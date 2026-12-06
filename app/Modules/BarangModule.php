<?php

namespace App\Modules;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BarangModule extends Module
{
    public function key(): string { return 'barang'; }

    public function modelClass(): string { return Barang::class; }

    public function title(): string { return 'Barang'; }

    public function description(): string { return 'Kelola persediaan bahan dan perlengkapan laundry beserta stoknya.'; }

    public function columns(): array
    {
        return [
            ['key' => 'kode_barang', 'label' => 'Kode Barang', 'sortable' => true, 'type' => 'code'],
            ['key' => 'nama_barang', 'label' => 'Nama Barang', 'sortable' => true],
            ['key' => 'stok', 'label' => 'Stok', 'sortable' => true, 'type' => 'stock'],
            ['key' => 'tanggal_update_stok', 'label' => 'Update Stok', 'sortable' => true, 'type' => 'date'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'kode_barang', 'label' => 'Kode Barang', 'type' => 'text', 'create_only' => true,
                'placeholder' => 'Kosongkan untuk dibuat otomatis (BRG-0001)', 'hint' => 'Huruf, angka, strip. Tidak dapat diubah setelah disimpan.'],
            ['name' => 'nama_barang', 'label' => 'Nama Barang', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Deterjen Cair 5L'],
            ['name' => 'stok', 'label' => 'Stok', 'type' => 'number', 'required' => true, 'min' => 0, 'placeholder' => '0',
                'hint' => 'Stok bertambah otomatis dari menu Pembelian. Ubah manual hanya untuk stok awal atau koreksi.'],
        ];
    }

    public function rules(?Model $record): array
    {
        $rules = [
            'nama_barang' => ['required', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0', 'max:4000000000'],
        ];

        if (! $record) {
            $rules['kode_barang'] = ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:barang,kode_barang'];
        }

        return $rules;
    }

    public function searchColumns(): array { return ['kode_barang', 'nama_barang']; }

    public function filters(): array
    {
        return [[
            'name' => 'stok_status',
            'label' => 'Status stok',
            'options' => ['low' => 'Menipis (≤ '.Barang::LOW_STOCK_THRESHOLD.')', 'empty' => 'Habis'],
        ]];
    }

    public function applyFilters(Builder $query, Request $request): void
    {
        match ($request->query('stok_status')) {
            'low' => $query->lowStock(),
            'empty' => $query->where('stok', 0),
            default => null,
        };
    }

    public function deleteBlockers(): array
    {
        return ['rincianPembelian' => 'pembelian', 'pemakaianBarang' => 'pemakaian barang'];
    }
}
