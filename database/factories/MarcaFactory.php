<?php

namespace Database\Factories;

use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarcaFactory extends Factory
{
    protected $model = Marca::class;

    public function definition(): array
    {
        $nombre = fake()->unique()->company();
        return [
            'nombre' => $nombre,
            'slug' => str()->slug($nombre),
            'pais' => fake()->country(),
        ];
    }
}
