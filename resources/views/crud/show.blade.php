@extends('layouts.app')
@section('title', 'Detail '.$module->title())
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><a href="{{ route($module->key().'.index') }}">{{ $module->title() }}</a><span>/</span><strong>Detail</strong>@endsection

@section('content')
<div class="page-head">
    <div>
        <h1>Detail {{ $module->title() }}</h1>
        <p class="muted">{{ $record->getKey() }}</p>
    </div>
    <div class="actions">
        <a class="btn btn-ghost" href="{{ route($module->key().'.index') }}"><x-icon name="arrow-left" /> Kembali</a>
        <a class="btn btn-primary" href="{{ route($module->key().'.edit', $record->getKey()) }}"><x-icon name="pencil" /> Edit</a>
    </div>
</div>

<section class="card form-card">
    <dl class="detail">
        @foreach ($module->columns() as $col)
            <dt>{{ $col['label'] }}</dt>
            <dd><x-cell :type="$col['type'] ?? 'text'" :value="data_get($record, $col['key'])" /></dd>
        @endforeach
        @foreach ($module->deleteBlockers() as $relation => $label)
            <dt>Dipakai pada {{ $label }}</dt>
            <dd>{{ number_format($record->{$relation}()->count()) }} data</dd>
        @endforeach
        <dt>Dibuat</dt><dd>{{ $record->created_at?->format('d M Y H:i') ?? '—' }}</dd>
        <dt>Diperbarui</dt><dd>{{ $record->updated_at?->format('d M Y H:i') ?? '—' }}</dd>
    </dl>
</section>
@endsection
