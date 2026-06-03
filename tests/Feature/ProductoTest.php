<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $categoria;
    protected $marca;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->categoria = Categoria::factory()->create();
        $this->marca = Marca::factory()->create();
    }

    #[Test]
    public function puede_obtener_todos_los_productos()
    {
        Producto::factory(5)->create([
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);

        $response = $this->getJson('/api/v1/productos');

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_crear_un_producto()
    {
        $productoData = [
            'nombre' => 'Freno de Disco Test',
            'sku' => 'TEST-SKU-001',
            'descripcion' => 'Descripción del producto de prueba',
            'precio' => 1500.00,
            'stock' => 100,
            'estado' => 'activo',
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
        ];

        $response = $this->postJson('/api/v1/productos', $productoData);

        $response->assertStatus(201);
    }

    #[Test]
    public function puede_ver_un_producto_especifico()
    {
        $producto = Producto::factory()->create([
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);

        $response = $this->getJson("/api/v1/productos/{$producto->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_actualizar_un_producto()
    {
        $producto = Producto::factory()->create([
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);

        $updateData = [
            'nombre' => 'Producto Actualizado',
            'precio' => 2500.00,
            'stock' => 50
        ];

        $response = $this->putJson("/api/v1/productos/{$producto->id}", $updateData);

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_eliminar_un_producto()
    {
        $producto = Producto::factory()->create([
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);

        $response = $this->deleteJson("/api/v1/productos/{$producto->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function puede_filtrar_productos_por_categoria()
    {
        $otraCategoria = Categoria::factory()->create();
        
        Producto::factory(3)->create([
            'categoria_id' => $this->categoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);
        
        Producto::factory(2)->create([
            'categoria_id' => $otraCategoria->id,
            'marca_id' => $this->marca->id,
            'user_id' => $this->user->id
        ]);

        $response = $this->getJson("/api/v1/productos/categoria/{$this->categoria->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function validacion_al_crear_producto_sin_campos_requeridos()
    {
        $response = $this->postJson('/api/v1/productos', []);

        $response->assertStatus(422);
    }
}
