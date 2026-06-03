@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-info-circle text-red-600"></i> Detalle del Producto
        </h1>
        <div class="space-x-3">
            <a href="{{ route('productos.edit', $producto->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-all">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('productos.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-all">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $producto->nombre }}</h2>
                    <p class="text-red-200 mt-1">SKU: {{ $producto->sku }}</p>
                </div>
                <div class="bg-white rounded-full px-4 py-2">
                    <span class="font-bold text-red-600">ID #{{ $producto->id }}</span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-info-circle text-red-600"></i> Información General
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Descripción:</span>
                            <span class="text-gray-800">{{ $producto->descripcion ?: 'Sin descripción' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Categoría:</span>
                            <span class="text-gray-800">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                    {{ $producto->categoria->nombre ?? 'N/A' }}
                                </span>
                            </span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Marca:</span>
                            <span class="text-gray-800">{{ $producto->marca->nombre ?? 'N/A' }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Estado:</span>
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $producto->estado === 'activo' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $producto->estado === 'inactivo' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $producto->estado === 'discontinuado' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($producto->estado) }}
                            </span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Creado por:</span>
                            <span class="text-gray-800">{{ $producto->user->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-chart-line text-red-600"></i> Información de Inventario
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Precio:</span>
                            <span class="text-2xl font-bold text-green-600">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Stock:</span>
                            <span class="text-xl font-bold {{ $producto->stock < 10 ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $producto->stock }} unidades
                                @if($producto->stock < 10)
                                    <span class="text-sm text-red-500 ml-2">(Stock bajo)</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Valor inventario:</span>
                            <span class="text-gray-800">${{ number_format($producto->precio * $producto->stock, 2) }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Fecha creación:</span>
                            <span class="text-gray-800">{{ $producto->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 text-gray-600 font-medium">Última actualización:</span>
                            <span class="text-gray-800">{{ $producto->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($producto->proveedores->count() > 0)
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
                    <i class="fas fa-truck text-red-600"></i> Proveedores
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($producto->proveedores as $proveedor)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold">{{ $proveedor->nombre }}</p>
                                <p class="text-sm text-gray-600">{{ $proveedor->email }}</p>
                                <p class="text-sm text-gray-600">{{ $proveedor->telefono }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Precio costo</p>
                                <p class="font-bold text-green-600">${{ number_format($proveedor->pivot->precio_costo, 2) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($producto->etiquetas->count() > 0)
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
                    <i class="fas fa-tags text-red-600"></i> Etiquetas
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($producto->etiquetas as $etiqueta)
                    <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-tag"></i> {{ $etiqueta->nombre }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
