<?php

namespace Tests\Feature;

use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_base_carga_usuarios_catalogo_y_no_operaciones(): void
    {
        $this->seed();

        $this->assertDatabaseHas('usuarios', ['rol' => 'CONSULTOR']);
        $this->assertDatabaseHas('usuarios', ['rol' => 'COLABORADOR']);
        $this->assertDatabaseHas('usuarios', ['rol' => 'CLIENTE']);
        $this->assertGreaterThanOrEqual(5, \App\Models\Categoria::count());
        $this->assertGreaterThanOrEqual(10, Producto::count());
        $this->assertSame(0, \App\Models\Compra::count());
        $this->assertSame(0, \App\Models\Venta::count());
        $this->assertSame(0, \App\Models\Pedido::count());
        $this->assertSame(0, \App\Models\Pago::count());
        $this->assertSame(0, \App\Models\MovimientoInventario::count());
        $this->assertSame(0, \App\Models\Asiento::count());
    }
}
