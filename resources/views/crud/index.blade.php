@extends('layouts.app')
@section('title', $module->title())
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><strong>{{ $module->title() }}</strong>@endsection

@section('content')
@php
    $key = $module->key();
    $filterNames = collect($module->filters())->pluck('name')->all();
    $hasFilter = request()->hasAny(array_merge(['q'], $filterNames));
    $keep = \Illuminate\Support\Arr::except(request()->query(), ['page']);
@endphp

<div class="page-head">
    <div>
        <h1>{{ $module->title() }} <span class="pill">{{ number_format($rows->total()) }} data</span></h1>
        <p class="muted">{{ $module->description() }}</p>
    </div>
    <div class="actions">
        <a class="btn btn-ghost" href="{{ route($key.'.export', request()->query()) }}"><x-icon name="download" /> Export CSV</a>
        <a class="btn btn-primary" href="{{ route($key.'.create') }}"><x-icon name="plus" /> Tambah {{ $module->title() }}</a>
    </div>
</div>

<section class="card">
    <form method="GET" action="{{ route($key.'.index') }}" class="toolbar" data-live-search>
        @if (request()->filled('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}"><input type="hidden" name="dir" value="{{ request('dir') }}">@endif
        <div class="search">
            <x-icon name="search" :size="16" />
            <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($module->title()) }}..." aria-label="Cari">
        </div>
        @foreach ($module->filters() as $filter)
            <select class="input" name="{{ $filter['name'] }}" aria-label="{{ $filter['label'] }}">
                <option value="">{{ $filter['label'] }}: Semua</option>
                @foreach ($filter['options'] as $value => $label)
                    <option value="{{ $value }}" @selected((string) request($filter['name']) === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
        @endforeach
        <select class="input" name="per_page" aria-label="Baris per halaman">
            @foreach (\App\Modules\Module::PER_PAGE_OPTIONS as $n)
                <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }} baris</option>
            @endforeach
        </select>
        @if ($hasFilter)<a class="btn btn-ghost" href="{{ route($key.'.index') }}">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                @foreach ($module->columns() as $col)
                    <th>
                        @if ($col['sortable'] ?? false)
                            @php $active = $sort === $col['key']; @endphp
                            <a class="{{ $active ? 'sorted' : '' }}"
                               href="{{ route($key.'.index', array_merge($keep, ['sort' => $col['key'], 'dir' => ($active && $dir === 'asc') ? 'desc' : 'asc'])) }}">
                                {{ $col['label'] }}
                                <x-icon :name="$active ? ($dir === 'asc' ? 'arrow-up' : 'arrow-down') : 'sort'" :size="13" />
                            </a>
                        @else
                            {{ $col['label'] }}
                        @endif
                    </th>
                @endforeach
                <th class="num">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($module->columns() as $col)
                        <td><x-cell :type="$col['type'] ?? 'text'" :value="data_get($row, $col['key'])" /></td>
                    @endforeach
                    <td class="actions-cell">
                        <a class="icon-btn" href="{{ route($key.'.show', $row->getKey()) }}" title="Detail" aria-label="Detail"><x-icon name="eye" :size="16" /></a>
                        <a class="icon-btn" href="{{ route($key.'.edit', $row->getKey()) }}" title="Edit" aria-label="Edit"><x-icon name="pencil" :size="16" /></a>
                        <button type="button" class="icon-btn danger" title="Hapus" aria-label="Hapus"
                                data-delete-url="{{ route($key.'.destroy', $row->getKey()) }}"
                                data-delete-label="{{ $module->title() }} {{ $row->getKey() }}"><x-icon name="trash" :size="16" /></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($module->columns()) + 1 }}">@include('partials.empty-state', ['hint' => 'Klik "Tambah '.$module->title().'" untuk memulai.'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.table-foot')
</section>
@endsection
