<?php

namespace App\Modules;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;

class SupplierModule extends Module
{
    public function key(): string { return 'supplier'; }

    public function modelClass(): string { return Supplier::class; }

    public function title(): string { return 'Supplier'; }

    public function description(): string { return 'Kelola data pemasok bahan dan perlengkapan laundry.'; }

    public function columns(): array
    {
        return [
            ['key' => 'id_supplier', 'label' => 'ID', 'sortable' => true, 'type' => 'code'],
            ['key' => 'nama', 'label' => 'Nama Supplier', 'sortable' => true],
            ['key' => 'alamat', 'label' => 'Alamat'],
            ['key' => 'telepon', 'label' => 'Telepon'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'nama', 'label' => 'Nama Supplier', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: CV Sumber Kimia'],
            ['name' => 'telepon', 'label' => 'Telepon', 'type' => 'text', 'required' => true, 'placeholder' => '08123456789'],
            ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true, 'full' => true, 'placeholder' => 'Alamat lengkap supplier'],
        ];
    }

    public function rules(?Model $record): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s()]{6,20}$/'],
        ];
    }

    public function searchColumns(): array { return ['nama', 'alamat', 'telepon']; }

    public function deleteBlockers(): array { return ['pembelian' => 'pembelian']; }
}
