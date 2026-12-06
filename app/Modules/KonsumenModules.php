<?php

namespace App\Modules;

use App\Models\Konsumen;
use Illuminate\Database\Eloquent\Model;

class KonsumenModule extends Module
{
    public function key(): string { return 'konsumen'; }

    public function modelClass(): string { return Konsumen::class; }

    public function title(): string { return 'Konsumen'; }

    public function description(): string { return 'Kelola data pelanggan laundry.'; }

    public function columns(): array
    {
        return [
            ['key' => 'kode_konsumen', 'label' => 'Kode Konsumen', 'sortable' => true, 'type' => 'code'],
            ['key' => 'nama', 'label' => 'Nama', 'sortable' => true],
            ['key' => 'telepon', 'label' => 'Telepon'],
            ['key' => 'alamat', 'label' => 'Alamat'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'kode_konsumen', 'label' => 'Kode Konsumen', 'type' => 'text', 'create_only' => true,
                'placeholder' => 'Kosongkan untuk dibuat otomatis (KSM-0001)', 'hint' => 'Tidak dapat diubah setelah disimpan.'],
            ['name' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama konsumen'],
            ['name' => 'telepon', 'label' => 'Telepon', 'type' => 'text', 'required' => true, 'placeholder' => '08123456789'],
            ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true, 'full' => true, 'placeholder' => 'Alamat lengkap'],
        ];
    }

    public function rules(?Model $record): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s()]{6,20}$/'],
        ];

        if (! $record) {
            $rules['kode_konsumen'] = ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:konsumen,kode_konsumen'];
        }

        return $rules;
    }

    public function searchColumns(): array { return ['kode_konsumen', 'nama', 'telepon', 'alamat']; }

    public function deleteBlockers(): array { return ['transaksi' => 'transaksi']; }
}
