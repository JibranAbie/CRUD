@extends('layouts.app')
@section('title', 'Detail Pembelian')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('pembelian.index') }}">Pembelian</a><span>/</span><strong>{{ $pembelian->no_pembelian }}</strong>@endsection

@section('content')
<div class="page-head">
    <div>
        <h1>Pembelian {{ $pembelian->no_pembelian }}</h1>
        <p class="muted">Detail pembelian dan barang yang dibeli.</p>
    </div>
    <div class="actions">
        <a class="btn btn-ghost" href="{{ route('pembelian.index') }}"><x-icon name="arrow-left" /> Kembali</a>
        <a class="btn btn-ghost" href="{{ route('pembelian.edit', $pembelian) }}"><x-icon name="pencil" /> Edit</a>
        <button type="button" class="btn btn-danger" data-delete-url="{{ route('pembelian.destroy', $pembelian) }}"
                data-delete-label="pembelian {{ $pembelian->no_pembelian }}"
                data-delete-note="Stok barang pada pembelian ini akan dikembalikan (dikurangi)."><x-icon name="trash" /> Hapus</button>
    </div>
</div>

<section class="card" style="margin-bottom:16px">
    <dl class="detail">
        <dt>Tanggal</dt><dd><x-cell type="date" :value="$pembelian->tanggal" /></dd>
        <dt>Supplier</dt><dd>{{ $pembelian->supplier?->nama ?? '—' }}</dd>
        <dt>Petugas</dt><dd>{{ $pembelian->karyawan?->nama_karyawan ?? '—' }}</dd>
        <dt>Total</dt><dd><strong><x-cell type="money" :value="$pembelian->total" /></strong></dd>
    </dl>
</section>

<section class="card">
    <div class="card-head"><h2>Rincian barang</h2></div>
    <div class="table-wrap" style="margin-top:12px">
        <table>
            <thead><tr><th>Kode</th><th>Barang</th><th class="num">Jumlah</th><th class="num">Harga satuan</th><th class="num">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($pembelian->rincian as $r)
                <tr>
                    <td><x-cell type="code" :value="$r->kode_barang" /></td>
                    <td>{{ $r->barang?->nama_barang ?? '—' }}</td>
                    <td class="num">{{ number_format($r->jumlah, 0, ',', '.') }}</td>
                    <td class="num"><x-cell type="money" :value="$r->harga_satuan" /></td>
                    <td class="num"><x-cell type="money" :value="$r->subtotal" /></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
