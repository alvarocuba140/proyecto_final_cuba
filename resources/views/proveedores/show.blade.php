@extends('layouts.app')

@section('title', $proveedor->nombre . ' | AutoParts Manager')
@section('eyebrow', 'Proveedor')
@section('page_title', $proveedor->nombre)

@section('content')
<div class="space-y-6">
    <div class="panel p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <p><span class="font-black">Email:</span> {{ $proveedor->email }}</p>
            <p><span class="font-black">Telefono:</span> {{ $proveedor->telefono }}</p>
            <p><span class="font-black">RFC:</span> {{ $proveedor->rfc }}</p>
            <p><span class="font-black">Direccion:</span> {{ $proveedor->direccion }}</p>
        </div>
        <div class="flex gap-2 mt-6">
            <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Editar</a>
            <a href="{{ route('proveedores.index') }}" class="btn btn-muted">Volver</a>
        </div>
    </div>

    <div class="panel p-6">
        <h2 class="text-lg font-black mb-4">Productos asociados</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($proveedor->productos as $producto)
                <a href="{{ route('productos.show', $producto) }}" class="block rounded-lg border border-gray-200 p-4 hover:border-red-300 hover:bg-red-50">
                    <p class="font-black">{{ $producto->nombre }}</p>
                    <p class="text-sm text-gray-500">{{ $producto->marca->nombre ?? 'Sin marca' }} | {{ $producto->categoria->nombre ?? 'Sin categoria' }}</p>
                    <p class="text-sm font-bold text-green-700 mt-2">${{ number_format($producto->precio, 2) }}</p>
                </a>
            @empty
                <p class="text-gray-500">No hay productos asociados.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
