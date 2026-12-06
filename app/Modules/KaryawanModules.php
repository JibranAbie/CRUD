<?php

namespace App\Modules;

use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class KaryawanModule extends Module
{
    private const GENDERS = ['L' => 'Laki-laki', 'P' => 'Perempuan'];

    public function key(): string { return 'karyawan'; }

    public function modelClass(): string { return Karyawan::class; }

    public function title(): string { return 'Karyawan'; }

    public function description(): string { return 'Kelola data karyawan yang menangani pembelian dan transaksi.'; }

    public function columns(): array
    {
        return [
            ['key' => 'nik', 'label' => 'NIK', 'sortable' => true, 'type' => 'code'],
            ['key' => 'nama_karyawan', 'label' => 'Nama Karyawan', 'sortable' => true],
            ['key' => 'gender', 'label' => 'Gender', 'sortable' => true, 'type' => 'gender'],
            ['key' => 'telepon', 'label' => 'Telepon'],
            ['key' => 'alamat', 'label' => 'Alamat'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => true, 'create_only' => true,
                'placeholder' => 'Hanya angka', 'hint' => 'Tidak dapat diubah setelah disimpan.'],
            ['name' => 'nama_karyawan', 'label' => 'Nama Karyawan', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama lengkap'],
            ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'required' => true, 'options' => self::GENDERS],
            ['name' => 'telepon', 'label' => 'Telepon', 'type' => 'text', 'required' => true, 'placeholder' => '08123456789'],
            ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true, 'full' => true, 'placeholder' => 'Alamat lengkap'],
        ];
    }

    public function rules(?Model $record): array
    {
        $rules = [
            'nama_karyawan' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:L,P'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'alamat' => ['required', 'string', 'max:255'],
        ];

        if (! $record) {
            $rules['nik'] = ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', 'unique:karyawan,nik'];
        }

        return $rules;
    }

    public function searchColumns(): array { return ['nik', 'nama_karyawan', 'telepon', 'alamat']; }

    public function filters(): array
    {
        return [['name' => 'gender', 'label' => 'Gender', 'options' => self::GENDERS]];
    }

    public function applyFilters(Builder $query, Request $request): void
    {
        if (in_array($request->query('gender'), ['L', 'P'], true)) {
            $query->where('gender', $request->query('gender'));
        }
    }

    public function deleteBlockers(): array
    {
        return ['pembelian' => 'pembelian', 'pemakaianBarang' => 'pemakaian barang', 'transaksi' => 'transaksi'];
    }
}
