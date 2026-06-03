@extends('layouts.app')

@section('title', 'Productos | AutoParts Manager')
@section('eyebrow', 'Inventario')
@section('page_title', 'Productos')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="panel p-5">
            <p class="text-sm font-bold text-gray-500">Total productos</p>
            <p class="text-3xl font-black mt-2">{{ number_format($totalProductos) }}</p>
        </div>
        <div class="panel p-5">
            <p class="text-sm font-bold text-gray-500">Stock total</p>
            <p class="text-3xl font-black mt-2">{{ number_format($totalStock) }}</p>
        </div>
        <div class="panel p-5">
            <p class="text-sm font-bold text-gray-500">Valor inventario</p>
            <p class="text-3xl font-black mt-2">${{ number_format($valorInventario, 2) }}</p>
        </div>
        <div class="panel p-5">
            <p class="text-sm font-bold text-gray-500">Stock bajo</p>
            <p class="text-3xl font-black mt-2 text-red-600">{{ number_format($stockBajo) }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-black">Catalogo de productos</h2>
            <p class="text-sm text-gray-500">Administra precios, stock, categorias y marcas.</p>
        </div>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo producto
        </a>
    </div>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Producto</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Precio</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Stock</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Estado</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Categoria</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Marca</th>
                        <th class="px-5 py-3 text-right text-xs font-black text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($productos as $producto)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <p class="font-black text-gray-950">{{ $producto->nombre }}</p>
                                <p class="text-xs text-gray-500 font-mono">{{ $producto->sku }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($producto->descripcion, 80) }}</p>
                            </td>
                            <td class="px-5 py-4 font-black text-green-700">${{ number_format($producto->precio, 2) }}</td>
                            <td class="px-5 py-4">
                                <span class="badge {{ $producto->stock < 10 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $producto->stock }} unidades
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="badge {{ $producto->estado === 'activo' ? 'bg-green-100 text-green-800' : ($producto->estado === 'inactivo' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($producto->estado) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-700">{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                            <td class="px-5 py-4 text-sm text-gray-700">{{ $producto->marca->nombre ?? 'N/A' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('productos.show', $producto) }}" class="btn btn-muted px-3" title="Ver"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-muted px-3" title="Editar"><i class="fas fa-pen"></i></a>
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('Deseas eliminar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn bg-red-50 text-red-700 hover:bg-red-100 px-3" title="Eliminar"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-500">
                                <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                                <p class="font-bold">No hay productos registrados.</p>
                                <a href="{{ route('productos.create') }}" class="btn btn-primary mt-4">Crear producto</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $productos->links() }}
        </div>
    </div>
</div>
@endsection
