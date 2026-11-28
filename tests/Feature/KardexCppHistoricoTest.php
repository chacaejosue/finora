<?php

namespace Tests\Feature;

use App\Models\Asiento;
use App\Models\Categoria;
use App\Models\DetalleVenta;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Usuario;
use App\Models\Venta;
use App\Services\ContabilidadService;
use Database\Seeders\ContabilidadBoliviaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KardexCppHistoricoTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContabilidadBoliviaSeeder::class);

        $this->consultor = Usuario::create([
            'nombre' => 'Consultora',
            'apellido' => 'Kardex',
            'email' => 'consultor.kardex@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'CONSULTOR',
            'activo' => true,
        ]);
    }

    public function test_salida_venta_congela_cpp_historico_y_anulacion_revierte_asiento(): void
    {
        $cat = Categoria::create(['nombre' => 'Cuidado', 'slug' => 'cuidado', 'activo' => true]);
        $prov = Proveedor::create(['nombre' => 'Natura', 'activo' => true]);
        $producto = Producto::create([
            'categoria_id' => $cat->id,
            'proveedor_id' => $prov->id,
            'codigo' => 'CPP-001',
            'nombre' => 'Crema CPP',
            'precio_venta_actual' => 100.00,
            'costo_promedio' => 50.00,
            'activo' => true,
        ]);

        MovimientoInventario::create([
            'producto_id' => $producto->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'tipo' => 'SALDO_INICIAL',
            'cantidad' => 10,
            'costo_unitario' => 50.00,
            'costo_total' => 500.00,
            'fecha' => now()->subDay(),
            'observacion' => 'Saldo inicial',
        ]);

        $cliente = Usuario::create([
            'nombre' => 'Cliente',
            'apellido' => 'CPP',
            'email' => 'cliente.cpp@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'CLIENTE',
            'activo' => true,
        ]);

        $venta = Venta::create([
            'cliente_id' => $cliente->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'fecha' => now(),
            'forma_pago' => 'CONTADO',
            'metodo_pago' => 'EFECTIVO',
            'total' => 200.00,
            'estado' => 'BORRADOR',
        ]);

        DetalleVenta::create([
            'venta_id' => $venta->id,
            'producto_id' => $producto->id,
            'cantidad' => 2,
            'precio_unitario' => 100.00,
            'costo_unitario' => 50.00,
            'subtotal' => 200.00,
        ]);

        $this->actingAs($this->consultor)
            ->patch(route('panel.ventas.confirmar', $venta))
            ->assertRedirect(route('panel.ventas.show', $venta));

        // La salida de venta debe haber congelado costo_unitario = 50.00
        $salida = MovimientoInventario::where('tipo', 'SALIDA_VENTA')->firstOrFail();
        $this->assertEquals(50.00, (float) $salida->costo_unitario);
        $this->assertEquals(100.00, (float) $salida->costo_total);

        // Si el producto cambia luego su costo_promedio, la salida histórica NO cambia
        $producto->update(['costo_promedio' => 80.00]);
        $this->assertEquals(50.00, (float) $salida->fresh()->costo_unitario);

        // Contabilizar y luego anular venta: debe revertir los asientos contables
        app(ContabilidadService::class)->contabilizarVenta($venta->fresh());
        $this->assertGreaterThan(0, Asiento::where('estado', 'APROBADO')->count());

        $this->actingAs($this->consultor)
            ->patch(route('panel.ventas.anular', $venta))
            ->assertRedirect(route('panel.ventas.show', $venta));

        $this->assertEquals('ANULADA', $venta->fresh()->estado);
        $this->assertGreaterThanOrEqual(2, $venta->asientos()->where('estado', 'ANULADO')->count());
        $this->assertEquals(0, $venta->asientos()->where('estado', 'APROBADO')->where('glosa', 'not like', 'REVERSIÓN%')->count());
        $this->assertDatabaseHas('movimientos_inventario', [
            'tipo' => 'REVERSO',
            'cantidad' => 2,
            'costo_unitario' => 50.00,
        ]);
    }
}
