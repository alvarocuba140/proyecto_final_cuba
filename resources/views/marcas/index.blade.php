@extends('layouts.app')

@section('title', 'Marcas | AutoParts Manager')
@section('eyebrow', 'Catalogos')
@section('page_title', 'Marcas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-gray-500">Controla fabricantes y procedencia de los productos.</p>
        <a href="{{ route('marcas.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva marca</a>
    </div>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Marca</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Pais</th>
                        <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Productos</th>
                        <th class="px-5 py-3 text-right text-xs font-black text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($marcas as $marca)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <p class="font-black">{{ $marca->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $marca->slug }}</p>
                            </td>
                            <td class="px-5 py-4 text-gray-700">{{ $marca->pais ?: 'N/A' }}</td>
                            <td class="px-5 py-4"><span class="badge bg-gray-100 text-gray-700">{{ $marca->productos_count }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('marcas.show', $marca) }}" class="btn btn-muted px-3"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('marcas.edit', $marca) }}" class="btn btn-muted px-3"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('marcas.destroy', $marca) }}" onsubmit="return confirm('Deseas eliminar esta marca?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn bg-red-50 text-red-700 hover:bg-red-100 px-3" type="submit"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center text-gray-500 font-bold">No hay marcas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-gray-100">{{ $marcas->links() }}</div>
    </div>
</div>
@endsection
