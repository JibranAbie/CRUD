@extends('layouts.app')
@section('title', $pembelian ? 'Edit Pembelian' : 'Tambah Pembelian')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('pembelian.index') }}">Pembelian</a><span>/</span><strong>{{ $pembelian ? 'Edit' : 'Tambah' }}</strong>@endsection

@section('content')
@php
    $lines = old('items', $pembelian
        ? $pembelian->rincian->map(fn ($r) => ['kode_barang' => $r->kode_barang, 'jumlah' => $r->jumlah, 'harga_satuan' => (float) $r->harga_satuan])->all()
        : [['kode_barang' => '', 'jumlah' => 1, 'harga_satuan' => '']]);
    $next = (collect(array_keys($lines))->max() ?? -1) + 1;
@endphp

<div class="page-head">
    <div>
        <h1>{{ $pembelian ? 'Edit Pembelian '.$pembelian->no_pembelian : 'Tambah Pembelian' }}</h1>
        <p class="muted">{{ $pembelian ? 'Perubahan jumlah akan menyesuaikan stok sebesar selisihnya.' : 'Pilih supplier, tambahkan barang, lalu simpan. Stok bertambah otomatis.' }}</p>
    </div>
</div>

<form method="POST" class="card" style="max-width:1000px" data-submit-loading novalidate
      action="{{ $pembelian ? route('pembelian.update', $pembelian) : route('pembelian.store') }}">
    @csrf
    @if ($pembelian) @method('PUT') @endif

    @if ($errors->any())
        <div class="alert alert-error" style="margin:16px 18px 0" role="alert">
            <x-icon name="alert" />
            <div>Periksa kembali isian Anda:<ul>@foreach (array_unique($errors->all()) as $message)<li>{{ $message }}</li>@endforeach</ul></div>
        </div>
    @endif

    <div class="card-body form-grid">
        <div class="field">
            <label for="tanggal">Tanggal <span class="req">*</span></label>
            <input id="tanggal" type="date" name="tanggal" class="input @error('tanggal') invalid @enderror"
                   value="{{ old('tanggal', $pembelian?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
            @error('tanggal')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="id_supplier">Supplier <span class="req">*</span></label>
            <select id="id_supplier" name="id_supplier" class="input @error('id_supplier') invalid @enderror">
                <option value="">Pilih supplier</option>
                @foreach ($suppliers as $s)
                    <option value="{{ $s->id_supplier }}" @selected((string) old('id_supplier', $pembelian?->id_supplier) === (string) $s->id_supplier)>{{ $s->nama }}</option>
                @endforeach
            </select>
            @error('id_supplier')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="nik">Petugas <span class="req">*</span></label>
            <select id="nik" name="nik" class="input @error('nik') invalid @enderror">
                <option value="">Pilih petugas</option>
                @foreach ($karyawan as $k)
                    <option value="{{ $k->nik }}" @selected((string) old('nik', $pembelian?->nik ?? auth()->user()->nik) === (string) $k->nik)>{{ $k->nama_karyawan }}</option>
                @endforeach
            </select>
            @error('nik')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="card-body" style="border-top:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <h2>Detail barang</h2>
            <button type="button" class="btn btn-ghost" id="add-line"><x-icon name="plus" /> Tambah barang</button>
        </div>

        <div class="lines" id="lines" data-next="{{ $next }}">
            @foreach ($lines as $i => $line)
                @include('pembelian._line', ['index' => $i, 'line' => $line, 'barangs' => $barangs])
            @endforeach
        </div>
        <template id="line-template">
            @include('pembelian._line', ['index' => '__INDEX__', 'line' => [], 'barangs' => $barangs])
        </template>

        <div class="line-total"><span class="muted">Total pembelian</span><strong id="grand-total">Rp 0</strong></div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ $pembelian ? route('pembelian.show', $pembelian) : route('pembelian.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
</form>
@endsection
