@extends('layouts.app')
@section('title', 'Pembelian')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><strong>Pembelian</strong>@endsection

@section('content')
@php
    $hasFilter = request()->hasAny(['q', 'id_supplier', 'dari', 'sampai']);
    $keep = \Illuminate\Support\Arr::except(request()->query(), ['page']);
    $columns = [
        ['no_pembelian', 'No Pembelian', true], ['tanggal', 'Tanggal', true], ['supplier', 'Supplier', false],
        ['petugas', 'Petugas', false], ['item', 'Item', false], ['total', 'Total', true],
    ];
@endphp

<div class="page-head">
    <div>
        <h1>Pembelian <span class="pill">{{ number_format($rows->total()) }} data</span></h1>
        <p class="muted">Riwayat pembelian dari supplier. Setiap pembelian otomatis menambah stok barang.</p>
    </div>
    <div class="actions">
        <a class="btn btn-ghost" href="{{ route('pembelian.export', request()->query()) }}"><x-icon name="download" /> Export CSV</a>
        <a class="btn btn-primary" href="{{ route('pembelian.create') }}"><x-icon name="plus" /> Tambah Pembelian</a>
    </div>
</div>

<section class="card">
    <form method="GET" action="{{ route('pembelian.index') }}" class="toolbar" data-live-search>
        @if (request()->filled('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}"><input type="hidden" name="dir" value="{{ request('dir') }}">@endif
        <div class="search">
            <x-icon name="search" :size="16" />
            <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari no pembelian / supplier..." aria-label="Cari">
        </div>
        <select class="input" name="id_supplier" aria-label="Supplier">
            <option value="">Supplier: Semua</option>
            @foreach ($suppliers as $s)
                <option value="{{ $s->id_supplier }}" @selected((string) request('id_supplier') === (string) $s->id_supplier)>{{ $s->nama }}</option>
            @endforeach
        </select>
        <input class="input" type="date" name="dari" value="{{ request('dari') }}" aria-label="Dari tanggal" title="Dari tanggal">
        <input class="input" type="date" name="sampai" value="{{ request('sampai') }}" aria-label="Sampai tanggal" title="Sampai tanggal">
        <select class="input" name="per_page" aria-label="Baris per halaman">
            @foreach (\App\Modules\Module::PER_PAGE_OPTIONS as $n)
                <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }} baris</option>
            @endforeach
        </select>
        @if ($hasFilter)<a class="btn btn-ghost" href="{{ route('pembelian.index') }}">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                @foreach ($columns as [$col, $label, $sortable])
                    <th class="{{ $col === 'total' ? 'num' : '' }}">
                        @if ($sortable)
                            @php $active = $sort === $col; @endphp
                            <a class="{{ $active ? 'sorted' : '' }}" href="{{ route('pembelian.index', array_merge($keep, ['sort' => $col, 'dir' => ($active && $dir === 'asc') ? 'desc' : 'asc'])) }}">
                                {{ $label }} <x-icon :name="$active ? ($dir === 'asc' ? 'arrow-up' : 'arrow-down') : 'sort'" :size="13" />
                            </a>
                        @else {{ $label }} @endif
                    </th>
                @endforeach
                <th class="num">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td><x-cell type="code" :value="$row->no_pembelian" /></td>
                    <td><x-cell type="date" :value="$row->tanggal" /></td>
                    <td>{{ $row->supplier?->nama ?? '—' }}</td>
                    <td>{{ $row->karyawan?->nama_karyawan ?? '—' }}</td>
                    <td>{{ $row->rincian_count }} barang</td>
                    <td class="num"><x-cell type="money" :value="$row->total" /></td>
                    <td class="actions-cell">
                        <a class="icon-btn" href="{{ route('pembelian.show', $row) }}" title="Detail" aria-label="Detail"><x-icon name="eye" :size="16" /></a>
                        <a class="icon-btn" href="{{ route('pembelian.edit', $row) }}" title="Edit" aria-label="Edit"><x-icon name="pencil" :size="16" /></a>
                        <button type="button" class="icon-btn danger" title="Hapus" aria-label="Hapus"
                                data-delete-url="{{ route('pembelian.destroy', $row) }}"
                                data-delete-label="pembelian {{ $row->no_pembelian }}"
                                data-delete-note="Stok barang pada pembelian ini akan dikembalikan (dikurangi)."><x-icon name="trash" :size="16" /></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.empty-state', ['hint' => 'Klik "Tambah Pembelian" untuk mencatat pembelian pertama.'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.table-foot')
</section>
@endsection
