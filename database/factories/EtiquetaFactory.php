<?php

namespace Database\Factories;

use App\Models\Etiqueta;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtiquetaFactory extends Factory
{
    protected $model = Etiqueta::class;

    public function definition(): array
    {
        $nombre = fake()->unique()->word();
        return [
            'nombre' => $nombre,
            'slug' => str()->slug($nombre),
        ];
    }
}