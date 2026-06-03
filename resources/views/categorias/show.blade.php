@extends('layouts.app')

@section('title', $categoria->nombre . ' | AutoParts Manager')
@section('eyebrow', 'Categoria')
@section('page_title', $categoria->nombre)

@section('content')
<div class="space-y-6">
    <div class="panel p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-gray-500">{{ $categoria->descripcion ?: 'Sin descripcion' }}</p>
                <p class="text-sm text-gray-400 mt-2">Slug: {{ $categoria->slug }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Editar</a>
                <a href="{{ route('categorias.index') }}" class="btn btn-muted">Volver</a>
            </div>
        </div>
    </div>

    <div class="panel p-6">
        <h2 class="text-lg font-black mb-4">Productos en esta categoria</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($categoria->productos as $producto)
                <a href="{{ route('productos.show', $producto) }}" class="block rounded-lg border border-gray-200 p-4 hover:border-red-300 hover:bg-red-50">
                    <p class="font-black">{{ $producto->nombre }}</p>
                    <p class="text-sm text-gray-500">{{ $producto->marca->nombre ?? 'Sin marca' }} | ${{ number_format($producto->precio, 2) }}</p>
                </a>
            @empty
                <p class="text-gray-500">No hay productos asociados.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
