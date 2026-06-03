@extends('layouts.app')

@php($editing = isset($categoria) && $categoria->exists)

@section('title', ($editing ? 'Editar categoria' : 'Nueva categoria') . ' | AutoParts Manager')
@section('eyebrow', 'Catalogos')
@section('page_title', $editing ? 'Editar categoria' : 'Nueva categoria')

@section('content')
<form method="POST" action="{{ $editing ? route('categorias.update', $categoria) : route('categorias.store') }}" class="panel p-6 max-w-3xl">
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
            <input class="field" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}" required>
        </div>
        <div>
            <label class="label" for="icono">Icono Font Awesome</label>
            <input class="field" id="icono" name="icono" value="{{ old('icono', $categoria->icono ?? 'fas fa-tags') }}">
        </div>
        <div>
            <label class="label" for="descripcion">Descripcion</label>
            <textarea class="field" id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Guardar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-muted">Cancelar</a>
    </div>
</form>
@endsection
