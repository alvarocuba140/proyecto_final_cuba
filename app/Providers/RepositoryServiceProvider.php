<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Repositories\ProductoRepository;
use App\Repositories\Contracts\CategoriaRepositoryInterface;
use App\Repositories\CategoriaRepository;
use App\Repositories\Contracts\MarcaRepositoryInterface;
use App\Repositories\MarcaRepository;
use App\Repositories\Contracts\ProveedorRepositoryInterface;
use App\Repositories\ProveedorRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductoRepositoryInterface::class, ProductoRepository::class);
        $this->app->bind(CategoriaRepositoryInterface::class, CategoriaRepository::class);
        $this->app->bind(MarcaRepositoryInterface::class, MarcaRepository::class);
        $this->app->bind(ProveedorRepositoryInterface::class, ProveedorRepository::class);
    }

    public function boot(): void
    {

    }
}
