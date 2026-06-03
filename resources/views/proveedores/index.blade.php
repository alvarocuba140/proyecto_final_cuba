@extends('layouts.app')

@section('title', 'Proveedores | AutoParts Manager')
@section('eyebrow', 'Compras')
@section('page_title', 'Proveedores')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-gray-500">Gestiona contactos, RFC y relacion con productos.</p>
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo proveedor</a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        @forelse($proveedores as $proveedor)
            <div class="panel p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-black">{{ $proveedor->nombre }}</h2>
                        <p class="text-sm text-gray-500 mt-1"><i class="fas fa-envelope w-5"></i>{{ $proveedor->email }}</p>
                        <p class="text-sm text-gray-500 mt-1"><i class="fas fa-phone w-5"></i>{{ $proveedor->telefono }}</p>
                        <p class="text-sm text-gray-500 mt-1"><i class="fas fa-map-marker-alt w-5"></i>{{ $proveedor->direccion }}</p>
                        <p class="text-xs text-gray-400 mt-2">RFC: {{ $proveedor->rfc }}</p>
                    </div>
                    <span class="badge bg-gray-100 text-gray-700">{{ $proveedor->productos_count }} productos</span>
                </div>
                <div class="flex gap-2 mt-5">
                    <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-muted px-3"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-muted px-3"><i class="fas fa-pen"></i></a>
                    <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}" onsubmit="return confirm('Deseas eliminar este proveedor?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn bg-red-50 text-red-700 hover:bg-red-100 px-3" type="submit"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="panel p-8 text-center text-gray-500 xl:col-span-2">
                <i class="fas fa-truck text-4xl text-gray-300 mb-3"></i>
                <p class="font-bold">No hay proveedores registrados.</p>
            </div>
        @endforelse
    </div>

    {{ $proveedores->links() }}
</div>
@endsection
