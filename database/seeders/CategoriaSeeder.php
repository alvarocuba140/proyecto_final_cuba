<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Motores', 'slug' => 'motores', 'descripcion' => 'Motores completos y componentes', 'icono' => 'motor-icon'],
            ['nombre' => 'Transmisiones', 'slug' => 'transmisiones', 'descripcion' => 'Cajas de cambio y componentes', 'icono' => 'transmision-icon'],
            ['nombre' => 'Frenos', 'slug' => 'frenos', 'descripcion' => 'Sistemas de frenado', 'icono' => 'freno-icon'],
            ['nombre' => 'Suspensión', 'slug' => 'suspension', 'descripcion' => 'Sistemas de suspensión', 'icono' => 'suspension-icon'],
            ['nombre' => 'Sistema Eléctrico', 'slug' => 'sistema-electrico', 'descripcion' => 'Componentes eléctricos', 'icono' => 'electrico-icon'],
            ['nombre' => 'Escape', 'slug' => 'escape', 'descripcion' => 'Sistemas de escape', 'icono' => 'escape-icon'],
            ['nombre' => 'Refrigeración', 'slug' => 'refrigeracion', 'descripcion' => 'Sistemas de enfriamiento', 'icono' => 'refrigeracion-icon'],
            ['nombre' => 'Accesorios', 'slug' => 'accesorios', 'descripcion' => 'Accesorios y detalles', 'icono' => 'accesorio-icon'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }

        Categoria::factory(10)->create();
    }
}
