<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Etiqueta;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        
        Producto::factory(500)
            ->create()
            ->each(function ($producto) {
                
                $proveedores = Proveedor::inRandomOrder()->take(rand(1, 3))->get();
                foreach ($proveedores as $proveedor) {
                    $producto->proveedores()->attach($proveedor, [
                        'precio_costo' => $producto->precio * 0.7,
                        'ultima_compra' => now()->subDays(rand(1, 90))
                    ]);
                }

                $etiquetas = Etiqueta::inRandomOrder()->take(rand(0, 5))->get();
                $producto->etiquetas()->attach($etiquetas);

                if (rand(1, 100) <= 30) {
                    $numReviews = rand(1, 10);
                    for ($i = 0; $i < $numReviews; $i++) {
                        $producto->valoraciones()->create([
                            'puntuacion' => rand(1, 5),
                            'comentario' => fake()->paragraph(),
                            'user_id' => rand(1, 10)
                        ]);
                    }
                }
            });
    }
}
