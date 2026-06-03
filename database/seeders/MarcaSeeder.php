<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        $marcas = [
            ['nombre' => 'Toyota', 'slug' => 'toyota', 'pais' => 'Japón'],
            ['nombre' => 'Honda', 'slug' => 'honda', 'pais' => 'Japón'],
            ['nombre' => 'Ford', 'slug' => 'ford', 'pais' => 'Estados Unidos'],
            ['nombre' => 'Chevrolet', 'slug' => 'chevrolet', 'pais' => 'Estados Unidos'],
            ['nombre' => 'Volkswagen', 'slug' => 'volkswagen', 'pais' => 'Alemania'],
            ['nombre' => 'BMW', 'slug' => 'bmw', 'pais' => 'Alemania'],
            ['nombre' => 'Mercedes-Benz', 'slug' => 'mercedes-benz', 'pais' => 'Alemania'],
            ['nombre' => 'Nissan', 'slug' => 'nissan', 'pais' => 'Japón'],
            ['nombre' => 'Hyundai', 'slug' => 'hyundai', 'pais' => 'Corea del Sur'],
            ['nombre' => 'Kia', 'slug' => 'kia', 'pais' => 'Corea del Sur'],
        ];

        foreach ($marcas as $marca) {
            Marca::create($marca);
        }

        Marca::factory(15)->create();
    }
}