
@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <strong>Dashboard</strong>
@endsection

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Pemetaan Route Statistik
    |--------------------------------------------------------------------------
    | Memastikan setiap statistik menggunakan nama route Laravel yang valid.
    */
    $statRouteMap = [
        'barang'          => 'barang.index',
        'barang.index'    => 'barang.index',
        'supplier'        => 'supplier.index',
        'supplier.index'  => 'supplier.index',
        'karyawan'        => 'karyawan.index',
        'karyawan.index'  => 'karyawan.index',
        'konsumen'        => 'konsumen.index',
        'konsumen.index'  => 'konsumen.index',
        'pembelian'       => 'pembelian.index',
        'pembelian.index' => 'pembelian.index',
    ];

    /*
    |--------------------------------------------------------------------------
    | Persiapan Data Grafik
    |--------------------------------------------------------------------------
    */
    $chartValues = array_map(
        fn ($item) => (float) ($item['value'] ?? 0),
        $chart ?? []
    );

    $max = max($chartValues ?: [1]);
    $hasChartData = array_sum($chartValues) > 0;
@endphp


{{-- ==========================================================
    HEADER DASHBOARD
========================================================== --}}

<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">
            Ringkasan operasional Laundry Management System.
        </p>
    </div>

    <div class="actions">
        <a class="btn btn-primary" href="{{ route('pembelian.create') }}">
            <x-icon name="plus" />
            Pembelian baru
        </a>
    </div>
</div>


{{-- ==========================================================
    STATISTIK UTAMA
========================================================== --}}

<div class="stats">
    @foreach (($stats ?? []) as $stat)

        @php
            $labelKey = strtolower(trim($stat['label'] ?? ''));
            $routeKey = strtolower(trim($stat['route'] ?? ''));

            $routeName = $statRouteMap[$routeKey]
                ?? $statRouteMap[$labelKey]
                ?? null;

            $statUrl = $routeName
                && \Illuminate\Support\Facades\Route::has($routeName)
                    ? route($routeName)
                    : null;
        @endphp

        @if ($statUrl)
            <a class="stat" href="{{ $statUrl }}">
        @else
            <div class="stat">
        @endif

            <span class="stat-icon">
                <x-icon :name="$stat['icon'] ?? 'chart-bar'" :size="20" />
            </span>

            <div>
                <p class="muted">{{ $stat['label'] ?? '-' }}</p>
                <strong>{{ $stat['value'] ?? 0 }}</strong>
            </div>

        @if ($statUrl)
            </a>
        @else
            </div>
        @endif

    @endforeach
</div>


{{-- ==========================================================
    GRAFIK PEMBELIAN DAN STOK MENIPIS
========================================================== --}}

<div class="grid-2">

    {{-- Grafik pembelian --}}
    <section class="card">

        <div class="card-head">
            <h2>Nilai pembelian 6 bulan terakhir</h2>
        </div>

        <div class="card-body">

            @if ($hasChartData)

                <div class="bars">

                    @foreach (($chart ?? []) as $bar)

                        @php
                            $barValue = (float) ($bar['value'] ?? 0);

                            $barHeight = max(
                                2,
                                min(100, round(($barValue / $max) * 100))
                            );
                        @endphp

                        <div
                            class="bar"
                            title="{{ $bar['label'] ?? '' }}: Rp {{ number_format($barValue, 0, ',', '.') }}"
                        >

                            <span class="val">
                                {{ $barValue > 0
                                    ? number_format($barValue / 1000000, 1, ',', '.') . ' jt'
                                    : ''
                                }}
                            </span>

                            <div class="bar-track">
                                <i style="height: {{ $barHeight }}%"></i>
                            </div>

                            <small>{{ $bar['label'] ?? '-' }}</small>

                        </div>

                    @endforeach

                </div>

            @else

                @include('partials.empty-state', [
                    'hint' => 'Grafik muncul setelah ada data pembelian.'
                ])

            @endif

        </div>

    </section>


    {{-- Stok menipis --}}
    <section class="card">

        <div class="card-head">

            <h2>Stok menipis</h2>

            <a
                class="muted"
                href="{{ route('barang.index', ['stok_status' => 'low']) }}"
            >
                Lihat semua
            </a>

        </div>

        <ul class="list" style="margin-top: 12px">

            @forelse (($lowStock ?? []) as $barang)

                <li>

                    <div>
                        <strong>{{ $barang->nama_barang }}</strong>

                        <br>

                        <span class="mono muted">
                            {{ $barang->kode_barang }}
                        </span>
                    </div>

                    <x-cell
                        type="stock"
                        :value="$barang->stok"
                    />

                </li>

            @empty

                <li class="muted">
                    Semua stok aman.
                </li>

            @endforelse

        </ul>

    </section>

</div>


{{-- ==========================================================
    AKTIVITAS PEMBELIAN TERBARU
========================================================== --}}

<section class="card">

    <div class="card-head">

        <h2>Aktivitas pembelian terbaru</h2>

        <a
            class="muted"
            href="{{ route('pembelian.index') }}"
        >
            Lihat riwayat
        </a>

    </div>

    <div class="table-wrap" style="margin-top: 12px">

        <table>

            <thead>
                <tr>
                    <th>No Pembelian</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th class="num">Total</th>
                </tr>
            </thead>

            <tbody>

                @forelse (($recent ?? []) as $row)

                    <tr>

                        {{-- Nomor pembelian --}}
                        <td>
                            <span class="mono">
                                {{ $row->no_pembelian ?? '-' }}
                            </span>
                        </td>

                        {{-- Tanggal --}}
                        <td>
                            <x-cell
                                type="date"
                                :value="$row->tanggal"
                            />
                        </td>

                        {{-- Supplier --}}
                        <td>
                            {{ $row->supplier?->nama ?? '—' }}
                        </td>

                        {{-- Total pembelian --}}
                        <td class="num">
                            <x-cell
                                type="money"
                                :value="$row->total"
                            />
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4">
                            @include('partials.empty-state', [
                                'hint' => 'Buat pembelian pertama dari menu Pembelian.'
                            ])
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
