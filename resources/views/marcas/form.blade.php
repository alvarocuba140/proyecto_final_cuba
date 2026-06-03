@extends('layouts.app')

@php($editing = $marca->exists)

@section('title', ($editing ? 'Editar marca' : 'Nueva marca') . ' | AutoParts Manager')
@section('eyebrow', 'Catalogos')
@section('page_title', $editing ? 'Editar marca' : 'Nueva marca')

@section('content')
<form method="POST" action="{{ $editing ? route('marcas.update', $marca) : route('marcas.store') }}" class="panel p-6 max-w-2xl">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 font-semibold">{{ $errors->first() }}</div>
    @endif

    <div class="space-y-5">
        <div>
            <label class="label" for="nombre">Nombre</label>
            <input class="field" id="nombre" name="nombre" value="{{ old('nombre', $marca->nombre) }}" required>
        </div>
        <div>
            <label class="label" for="pais">Pais</label>
            <input class="field" id="pais" name="pais" value="{{ old('pais', $marca->pais) }}">
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Guardar</button>
        <a href="{{ route('marcas.index') }}" class="btn btn-muted">Cancelar</a>
    </div>
</form>
@endsection
