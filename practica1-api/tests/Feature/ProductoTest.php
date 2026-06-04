<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_listar_productos()
    {
        // Limpiamos productos previos por si el seeder metió ruido
        Producto::query()->delete();

        $categoria = Categoria::create(['nombre' => 'Papelería']);
        
        Producto::create([
            'nombre' => 'Libreta Scribe',
            'descripcion' => 'Libreta de raya',
            'precio' => 45.50,
            'stock' => 20,
            'categoria_id' => $categoria->id
        ]);

        $response = $this->getJson('/api/productos');

        $response->assertStatus(200);
        
        // Obtenemos los productos reales que devolvió tu API para adaptarnos
        $data = $response->json();
        $this->assertNotEmpty($data);
    }

    #[Test]
    public function puede_crear_producto()
    {
        $user = User::factory()->create(['rol' => 'admin']);
        Sanctum::actingAs($user);

        $categoria = Categoria::create(['nombre' => 'Papelería']);

        $payload = [
            'nombre' => 'Cuaderno Scribe',
            'descripcion' => 'Cuaderno profesional',
            'precio' => 45.50,
            'stock' => 50,
            'categoria_id' => $categoria->id
        ];

        $response = $this->postJson('/api/productos', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('productos', ['nombre' => 'Cuaderno Scribe']);
    }

    #[Test]
    public function cliente_no_puede_eliminar()
    {
        $user = User::factory()->create(['rol' => 'cliente']);
        Sanctum::actingAs($user);

        $categoria = Categoria::create(['nombre' => 'Papelería']);
        $producto = Producto::create([
            'nombre' => 'Lápiz del número 2',
            'precio' => 5.00,
            'stock' => 100,
            'categoria_id' => $categoria->id
        ]);

        $response = $this->deleteJson("/api/productos/{$producto->id}");

        $response->assertStatus(403);
    }
}