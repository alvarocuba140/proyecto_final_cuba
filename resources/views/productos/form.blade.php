@extends('layouts.app')

@php($editing = $producto->exists)

@section('title', ($editing ? 'Editar producto' : 'Nuevo producto') . ' | AutoParts Manager')
@section('eyebrow', 'Inventario')
@section('page_title', $editing ? 'Editar producto' : 'Nuevo producto')

@section('content')
<form method="POST" action="{{ $editing ? route('productos.update', $producto) : route('productos.store') }}" class="panel p-6 max-w-5xl">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3">
            <p class="font-black">Revisa los campos marcados.</p>
            <p class="text-sm">{{ $errors->first() }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="label" for="nombre">Nombre</label>
            <input class="field" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
        </div>
        <div>
            <label class="label" for="sku">SKU</label>
            <input class="field" id="sku" name="sku" value="{{ old('sku', $producto->sku) }}" required>
        </div>
        <div>
            <label class="label" for="precio">Precio</label>
            <input class="field" id="precio" name="precio" type="number" min="0" step="0.01" value="{{ old('precio', $producto->precio) }}" required>
        </div>
        <div>
            <label class="label" for="stock">Stock</label>
            <input class="field" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $producto->stock) }}" required>
        </div>
        <div>
            <label class="label" for="categoria_id">Categoria</label>
            <select class="field" id="categoria_id" name="categoria_id" required>
                <option value="">Seleccionar categoria</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="marca_id">Marca</label>
            <select class="field" id="marca_id" name="marca_id" required>
                <option value="">Seleccionar marca</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}" @selected(old('marca_id', $producto->marca_id) == $marca->id)>{{ $marca->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="estado">Estado</label>
            <select class="field" id="estado" name="estado" required>
                @foreach(['activo' => 'Activo', 'inactivo' => 'Inactivo', 'discontinuado' => 'Discontinuado'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('estado', $producto->estado) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="label" for="descripcion">Descripcion</label>
            <textarea class="field" id="descripcion" name="descripcion" rows="5" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 mt-6">
        <button class="btn btn-primary" type="submit">
            <i class="fas fa-save"></i> Guardar
        </button>
        <a href="{{ route('productos.index') }}" class="btn btn-muted">Cancelar</a>
    </div>
</form>
@endsection
