<?php

namespace Tests\Feature;

use App\Models\ConfiguracionContable;
use App\Models\CuentaContable;
use App\Models\Usuario;
use App\Services\ContabilidadService;
use Database\Seeders\ContabilidadBoliviaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PlanCuentasPersonalizadoTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContabilidadBoliviaSeeder::class);

        $this->consultor = Usuario::create([
            'nombre' => 'Consultora',
            'apellido' => 'Test',
            'email' => 'consultor.plan@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'CONSULTOR',
            'activo' => true,
        ]);
    }

    public function test_consultor_puede_crear_cuenta_personalizada_con_autonumeracion_y_reasignar_mapeo(): void
    {
        $padre = CuentaContable::where('codigo', '1.1.1.01')->firstOrFail();

        $this->actingAs($this->consultor)
            ->getJson(route('contabilidad.plan-cuentas.sugerir', $padre))
            ->assertOk()
            ->assertJson(['codigo' => '1.1.1.01.02', 'nivel' => 5]);

        $this->actingAs($this->consultor)
            ->post(route('contabilidad.plan-cuentas.store'), [
                'padre_id' => $padre->id,
                'nombre' => 'Caja Sucursal Camiri',
                'permite_movimiento' => '1',
            ])
            ->assertRedirect(route('contabilidad.plan-cuentas'));

        $nuevaCuenta = CuentaContable::where('codigo', '1.1.1.01.02')->firstOrFail();
        $this->assertEquals('Caja Sucursal Camiri', $nuevaCuenta->nombre);
        $this->assertTrue($nuevaCuenta->permite_movimiento);

        $service = app(ContabilidadService::class);
        $roles = $service->asegurarConfiguracionContable()->keyBy('clave');
        $mapeos = $roles->mapWithKeys(fn ($r, $k) => [$k => $r->cuenta_contable_id])->toArray();
        $mapeos['CAJA_MN'] = $nuevaCuenta->id;

        $this->actingAs($this->consultor)
            ->post(route('contabilidad.mapeo-cuentas.update'), ['mapeos' => $mapeos])
            ->assertRedirect(route('contabilidad.plan-cuentas'));

        $this->assertDatabaseHas('configuracion_contable', [
            'clave' => 'CAJA_MN',
            'cuenta_contable_id' => $nuevaCuenta->id,
        ]);

        $asiento = $service->generarAsientoDesdeModelo('COBRO_VENTA', 200.00, [
            'metodo_pago' => 'EFECTIVO',
            'usuario_id' => $this->consultor->id,
        ]);

        $this->assertNotNull($asiento);
        $this->assertTrue($asiento->detalles->contains('cuenta_contable_id', $nuevaCuenta->id));
    }

    public function test_no_permite_desactivar_cuenta_con_saldo_vigente(): void
    {
        $service = app(ContabilidadService::class);
        $caja = CuentaContable::where('codigo', '1.1.1.01.01')->firstOrFail();
        $capital = CuentaContable::where('codigo', '3.1.1.01.01')->firstOrFail();

        $service->registrarAsientoManual([
            'tipo_comprobante' => 'APE',
            'fecha' => now()->toDateString(),
            'glosa' => 'Aporte inicial',
        ], [
            ['cuenta_contable_id' => $caja->id, 'debe' => 500, 'haber' => 0],
            ['cuenta_contable_id' => $capital->id, 'debe' => 0, 'haber' => 500],
        ], $this->consultor->id);

        $this->actingAs($this->consultor)
            ->patch(route('contabilidad.plan-cuentas.toggle', $caja))
            ->assertSessionHasErrors();

        $this->assertTrue($caja->fresh()->activo);
    }
}
