<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\TipoPrenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    /** Prueba 1: usuario autenticado consulta una ruta, ve código 200 y un texto */
    public function test_cliente_ve_su_lista_de_pedidos(): void
    {
        $cliente = User::factory()->create();
        $otro = User::factory()->create();

        Pedido::factory()->for($cliente, 'cliente')->create(['nombre' => 'Uniformes de prueba']);
        Pedido::factory()->for($otro, 'cliente')->create(['nombre' => 'Pedido ajeno']);

        $response = $this->actingAs($cliente)->get(route('pedidos.index'));

        $response->assertOk();
        $response->assertSee('Mis pedidos');
        $response->assertSee('Uniformes de prueba');
        $response->assertDontSee('Pedido ajeno');
    }

    /** Prueba 2: POST válido crea el registro en la base y redirecciona */
    public function test_cliente_puede_crear_un_pedido(): void
    {
        $cliente = User::factory()->create();
        $tipo = TipoPrenda::factory()->create();

        $response = $this->actingAs($cliente)->post(route('pedidos.store'), [
            'nombre' => 'Playeras del equipo',
            'fecha_entrega' => now()->addWeek()->format('Y-m-d'),
            'notas' => 'Entrega urgente',
            'prendas' => [$tipo->id => 5],
            'logos' => [
                ['nombre' => 'Logo del equipo', 'ubicacion' => 'Pecho izquierdo'],
            ],
        ]);

        $response->assertRedirect(route('pedidos.index'));

        $this->assertDatabaseHas('pedidos', [
            'nombre' => 'Playeras del equipo',
            'user_id' => $cliente->id,
            'estado' => 'pendiente',
        ]);
        $this->assertDatabaseHas('pedido_tipo_prenda', [
            'tipo_prenda_id' => $tipo->id,
            'cantidad' => 5,
        ]);
        $this->assertDatabaseHas('logos', [
            'nombre' => 'Logo del equipo',
            'ubicacion' => 'Pecho izquierdo',
        ]);
    }

    /** Prueba 3: POST con información faltante falla la validación */
    public function test_no_se_crea_un_pedido_con_datos_incompletos(): void
    {
        $cliente = User::factory()->create();

        $response = $this->actingAs($cliente)->post(route('pedidos.store'), []);

        $response->assertSessionHasErrors(['nombre', 'prendas', 'logos']);
        $this->assertDatabaseCount('pedidos', 0);
    }

    /** Prueba 4: DELETE elimina el registro (borrado lógico) y redirecciona */
    public function test_admin_puede_eliminar_un_pedido(): void
    {
        $admin = User::factory()->admin()->create();
        $pedido = Pedido::factory()->create();

        $response = $this->actingAs($admin)->delete(route('pedidos.destroy', $pedido));

        $response->assertRedirect(route('admin.pedidos.index'));
        $this->assertSoftDeleted('pedidos', ['id' => $pedido->id]);
    }

    /** Extra: un cliente no puede eliminar pedidos */
    public function test_cliente_no_puede_eliminar_un_pedido(): void
    {
        $cliente = User::factory()->create();
        $pedido = Pedido::factory()->for($cliente, 'cliente')->create();

        $this->actingAs($cliente)
            ->delete(route('pedidos.destroy', $pedido))
            ->assertForbidden();

        $this->assertDatabaseHas('pedidos', ['id' => $pedido->id, 'deleted_at' => null]);
    }

    /** Extra: un cliente no puede ver el pedido de otro cliente */
    public function test_cliente_no_puede_ver_pedido_de_otro(): void
    {
        $cliente = User::factory()->create();
        $pedidoAjeno = Pedido::factory()->create();

        $this->actingAs($cliente)
            ->get(route('pedidos.show', $pedidoAjeno))
            ->assertForbidden();
    }
}