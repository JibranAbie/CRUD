@php
    $nav = [
        ['barang', 'Barang', 'package'],
        ['supplier', 'Supplier', 'truck'],
        ['karyawan', 'Karyawan', 'users'],
        ['konsumen', 'Konsumen', 'user'],
        ['pembelian', 'Pembelian', 'cart'],
    ];
    $me = auth()->user();
@endphp
<aside class="sidebar" aria-label="Navigasi utama">
    <div class="sidebar-head">
        <a href="{{ route('dashboard') }}" class="brand" title="Kembali ke dashboard">
            <span class="brand-mark"><x-icon name="waves" :size="20" /></span>
            <span class="brand-name">Laundry<small>Management System</small></span>
        </a>
        <button type="button" class="icon-btn only-mobile" data-sidebar-close aria-label="Tutup menu"><x-icon name="x" /></button>
    </div>

    <p class="nav-label">Manajemen Data</p>
    <nav class="nav">
        @foreach ($nav as [$slug, $label, $icon])
            <a href="{{ route($slug.'.index') }}" class="nav-link {{ request()->is($slug, $slug.'/*') ? 'active' : '' }}"
               @if (request()->is($slug, $slug.'/*')) aria-current="page" @endif>
                <x-icon :name="$icon" /> <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-foot">
        <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($me->name, 0, 1)) }}</span>
        <div class="who"><strong>{{ $me->name }}</strong><span>{{ $me->email }}</span></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="icon-btn" type="submit" title="Keluar" aria-label="Keluar"><x-icon name="logout" /></button>
        </form>
    </div>
</aside>
