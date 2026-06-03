<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_obtener_todas_las_categorias()
    {
        Categoria::factory(5)->create();

        $response = $this->getJson('/api/v1/categorias');

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_crear_una_categoria()
    {
        $categoriaData = [
            'nombre' => 'Sistema Eléctrico',
            'descripcion' => 'Componentes eléctricos para automóviles',
            'icono' => 'electrico-icon'
        ];

        $response = $this->postJson('/api/v1/categorias', $categoriaData);

        $response->assertStatus(201);
    }

    #[Test]
    public function puede_ver_una_categoria_especifica()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->getJson("/api/v1/categorias/{$categoria->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_actualizar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        $updateData = [
            'nombre' => 'Motor Actualizado',
            'descripcion' => 'Nueva descripción'
        ];

        $response = $this->putJson("/api/v1/categorias/{$categoria->id}", $updateData);

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_eliminar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->deleteJson("/api/v1/categorias/{$categoria->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function validacion_al_crear_categoria_sin_nombre()
    {
        $response = $this->postJson('/api/v1/categorias', [
            'descripcion' => 'Sin nombre'
        ]);

        $response->assertStatus(422);
    }
}
