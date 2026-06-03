@extends('layouts.app')

@section('title', $marca->nombre . ' | AutoParts Manager')
@section('eyebrow', 'Marca')
@section('page_title', $marca->nombre)

@section('content')
<div class="space-y-6">
    <div class="panel p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-gray-500">Pais: {{ $marca->pais ?: 'N/A' }}</p>
            <p class="text-sm text-gray-400 mt-2">Slug: {{ $marca->slug }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('marcas.edit', $marca) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Editar</a>
            <a href="{{ route('marcas.index') }}" class="btn btn-muted">Volver</a>
        </div>
    </div>

    <div class="panel p-6">
        <h2 class="text-lg font-black mb-4">Productos de la marca</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($marca->productos as $producto)
                <a href="{{ route('productos.show', $producto) }}" class="block rounded-lg border border-gray-200 p-4 hover:border-red-300 hover:bg-red-50">
                    <p class="font-black">{{ $producto->nombre }}</p>
                    <p class="text-sm text-gray-500">{{ $producto->categoria->nombre ?? 'Sin categoria' }} | ${{ number_format($producto->precio, 2) }}</p>
                </a>
            @empty
                <p class="text-gray-500">No hay productos asociados.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
