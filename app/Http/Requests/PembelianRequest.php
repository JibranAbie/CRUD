<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\IndonesianValidationMessages;
use Illuminate\Foundation\Http\FormRequest;

class PembelianRequest extends FormRequest
{
    use IndonesianValidationMessages {
        messages as baseMessages;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'id_supplier' => ['required', 'exists:supplier,id_supplier'],
            'nik' => ['required', 'exists:karyawan,nik'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'exists:barang,kode_barang'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0', 'max:999999999999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tanggal' => 'tanggal',
            'id_supplier' => 'supplier',
            'nik' => 'petugas',
            'items' => 'daftar barang',
            'items.*.kode_barang' => 'barang',
            'items.*.jumlah' => 'jumlah',
            'items.*.harga_satuan' => 'harga satuan',
        ];
    }

    public function messages(): array
    {
        return $this->baseMessages() + [
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.min' => 'Tambahkan minimal satu barang.',
            'items.*.jumlah.min' => 'Jumlah minimal 1 (tidak boleh nol atau negatif).',
        ];
    }
}
