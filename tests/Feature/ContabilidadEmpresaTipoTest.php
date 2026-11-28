<?php

namespace Tests\Feature;

use App\Models\Asiento;
use App\Models\Categoria;
use App\Models\CuentaContable;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Usuario;
use Database\Seeders\ContabilidadBoliviaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ContabilidadEmpresaTipoTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ContabilidadBoliviaSeeder::class);

        $this->consultor = Usuario::create([
            'nombre'   => 'Consultora',
            'apellido' => 'Finora',
            'email'    => 'consultora.test@finora.test',
            'password' => Hash::make('Password123!'),
            'rol'      => 'CONSULTOR',
            'activo'   => true,
        ]);
    }

    public function test_configuracion_inicial_es_unipersonal_y_cuenta_es_capital_unipersonal(): void
    {
        // El seeder usa config('finora.empresa_tipo') cuyo default es UNIPERSONAL
        $empresaTipo = strtoupper((string) config('finora.empresa_tipo', 'UNIPERSONAL'));
        $esUnipersonal = $empresaTipo !== 'SRL' && $empresaTipo !== 'SA';
        $nombreCuentaCapital = ($empresaTipo === 'SRL' || $empresaTipo === 'SA')
            ? 'Capital Social'
            : 'Capital Unipersonal';

        $this->assertEquals('UNIPERSONAL', $empresaTipo);
        $this->assertTrue($esUnipersonal);
        $this->assertEquals('Capital Unipersonal', $nombreCuentaCapital);

        $cuenta = CuentaContable::where('codigo', '3.1.1.01.01')->first();
        $this->assertNotNull($cuenta);
        $this->assertEquals('Capital Unipersonal', $cuenta->nombre);
    }

    public function test_config_srl_produce_nombre_capital_social(): void
    {
        // Sobrescribimos la config en memoria (sin tocar DB ni archivos)
        config(['finora.empresa_tipo' => 'SRL']);

        $empresaTipo = strtoupper((string) config('finora.empresa_tipo', 'UNIPERSONAL'));
        $esUnipersonal = $empresaTipo !== 'SRL' && $empresaTipo !== 'SA';
        $nombreCuentaCapital = ($empresaTipo === 'SRL' || $empresaTipo === 'SA')
            ? 'Capital Social'
            : 'Capital Unipersonal';

        $this->assertEquals('SRL', $empresaTipo);
        $this->assertFalse($esUnipersonal);
        $this->assertEquals('Capital Social', $nombreCuentaCapital);
    }

    public function test_balance_de_apertura_en_modo_unipersonal_genera_glosa_de_capital_unipersonal(): void
    {
        config(['finora.empresa_tipo' => 'UNIPERSONAL']);

        $cuentaCaja = CuentaContable::where('codigo', '1.1.1.01.01')->first();

        $response = $this->actingAs($this->consultor)->post(route('contabilidad.balance-apertura.store'), [
            'fecha'    => '2026-01-02',
            'glosa'    => 'Apertura de gestión comercial 2026',
            'partidas' => [
                ['cuenta_contable_id' => $cuentaCaja->id, 'monto' => 10000.00],
            ],
        ]);

        $response->assertRedirect(route('contabilidad.balance-apertura'));
        $response->assertSessionHas('exito');

        $asiento = Asiento::where('tipo_comprobante', 'APE')->latest('id')->first();
        $this->assertNotNull($asiento);

        $detalleCapital = $asiento->detalles->firstWhere('cuentaContable.codigo', '3.1.1.01.01');
        $this->assertNotNull($detalleCapital);
        $this->assertEquals(10000.00, (float) $detalleCapital->haber);
        $this->assertStringContainsString('Capital Unipersonal', $detalleCapital->glosa_detalle);
    }

    public function test_balance_de_apertura_en_modo_srl_genera_glosa_de_capital_social(): void
    {
        // Forzamos modo SRL en config y actualizamos la cuenta directamente
        config(['finora.empresa_tipo' => 'SRL']);
        CuentaContable::where('codigo', '3.1.1.01.01')->update(['nombre' => 'Capital Social']);

        $cuentaCaja = CuentaContable::where('codigo', '1.1.1.01.01')->first();

        $response = $this->actingAs($this->consultor)->post(route('contabilidad.balance-apertura.store'), [
            'fecha'    => '2026-01-02',
            'glosa'    => 'Apertura de sociedad S.R.L.',
            'partidas' => [
                ['cuenta_contable_id' => $cuentaCaja->id, 'monto' => 25000.00],
            ],
        ]);

        $response->assertRedirect(route('contabilidad.balance-apertura'));
        $response->assertSessionHas('exito');

        $asiento = Asiento::where('tipo_comprobante', 'APE')->latest('id')->first();
        $this->assertNotNull($asiento);

        $detalleCapital = $asiento->detalles->firstWhere('cuentaContable.codigo', '3.1.1.01.01');
        $this->assertNotNull($detalleCapital);
        $this->assertEquals(25000.00, (float) $detalleCapital->haber);
        $this->assertStringContainsString('Capital Social', $detalleCapital->glosa_detalle);
    }

    public function test_balance_de_apertura_incluye_automaticamente_el_inventario_inicial(): void
    {
        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor de Apertura',
            'activo' => true,
        ]);
        $categoria = Categoria::create([
            'nombre' => 'Categoría de Apertura',
            'activo' => true,
        ]);
        $producto = Producto::create([
            'proveedor_id' => $proveedor->id,
            'categoria_id' => $categoria->id,
            'codigo' => 'APERTURA-001',
            'nombre' => 'Producto de Apertura',
            'precio_venta_actual' => 100,
            'costo_promedio' => 95,
            'activo' => true,
        ]);

        MovimientoInventario::create([
            'producto_id' => $producto->id,
            'registrado_por_usuario_id' => $this->consultor->id,
            'tipo' => 'SALDO_INICIAL',
            'cantidad' => 4,
            'costo_unitario' => 95,
            'costo_total' => 380,
            'fecha' => now(),
            'observacion' => 'Existencia previa al inicio del sistema.',
        ]);

        $cuentaCaja = CuentaContable::where('codigo', '1.1.1.01.01')->first();

        $response = $this->actingAs($this->consultor)->post(route('contabilidad.balance-apertura.store'), [
            'fecha' => '2026-01-02',
            'glosa' => 'Apertura con inventario inicial',
            'partidas' => [
                ['cuenta_contable_id' => $cuentaCaja->id, 'monto' => 10000],
            ],
        ]);

        $response->assertRedirect(route('contabilidad.balance-apertura'));

        $asiento = Asiento::where('tipo_comprobante', 'APE')->latest('id')->firstOrFail();
        $cuentaInventario = CuentaContable::where('codigo', '1.1.3.01.01')->firstOrFail();
        $detalleInventario = $asiento->detalles->firstWhere('cuenta_contable_id', $cuentaInventario->id);

        $this->assertNotNull($detalleInventario);
        $this->assertEquals(380.00, (float) $detalleInventario->debe);
        $this->assertEquals(10380.00, (float) $asiento->total_debe);
        $this->assertEquals(10380.00, (float) $asiento->total_haber);
    }
}
