@extends('layouts.app')

@section('title', 'Categorias | AutoParts Manager')
@section('eyebrow', 'Catalogos')
@section('page_title', 'Categorias')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-gray-500">Organiza los productos por familias y lineas.</p>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva categoria</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($categorias as $categoria)
            <div class="panel p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="h-11 w-11 rounded-lg bg-red-50 text-red-700 flex items-center justify-center mb-4">
                            <i class="{{ $categoria->icono ?: 'fas fa-tags' }}"></i>
                        </div>
                        <h2 class="text-lg font-black">{{ $categoria->nombre }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ $categoria->descripcion ?: 'Sin descripcion' }}</p>
                    </div>
                    <span class="badge bg-gray-100 text-gray-700">{{ $categoria->productos_count }} productos</span>
                </div>
                <div class="flex gap-2 mt-5">
                    <a href="{{ route('categorias.show', $categoria) }}" class="btn btn-muted px-3"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-muted px-3"><i class="fas fa-pen"></i></a>
                    <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" onsubmit="return confirm('Deseas eliminar esta categoria?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn bg-red-50 text-red-700 hover:bg-red-100 px-3" type="submit"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="panel p-8 text-center text-gray-500 md:col-span-2 xl:col-span-3">
                <i class="fas fa-tags text-4xl text-gray-300 mb-3"></i>
                <p class="font-bold">No hay categorias registradas.</p>
            </div>
        @endforelse
    </div>

    {{ $categorias->links() }}
</div>
@endsection
