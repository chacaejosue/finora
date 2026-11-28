<?php

namespace Tests\Feature;

use App\Models\Asiento;
use App\Models\CuentaContable;
use App\Models\PeriodoContable;
use App\Models\SesionCaja;
use App\Models\Usuario;
use App\Services\CajaService;
use App\Services\ContabilidadService;
use Database\Seeders\ContabilidadBoliviaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Tests\TestCase;

class CajaYPeriodosTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $consultor;
    private Usuario $colaborador;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContabilidadBoliviaSeeder::class);

        $this->consultor = Usuario::create([
            'nombre' => 'Consultora',
            'apellido' => 'Caja',
            'email' => 'consultor.caja@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'CONSULTOR',
            'activo' => true,
        ]);

        $this->colaborador = Usuario::create([
            'nombre' => 'Colaborador',
            'apellido' => 'Caja',
            'email' => 'colaborador.caja@finora.test',
            'password' => Hash::make('Password123!'),
            'rol' => 'COLABORADOR',
            'activo' => true,
        ]);
    }

    public function test_colaborador_puede_ver_caja_pero_solo_consultor_abre_y_cierra_con_arqueo(): void
    {
        $this->actingAs($this->colaborador)
            ->get(route('panel.caja.index'))
            ->assertOk();

        $this->actingAs($this->colaborador)
            ->post(route('panel.caja.abrir'), ['monto_apertura' => 100])
            ->assertForbidden();

        $this->actingAs($this->consultor)
            ->post(route('panel.caja.abrir'), ['monto_apertura' => 100.00])
            ->assertRedirect(route('panel.caja.index'));

        $sesion = SesionCaja::where('estado', 'ABIERTA')->firstOrFail();

        app(CajaService::class)->registrarMovimientoOperativo(
            'INGRESO',
            'VENTA',
            'EFECTIVO',
            250.00,
            'Venta contado #1',
            null,
            $this->colaborador->id
        );

        // Colaborador no puede cerrar caja
        $this->actingAs($this->colaborador)
            ->post(route('panel.caja.cerrar', $sesion), ['monto_real_efectivo' => 350.00])
            ->assertForbidden();

        // Consultor cierra con faltante de Bs 10 (esperado 350, real 340)
        $this->actingAs($this->consultor)
            ->post(route('panel.caja.cerrar', $sesion), [
                'monto_real_efectivo' => 340.00,
                'observacion_cierre' => 'Faltante menor en turno',
            ])
            ->assertRedirect(route('panel.caja.index'));

        $sesion->refresh();
        $this->assertEquals('CERRADA', $sesion->estado);
        $this->assertEquals(350.00, (float) $sesion->monto_esperado_efectivo);
        $this->assertEquals(340.00, (float) $sesion->monto_real_efectivo);
        $this->assertEquals(-10.00, (float) $sesion->diferencia);
        $this->assertNotNull($sesion->asiento_cierre_id);
        $this->assertDatabaseHas('asientos', ['id' => $sesion->asiento_cierre_id, 'total_debe' => 10.00]);
    }

    public function test_periodo_contable_cerrado_bloquea_nuevos_asientos(): void
    {
        $periodo = PeriodoContable::create([
            'anio' => 2026,
            'mes' => 10,
            'estado' => 'ABIERTO',
        ]);

        $this->actingAs($this->consultor)
            ->patch(route('contabilidad.periodos.toggle', $periodo))
            ->assertRedirect(route('contabilidad.periodos', ['anio' => 2026]));

        $this->assertEquals('CERRADO', $periodo->fresh()->estado);

        $caja = CuentaContable::where('codigo', '1.1.1.01.01')->firstOrFail();
        $capital = CuentaContable::where('codigo', '3.1.1.01.01')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);

        app(ContabilidadService::class)->registrarAsientoManual([
            'tipo_comprobante' => 'TRS',
            'fecha' => '2026-10-15',
            'glosa' => 'Asiento en mes cerrado',
        ], [
            ['cuenta_contable_id' => $caja->id, 'debe' => 100, 'haber' => 0],
            ['cuenta_contable_id' => $capital->id, 'debe' => 0, 'haber' => 100],
        ], $this->consultor->id);
    }
}
