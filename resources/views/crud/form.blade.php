@extends('layouts.app')
@section('title', ($record ? 'Edit ' : 'Tambah ').$module->title())
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span>/</span><a href="{{ route($module->key().'.index') }}">{{ $module->title() }}</a><span>/</span><strong>{{ $record ? 'Edit' : 'Tambah' }}</strong>@endsection

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $record ? 'Edit' : 'Tambah' }} {{ $module->title() }}</h1>
        <p class="muted">{{ $record ? 'Perbarui data '.$module->title().' '.$record->getKey().'.' : 'Isi data berikut. Kolom bertanda * wajib diisi.' }}</p>
    </div>
</div>

<form method="POST" class="card form-card" data-submit-loading novalidate
      action="{{ $record ? route($module->key().'.update', $record->getKey()) : route($module->key().'.store') }}">
    @csrf
    @if ($record) @method('PUT') @endif

    @if ($errors->any())
        <div class="alert alert-error" style="margin:16px 18px 0" role="alert">
            <x-icon name="alert" />
            <div>Periksa kembali isian Anda:<ul>@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>
        </div>
    @endif

    <div class="card-body form-grid">
        @foreach ($module->fields() as $field)
            @continue($record && ($field['create_only'] ?? false))
            <x-field :field="$field" :value="old($field['name'], $record?->{$field['name']})" />
        @endforeach
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ route($module->key().'.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
</form>
@endsection
