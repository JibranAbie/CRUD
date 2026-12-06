<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterDataRequest;
use App\Modules\Module;
use App\Support\CsvExporter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Controller generik untuk Barang, Supplier, Karyawan, Konsumen (diatur lewat App\Modules\*). */
class MasterController extends Controller
{
    public function index(Request $request): View
    {
        $module = $this->module($request);
        $perPage = (int) $request->query('per_page');
        $perPage = in_array($perPage, Module::PER_PAGE_OPTIONS, true) ? $perPage : 10;
        [$sort, $dir] = $module->resolveSort($request);

        return view('crud.index', [
            'module' => $module,
            'rows' => $module->query($request)->paginate($perPage)->withQueryString(),
            'sort' => $sort,
            'dir' => $dir,
            'perPage' => $perPage,
        ]);
    }

    public function create(Request $request): View
    {
        return view('crud.form', ['module' => $this->module($request), 'record' => null]);
    }

    public function store(MasterDataRequest $request): RedirectResponse
    {
        $module = $this->module($request);
        $module->newQuery()->create($request->validated());

        return redirect()->route($module->key().'.index')->with('success', "{$module->title()} berhasil ditambahkan.");
    }

    public function show(Request $request, string $record): View
    {
        $module = $this->module($request);

        return view('crud.show', ['module' => $module, 'record' => $this->find($module, $record)]);
    }

    public function edit(Request $request, string $record): View
    {
        $module = $this->module($request);

        return view('crud.form', ['module' => $module, 'record' => $this->find($module, $record)]);
    }

    public function update(MasterDataRequest $request, string $record): RedirectResponse
    {
        $module = $this->module($request);
        $this->find($module, $record)->update($request->validated());

        return redirect()->route($module->key().'.index')->with('success', "{$module->title()} berhasil diperbarui.");
    }

    public function destroy(Request $request, string $record): RedirectResponse
    {
        $module = $this->module($request);
        $model = $this->find($module, $record);

        if ($reason = $module->blockedReason($model)) {
            return back()->with('error', $reason);
        }

        try {
            $model->delete();
        } catch (QueryException) {
            return back()->with('error', "{$module->title()} tidak dapat dihapus karena masih terhubung dengan data lain.");
        }

        return redirect()->route($module->key().'.index')->with('success', "{$module->title()} berhasil dihapus.");
    }

    public function export(Request $request): StreamedResponse
    {
        $module = $this->module($request);

        return CsvExporter::download(
            $module->key().'-'.now()->format('Ymd-His').'.csv',
            array_column($module->columns(), 'label'),
            $module->query($request)->lazy()->map(fn (Model $row) => $module->exportRow($row)),
        );
    }

    private function module(Request $request): Module
    {
        return Module::fromKey($request->segment(1));
    }

    private function find(Module $module, string $key): Model
    {
        return $module->newQuery()->findOrFail($key);
    }
}
