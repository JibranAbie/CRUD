<?php

namespace App\Modules;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Definisi deklaratif sebuah modul CRUD master (kolom tabel, field form, aturan validasi,
 * pencarian, filter). Dipakai bersama oleh MasterController, MasterDataRequest, dan view generik.
 */
abstract class Module
{
    public const PER_PAGE_OPTIONS = [10, 25, 50];

    abstract public function key(): string;

    abstract public function modelClass(): string;

    abstract public function title(): string;

    abstract public function description(): string;

    /** @return array<int, array{key:string,label:string,sortable?:bool,type?:string}> */
    abstract public function columns(): array;

    /** @return array<int, array<string,mixed>> name, label, type, placeholder, required, create_only, options, hint, full */
    abstract public function fields(): array;

    abstract public function rules(?Model $record): array;

    /** @return array<int,string> */
    abstract public function searchColumns(): array;

    /** Relasi yang menghalangi penghapusan: [namaRelasi => label]. */
    public function deleteBlockers(): array
    {
        return [];
    }

    /** @return array<int, array{name:string,label:string,options:array}> */
    public function filters(): array
    {
        return [];
    }

    public function applyFilters(Builder $query, Request $request): void
    {
    }

    public static function all(): array
    {
        return [new BarangModule, new SupplierModule, new KaryawanModule, new KonsumenModule];
    }

    public static function fromKey(?string $key): self
    {
        foreach (self::all() as $module) {
            if ($module->key() === $key) {
                return $module;
            }
        }

        abort(404);
    }

    public function newQuery(): Builder
    {
        $class = $this->modelClass();

        return $class::query();
    }

    public function primaryKey(): string
    {
        $class = $this->modelClass();

        return (new $class)->getKeyName();
    }

    public function defaultSort(): array
    {
        return [$this->primaryKey(), 'asc'];
    }

    public function resolveSort(Request $request): array
    {
        $sortable = collect($this->columns())->where('sortable', true)->pluck('key')->all();
        $sort = $request->query('sort');

        if (! is_string($sort) || ! in_array($sort, $sortable, true)) {
            return $this->defaultSort();
        }

        return [$sort, strtolower((string) $request->query('dir')) === 'desc' ? 'desc' : 'asc'];
    }

    public function query(Request $request): Builder
    {
        $query = $this->newQuery();
        $term = trim((string) $request->query('q'));

        if ($term !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(function (Builder $q) use ($like) {
                foreach ($this->searchColumns() as $column) {
                    $q->orWhere($column, 'like', $like);
                }
            });
        }

        $this->applyFilters($query, $request);
        [$sort, $dir] = $this->resolveSort($request);

        return $query->orderBy($sort, $dir);
    }

    public function blockedReason(Model $record): ?string
    {
        foreach ($this->deleteBlockers() as $relation => $label) {
            if ($record->{$relation}()->exists()) {
                return "{$this->title()} tidak dapat dihapus karena masih digunakan pada data {$label}.";
            }
        }

        return null;
    }

    public function exportRow(Model $record): array
    {
        return array_map(function (array $column) use ($record) {
            $value = data_get($record, $column['key']);

            return $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value;
        }, $this->columns());
    }
}
