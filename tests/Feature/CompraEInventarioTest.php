<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\LoteInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompraEInventarioTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;

    private Proveedor $proveedor;

    private Producto $producto;

    protected function setUp(): void
    {
        parent::setUp();
        $this->consultor = Usuario::create([
            'nombre' => 'Admin',
            'email' => 'admin@finora.test',
            'password' => bcrypt('password'),
            'rol' => 'CONSULTOR',
            'activo' => true,
        ]);

        $this->proveedor = Proveedor::create(['nombre' => 'Natura Cosmeticos', 'activo' => true]);
        $cat = Categoria::create(['nombre' => 'Perfumería']);

        $this->producto = Producto::create([
            'proveedor_id' => $this->proveedor->id,
            'categoria_id' => $cat->id,
            'codigo' => 'PERF-001',
            'nombre' => 'Kaiak Vital',
            'precio_venta_actual' => 45.00,
            'activo' => true,
        ]);
    }

    public function test_crear_compra_en_borrador(): void
    {
        $response = $this->actingAs($this->consultor)->post(route('panel.compras.store'), [
            'proveedor_id' => $this->proveedor->id,
            'detalles' => [
                [
                    'producto_id' => $this->producto->id,
                    'cantidad' => 10,
                    'costo_unitario' => 300.00,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('compras', ['proveedor_id' => $this->proveedor->id, 'estado' => 'BORRADOR']);
        $this->assertDatabaseHas('detalle_compras', ['producto_id' => $this->producto->id, 'cantidad' => 10]);
        $this->assertDatabaseHas('detalle_compras', ['producto_id' => $this->producto->id, 'costo_unitario' => 300.00]);
    }

    public function test_crear_compra_con_costo_unitario_en_bolivianos(): void
    {
        $response = $this->actingAs($this->consultor)->post(route('panel.compras.store'), [
            'proveedor_id' => $this->proveedor->id,
            'detalles' => [
                [
                    'producto_id' => $this->producto->id,
                    'cantidad' => 5,
                    'costo_unitario' => 150.00,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('detalle_compras', [
            'producto_id' => $this->producto->id,
            'cantidad' => 5,
            'costo_unitario' => 150.00,
        ]);
    }

    public function test_recepcion_de_compra_ingresa_inventario(): void
    {
        $compra = Compra::create([
            'proveedor_id' => $this->proveedor->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'estado' => 'EN_CAMINO',
        ]);

        $compra->detalles()->create([
            'producto_id' => $this->producto->id,
            'cantidad' => 15,
            'costo_unitario' => 20.00,
        ]);

        $response = $this->actingAs($this->consultor)->patch(route('panel.compras.estado', $compra), [
            'estado' => 'RECIBIDA',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('compras', ['id' => $compra->id, 'estado' => 'RECIBIDA']);
        $this->assertDatabaseHas('movimientos_inventario', [
            'producto_id' => $this->producto->id,
            'tipo' => 'ENTRADA_COMPRA',
            'cantidad' => 15,
        ]);

        $this->assertEquals(15, $this->producto->fresh()->stock_fisico);
    }

    public function test_recepcion_guarda_datos_manuales_del_lote(): void
    {
        $compra = Compra::create([
            'proveedor_id' => $this->proveedor->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'estado' => 'EN_CAMINO',
        ]);

        $detalle = $compra->detalles()->create([
            'producto_id' => $this->producto->id,
            'cantidad' => 8,
            'costo_unitario' => 20.00,
        ]);

        $response = $this->actingAs($this->consultor)->patch(route('panel.compras.estado', $compra), [
            'estado' => 'RECIBIDA',
            'recepcion' => [
                $detalle->id => [
                    'cantidad' => 8,
                    'ciclo_natura' => 'CICLO-16',
                    'codigo_lote' => 'LOTE-PROV-123',
                    'fecha_vencimiento' => '2027-12-31',
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('lotes_inventario', [
            'detalle_compra_id' => $detalle->id,
            'ciclo_natura' => 'CICLO-16',
            'codigo_lote' => 'LOTE-PROV-123',
            'tipo_lote' => 'PROVEEDOR',
        ]);

        $lote = LoteInventario::where('detalle_compra_id', $detalle->id)->firstOrFail();
        $this->assertSame('2027-12-31', $lote->fecha_vencimiento->format('Y-m-d'));
    }

    public function test_ajuste_de_inventario_genera_asiento_contable_automatico(): void
    {
        $this->seed(\Database\Seeders\ContabilidadBoliviaSeeder::class);

        $this->producto->update(['costo_promedio' => 50.00]);

        // 1. Ajuste de entrada (sobrante): 4 x 50 = Bs 200
        $this->actingAs($this->consultor)->post(route('panel.inventario.ajuste'), [
            'producto_id' => $this->producto->id,
            'tipo' => 'AJUSTE_ENTRADA',
            'cantidad' => 4,
            'observacion' => 'Sobrante hallado en conteo físico',
        ])->assertRedirect();

        $asientoEntrada = \App\Models\Asiento::latest('id')->firstOrFail();
        $this->assertSame('TRS', $asientoEntrada->tipo_comprobante->codigo);
        $this->assertEquals(200.00, (float) $asientoEntrada->total_debe);
        $this->assertEquals(200.00, (float) $asientoEntrada->total_haber);
        $this->assertStringContainsString('Entrada / Sobrante', $asientoEntrada->glosa);

        // 2. Ajuste de salida (merma): 1 x 50 = Bs 50
        $this->actingAs($this->consultor)->post(route('panel.inventario.ajuste'), [
            'producto_id' => $this->producto->id,
            'tipo' => 'AJUSTE_SALIDA',
            'cantidad' => 1,
            'observacion' => 'Producto vencido',
        ])->assertRedirect();

        $asientoSalida = \App\Models\Asiento::latest('id')->firstOrFail();
        $this->assertSame('TRS', $asientoSalida->tipo_comprobante->codigo);
        $this->assertEquals(50.00, (float) $asientoSalida->total_debe);
        $this->assertEquals(50.00, (float) $asientoSalida->total_haber);
        $this->assertStringContainsString('Salida / Merma', $asientoSalida->glosa);
    }

    public function test_pago_de_compra_a_credito_genera_egreso_y_asiento_egr_automatico(): void
    {
        $this->seed(\Database\Seeders\ContabilidadBoliviaSeeder::class);

        $compra = Compra::create([
            'proveedor_id' => $this->proveedor->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'fecha_solicitud' => now(),
            'forma_pago' => 'CREDITO',
            'estado' => 'BORRADOR',
        ]);

        $compra->detalles()->create([
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
            'costo_unitario' => 100.00,
        ]);

        // Recibir compra a crédito -> fija vencimiento a 21 días y queda pendiente de pago
        $this->actingAs($this->consultor)->patch(route('panel.compras.estado', $compra), [
            'estado' => 'RECIBIDA',
        ])->assertRedirect();

        $compra->refresh();
        $this->assertTrue($compra->estaPendientePago());
        $this->assertSame(
            now('America/La_Paz')->addDays(21)->toDateString(),
            $compra->fecha_vencimiento_pago->toDateString()
        );

        // Registrar sesión de caja abierta para verificar egreso automático
        \App\Models\SesionCaja::create([
            'usuario_apertura_id' => $this->consultor->id,
            'fecha_apertura' => now(),
            'monto_apertura' => 500.00,
            'estado' => 'ABIERTA',
        ]);

        // Registrar pago único al proveedor por transferencia
        $this->actingAs($this->consultor)->patch(route('panel.compras.pagar', $compra), [
            'metodo_pago' => 'TRANSFERENCIA',
        ])->assertRedirect();

        $compra->refresh();
        $this->assertFalse($compra->estaPendientePago());
        $this->assertNotNull($compra->pagada_en);
        $this->assertSame('TRANSFERENCIA', $compra->metodo_pago_cancelacion);

        $asientoPago = \App\Models\Asiento::latest('id')->firstOrFail();
        $this->assertSame('EGR', $asientoPago->tipo_comprobante->codigo);
        $this->assertEquals(200.00, (float) $asientoPago->total_debe);
        $this->assertEquals(200.00, (float) $asientoPago->total_haber);

        $this->assertDatabaseHas('movimientos_caja', [
            'tipo' => 'EGRESO',
            'origen' => 'PAGO_PROVEEDOR',
            'metodo' => 'TRANSFERENCIA',
            'monto' => 200.00,
            'referencia_type' => Compra::class,
            'referencia_id' => $compra->id,
        ]);
    }
}
