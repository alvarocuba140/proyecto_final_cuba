@extends('layouts.app')

@php($editing = $proveedor->exists)

@section('title', ($editing ? 'Editar proveedor' : 'Nuevo proveedor') . ' | AutoParts Manager')
@section('eyebrow', 'Compras')
@section('page_title', $editing ? 'Editar proveedor' : 'Nuevo proveedor')

@section('content')
<form method="POST" action="{{ $editing ? route('proveedores.update', $proveedor) : route('proveedores.store') }}" class="panel p-6 max-w-4xl">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 font-semibold">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="label" for="nombre">Nombre</label>
            <input class="field" id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" required>
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email', $proveedor->email) }}" required>
        </div>
        <div>
            <label class="label" for="telefono">Telefono</label>
            <input class="field" id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" required>
        </div>
        <div>
            <label class="label" for="rfc">RFC</label>
            <input class="field" id="rfc" name="rfc" value="{{ old('rfc', $proveedor->rfc) }}" required maxlength="13">
        </div>
        <div class="md:col-span-2">
            <label class="label" for="direccion">Direccion</label>
            <input class="field" id="direccion" name="direccion" value="{{ old('direccion', $proveedor->direccion) }}" required>
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Guardar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-muted">Cancelar</a>
    </div>
</form>
@endsection
