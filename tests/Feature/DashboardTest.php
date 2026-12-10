<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_inicio_page_loads_correctly(): void
    {
        $response = $this->get(route('inicio'));

        $response->assertStatus(200);
        $response->assertSee('Black Mouth');
    }

    public function test_categorias_crud(): void
    {
        $response = $this->post(route('categorias.store'), [
            'nombre' => 'Espresso Bar',
            'icono' => '☕',
        ]);

        $response->assertRedirect(route('categorias.index'));
        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Espresso Bar',
        ]);
    }

    public function test_productos_crud(): void
    {
        $cat = Categoria::create(['nombre' => 'Filtrados', 'icono' => '⏳']);

        $response = $this->post(route('productos.store'), [
            'nombre' => 'V60 Geisha',
            'categoria_id' => $cat->id,
            'precio' => 14.00,
            'disponible' => '1',
        ]);

        $response->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', [
            'nombre' => 'V60 Geisha',
            'precio' => 14.00,
        ]);

        $indexResponse = $this->get(route('productos.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('V60 Geisha');
    }

    public function test_mesas_crud(): void
    {
        $response = $this->post(route('mesas.store'), [
            'numero' => 'Mesa 1',
            'capacidad' => 4,
            'ubicacion' => 'Terraza',
            'estado' => 'libre',
        ]);

        $response->assertRedirect(route('mesas.index'));
        $this->assertDatabaseHas('mesas', [
            'numero' => 'Mesa 1',
        ]);
    }

    public function test_pedidos_crud(): void
    {
        $cat = Categoria::create(['nombre' => 'Bebidas']);
        $prod = Producto::create(['nombre' => 'Capuccino', 'precio' => 10, 'categoria_id' => $cat->id]);
        $mesa = Mesa::create(['numero' => 'Mesa 2']);

        $response = $this->post(route('pedidos.store'), [
            'mesa_id' => $mesa->id,
            'cliente' => 'Carlos',
            'tipo' => 'mesa',
            'metodo_pago' => 'yape',
            'productos' => [
                [
                    'producto_id' => $prod->id,
                    'cantidad' => 2,
                    'instrucciones' => 'Sin azúcar',
                ],
            ],
        ]);

        $response->assertRedirect(route('pedidos.index'));
        $this->assertDatabaseHas('pedidos', [
            'cliente' => 'Carlos',
            'total' => 20.00,
        ]);
    }
}
