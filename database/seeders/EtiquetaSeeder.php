<?php

namespace Database\Seeders;

use App\Models\Etiqueta;
use Illuminate\Database\Seeder;

class EtiquetaSeeder extends Seeder
{
    public function run(): void
    {
        $etiquetas = [
            'Original', 'Genérico', 'Alta Calidad', 'Económico', 
            'Garantía', 'Importado', 'Nacional', 'Premium', 
            'Segunda Mano', 'Reconstruido', 'Nuevo', 'Liquidación'
        ];

        foreach ($etiquetas as $etiqueta) {
            Etiqueta::create([
                'nombre' => $etiqueta,
                'slug' => str()->slug($etiqueta)
            ]);
        }

        Etiqueta::factory(20)->create();
    }
}