<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        $nombre = fake()->unique()->words(2, true);
        return [
            'nombre' => $nombre,
            'slug' => str()->slug($nombre),
            'descripcion' => fake()->paragraph(),
            'icono' => fake()->randomElement(['motor-icon', 'llanta-icon', 'freno-icon', 'electrico-icon']),
        ];
    }
}