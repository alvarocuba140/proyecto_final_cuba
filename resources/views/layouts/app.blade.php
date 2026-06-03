<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoParts Manager')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background: #f4f6f8; }
        .nav-link { color: #d1d5db; border-radius: 8px; padding: 10px 12px; transition: all .2s ease; }
        .nav-link:hover, .nav-link-active { color: #ffffff; background: rgba(255,255,255,.1); }
        .panel { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 8px; font-weight: 700; padding: 10px 14px; transition: all .2s ease; }
        .btn-primary { background: #dc2626; color: #ffffff; }
        .btn-primary:hover { background: #b91c1c; }
        .btn-secondary { background: #111827; color: #ffffff; }
        .btn-secondary:hover { background: #374151; }
        .btn-muted { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
        .btn-muted:hover { background: #e5e7eb; }
        .field { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 12px; background: #ffffff; }
        .field:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, .15); }
        .label { display: block; color: #374151; font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        .badge { display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 800; }
    </style>
</head>
<body class="min-h-screen text-gray-900">
    <div class="min-h-screen lg:flex">
        <aside class="bg-gray-950 text-white lg:sticky lg:top-0 lg:h-screen lg:w-72">
            <div class="px-5 py-5 border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="h-11 w-11 rounded-lg bg-red-600 flex items-center justify-center">
                        <i class="fas fa-car"></i>
                    </span>
                    <span>
                        <span class="block text-lg font-black">AutoParts</span>
                        <span class="block text-xs text-gray-400">Gestion automotriz</span>
                    </span>
                </a>
            </div>
            <nav class="px-4 py-5 flex gap-2 overflow-x-auto lg:block lg:space-y-2">
                <a href="{{ route('productos.index') }}" class="nav-link {{ request()->routeIs('productos.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-box w-5"></i> Productos
                </a>
                <a href="{{ route('categorias.index') }}" class="nav-link {{ request()->routeIs('categorias.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-tags w-5"></i> Categorias
                </a>
                <a href="{{ route('marcas.index') }}" class="nav-link {{ request()->routeIs('marcas.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-copyright w-5"></i> Marcas
                </a>
                <a href="{{ route('proveedores.index') }}" class="nav-link {{ request()->routeIs('proveedores.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-truck w-5"></i> Proveedores
                </a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
                <div class="px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase text-red-600">@yield('eyebrow', 'Panel')</p>
                        <h1 class="text-xl sm:text-2xl font-black text-gray-950">@yield('page_title', 'AutoParts Manager')</h1>
                    </div>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="btn btn-muted">
                            <i class="fas fa-user-circle"></i>
                            <span class="hidden sm:inline">{{ Auth::user()->name ?? 'Usuario' }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-52 panel overflow-hidden" style="display: none;">
                            <a href="{{ route('profile') }}" class="block px-4 py-3 text-sm hover:bg-gray-50">
                                <i class="fas fa-user mr-2 text-gray-500"></i> Mi perfil
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-700 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesion
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 sm:px-6 lg:px-8 py-8">
                @if(session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 text-green-800 px-4 py-3 font-semibold">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 font-semibold">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
