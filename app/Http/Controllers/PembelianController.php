<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\PembelianRequest;
use App\Models\Barang;
use App\Models\Karyawan;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Modules\Module;
use App\Services\PembelianService;
use App\Support\CsvExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembelianController extends Controller
{
    private const SORTABLE = ['no_pembelian', 'tanggal', 'total'];

    public function __construct(private PembelianService $service)
    {
    }

    public function index(Request $request): View
    {
        $perPage = (int) $request->query('per_page');
        $perPage = in_array($perPage, Module::PER_PAGE_OPTIONS, true) ? $perPage : 10;
        [$sort, $dir] = $this->sorting($request);

        return view('pembelian.index', [
            'rows' => $this->filteredQuery($request)->paginate($perPage)->withQueryString(),
            'suppliers' => Supplier::orderBy('nama')->get(['id_supplier', 'nama']),
            'sort' => $sort,
            'dir' => $dir,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('pembelian.form', ['pembelian' => null] + $this->formData());
    }

    public function store(PembelianRequest $request): RedirectResponse
    {
        $pembelian = $this->service->create($request->validated());

        return redirect()->route('pembelian.show', $pembelian)
            ->with('success', "Pembelian {$pembelian->no_pembelian} berhasil disimpan dan stok diperbarui.");
    }

    public function show(Pembelian $pembelian): View
    {
        return view('pembelian.show', ['pembelian' => $pembelian->load(['supplier', 'karyawan', 'rincian.barang'])]);
    }

    public function edit(Pembelian $pembelian): View
    {
        return view('pembelian.form', ['pembelian' => $pembelian->load('rincian')] + $this->formData());
    }

    public function update(PembelianRequest $request, Pembelian $pembelian): RedirectResponse
    {
        try {
            $this->service->update($pembelian, $request->validated());
        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pembelian.show', $pembelian)
            ->with('success', "Pembelian {$pembelian->no_pembelian} berhasil diperbarui dan stok disesuaikan.");
    }

    public function destroy(Pembelian $pembelian): RedirectResponse
    {
        try {
            $this->service->delete($pembelian);
        } catch (InsufficientStockException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('pembelian.index')
            ->with('success', "Pembelian {$pembelian->no_pembelian} dihapus dan stok dikembalikan.");
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->lazy()->map(fn (Pembelian $p) => [
            $p->no_pembelian,
            $p->tanggal->format('Y-m-d'),
            $p->supplier?->nama,
            $p->karyawan?->nama_karyawan,
            $p->rincian_count,
            $p->total,
        ]);

        return CsvExporter::download(
            'pembelian-'.now()->format('Ymd-His').'.csv',
            ['No Pembelian', 'Tanggal', 'Supplier', 'Petugas', 'Jumlah Item', 'Total'],
            $rows,
        );
    }

    private function sorting(Request $request): array
    {
        $sort = $request->query('sort');

        if (! is_string($sort) || ! in_array($sort, self::SORTABLE, true)) {
            return ['tanggal', 'desc'];
        }

        return [$sort, strtolower((string) $request->query('dir')) === 'asc' ? 'asc' : 'desc'];
    }

    private function filteredQuery(Request $request): Builder
    {
        [$sort, $dir] = $this->sorting($request);
        $term = trim((string) $request->query('q'));
        $like = '%'.addcslashes($term, '%_\\').'%';

        return Pembelian::query()
            ->with(['supplier:id_supplier,nama', 'karyawan:nik,nama_karyawan'])
            ->withCount('rincian')
            ->when($term !== '', fn (Builder $q) => $q->where(
                fn (Builder $w) => $w->where('no_pembelian', 'like', $like)
                    ->orWhereHas('supplier', fn (Builder $s) => $s->where('nama', 'like', $like))
            ))
            ->when($request->filled('id_supplier'), fn (Builder $q) => $q->where('id_supplier', $request->query('id_supplier')))
            ->when($request->filled('dari'), fn (Builder $q) => $q->whereDate('tanggal', '>=', $request->query('dari')))
            ->when($request->filled('sampai'), fn (Builder $q) => $q->whereDate('tanggal', '<=', $request->query('sampai')))
            ->orderBy($sort, $dir)
            ->orderByDesc('no_pembelian');
    }

    private function formData(): array
    {
        return [
            'suppliers' => Supplier::orderBy('nama')->get(['id_supplier', 'nama']),
            'karyawan' => Karyawan::orderBy('nama_karyawan')->get(['nik', 'nama_karyawan']),
            'barangs' => Barang::orderBy('nama_barang')->get(['kode_barang', 'nama_barang', 'stok']),
        ];
    }
}
