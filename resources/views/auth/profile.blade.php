@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-center mb-6">
            <i class="fas fa-user-circle text-red-600 text-6xl"></i>
            <h2 class="text-2xl font-bold mt-3">{{ Auth::user()->name }}</h2>
            <p class="text-gray-600">{{ Auth::user()->email }}</p>
        </div>

        <div class="border-t pt-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">ID de Usuario</p>
                    <p class="font-semibold">{{ Auth::user()->id }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Fecha de Registro</p>
                    <p class="font-semibold">{{ Auth::user()->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection