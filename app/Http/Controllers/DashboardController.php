<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Karyawan;
use App\Models\Konsumen;
use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $rupiah = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');

        $stats = [
            ['label' => 'Total Barang', 'value' => number_format(Barang::count(), 0, ',', '.'), 'icon' => 'package', 'route' => 'barang.index'],
            ['label' => 'Total Supplier', 'value' => number_format(Supplier::count(), 0, ',', '.'), 'icon' => 'truck', 'route' => 'supplier.index'],
            ['label' => 'Total Karyawan', 'value' => number_format(Karyawan::count(), 0, ',', '.'), 'icon' => 'users', 'route' => 'karyawan.index'],
            ['label' => 'Total Konsumen', 'value' => number_format(Konsumen::count(), 0, ',', '.'), 'icon' => 'user', 'route' => 'konsumen.index'],
            ['label' => 'Total Pembelian', 'value' => number_format(Pembelian::count(), 0, ',', '.'), 'icon' => 'cart', 'route' => 'pembelian.index'],
            ['label' => 'Nilai Pembelian', 'value' => $rupiah(Pembelian::sum('total')), 'icon' => 'wallet', 'route' => 'pembelian.index'],
        ];

        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $perMonth = Pembelian::where('tanggal', '>=', $months->first()->toDateString())
            ->get(['tanggal', 'total'])
            ->groupBy(fn ($p) => $p->tanggal->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('total'));

        $chart = $months->map(fn ($m) => [
            'label' => $m->format('M'),
            'value' => $perMonth[$m->format('Y-m')] ?? 0,
        ])->all();

        return view('dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'lowStock' => Barang::lowStock()->orderBy('stok')->limit(6)->get(),
            'recent' => Pembelian::with('supplier:id_supplier,nama')
                ->orderByDesc('tanggal')->orderByDesc('no_pembelian')->limit(6)->get(),
        ]);
    }
}
