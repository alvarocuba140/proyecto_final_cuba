<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        $nombre = fake()->unique()->words(3, true);
        return [
            'nombre' => $nombre,
            'sku' => strtoupper(fake()->unique()->bothify('AUTO-###-???')),
            'descripcion' => fake()->paragraphs(3, true),
            'precio' => fake()->randomFloat(2, 100, 50000),
            'stock' => fake()->numberBetween(0, 500),
            'estado' => fake()->randomElement(['activo', 'inactivo', 'discontinuado']),
            'categoria_id' => Categoria::factory(),
            'marca_id' => Marca::factory(),
            'user_id' => User::factory(),
        ];
    }
}