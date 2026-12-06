
@props(['type' => 'text', 'value' => null])

@php
    $low = \App\Models\Barang::LOW_STOCK_THRESHOLD;
@endphp

@switch($type)

    {{-- Format tanggal --}}
    @case('date')
        {{ $value ? \Illuminate\Support\Carbon::parse($value)->format('d M Y') : '—' }}
        @break

    {{-- Format mata uang --}}
    @case('money')
        Rp {{ number_format((float) $value, 0, ',', '.') }}
        @break

    {{-- Format kode --}}
    @case('code')
        <span class="mono">{{ $value }}</span>
        @break

    {{-- Format jenis kelamin --}}
    @case('gender')
        {{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$value] ?? '—' }}
        @break

    {{-- Status stok barang --}}
    @case('stock')
        @php
            $n = (int) $value;
        @endphp

        <span class="badge {{ $n <= 0 ? 'badge-danger' : ($n <= $low ? 'badge-warn' : 'badge-success') }}">
            {{ number_format($n, 0, ',', '.') }}{{ $n <= 0 ? ' · Habis' : ($n <= $low ? ' · Menipis' : '') }}
        </span>
        @break

    {{-- Format default --}}
    @default
        {{ filled($value) ? $value : '—' }}

@endswitch
