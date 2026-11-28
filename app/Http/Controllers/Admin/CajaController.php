<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MovimientoCaja;
use App\Models\SesionCaja;
use App\Services\ContabilidadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    public function __construct(private ContabilidadService $contabilidad)
    {
    }

    public function index()
    {
        $sesionActiva = SesionCaja::with(['usuarioApertura', 'movimientos.usuario'])
            ->where('estado', 'ABIERTA')
            ->latest('id')
            ->first();

        $resumenActiva = null;
        if ($sesionActiva) {
            $ingresosEfectivo = (float) $sesionActiva->movimientos->where('tipo', 'INGRESO')->where('metodo', 'EFECTIVO')->sum('monto');
            $egresosEfectivo = (float) $sesionActiva->movimientos->where('tipo', 'EGRESO')->where('metodo', 'EFECTIVO')->sum('monto');
            $ingresosBancos = (float) $sesionActiva->movimientos->where('tipo', 'INGRESO')->where('metodo', '!=', 'EFECTIVO')->sum('monto');
            $egresosBancos = (float) $sesionActiva->movimientos->where('tipo', 'EGRESO')->where('metodo', '!=', 'EFECTIVO')->sum('monto');

            $resumenActiva = [
                'ingresos_efectivo' => round($ingresosEfectivo, 2),
                'egresos_efectivo' => round($egresosEfectivo, 2),
                'esperado_efectivo' => round((float) $sesionActiva->monto_apertura + $ingresosEfectivo - $egresosEfectivo, 2),
                'ingresos_bancos' => round($ingresosBancos, 2),
                'egresos_bancos' => round($egresosBancos, 2),
            ];
        }

        $historialSesiones = SesionCaja::with(['usuarioApertura', 'usuarioCierre', 'asientoCierre'])
            ->where('estado', 'CERRADA')
            ->orderByDesc('fecha_cierre')
            ->limit(15)
            ->get();

        return view('panel.caja.index', compact('sesionActiva', 'resumenActiva', 'historialSesiones'));
    }

    public function abrir(Request $request)
    {
        if (SesionCaja::where('estado', 'ABIERTA')->exists()) {
            return back()->withErrors(['error' => 'Ya existe una caja abierta. Ciérrala antes de abrir una nueva sesión.']);
        }

        $validated = $request->validate([
            'monto_apertura' => ['required', 'numeric', 'min:0'],
            'observacion_apertura' => ['nullable', 'string', 'max:500'],
        ]);

        SesionCaja::create([
            'usuario_apertura_id' => $request->user()->id,
            'fecha_apertura' => now(),
            'monto_apertura' => round((float) $validated['monto_apertura'], 2),
            'estado' => 'ABIERTA',
            'observacion_apertura' => $validated['observacion_apertura'] ?? null,
        ]);

        return redirect()->route('panel.caja.index')
            ->with('exito', 'Caja abierta correctamente. Lista para registrar operaciones del día.');
    }

    public function registrarMovimiento(Request $request)
    {
        $sesion = SesionCaja::where('estado', 'ABIERTA')->latest('id')->first();
        if (! $sesion) {
            return back()->withErrors(['error' => 'No hay una sesión de caja abierta actualmente.']);
        }

        $validated = $request->validate([
            'tipo' => ['required', 'in:INGRESO,EGRESO'],
            'metodo' => ['required', 'string', 'max:30'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'concepto' => ['required', 'string', 'max:255'],
        ]);

        MovimientoCaja::create([
            'sesion_caja_id' => $sesion->id,
            'usuario_id' => $request->user()->id,
            'tipo' => $validated['tipo'],
            'origen' => 'MANUAL',
            'metodo' => strtoupper($validated['metodo']),
            'monto' => round((float) $validated['monto'], 2),
            'concepto' => trim($validated['concepto']),
            'fecha' => now(),
        ]);

        return redirect()->route('panel.caja.index')
            ->with('exito', 'Movimiento registrado en la sesión de caja activa.');
    }

    public function cerrar(Request $request, SesionCaja $sesion)
    {
        if ($sesion->estado === 'CERRADA') {
            return back()->withErrors(['error' => 'Esta sesión de caja ya se encuentra cerrada.']);
        }

        $validated = $request->validate([
            'monto_real_efectivo' => ['required', 'numeric', 'min:0'],
            'observacion_cierre' => ['nullable', 'string', 'max:500'],
        ]);

        $esperado = $sesion->calcularSaldoEsperadoEfectivo();
        $real = round((float) $validated['monto_real_efectivo'], 2);
        $diferencia = round($real - $esperado, 2);

        DB::transaction(function () use ($sesion, $request, $validated, $esperado, $real, $diferencia) {
            $asientoId = null;

            if (abs($diferencia) >= 0.01) {
                $cuentaCaja = $this->contabilidad->resolverCuenta('CAJA_MN', '1.1.1.01.01');
                if ($diferencia < 0) {
                    $cuentaDiff = $this->contabilidad->resolverCuenta('FALTANTE_CAJA', '6.3.1.01.01');
                    $montoAbs = abs($diferencia);
                    if ($cuentaCaja && $cuentaDiff) {
                        $asiento = $this->contabilidad->registrarAsientoManual([
                            'tipo_comprobante' => 'TRS',
                            'fecha' => now()->toDateString(),
                            'glosa' => sprintf('Arqueo de Caja #%d: Faltante de efectivo por Bs %s', $sesion->id, number_format($montoAbs, 2)),
                        ], [
                            ['cuenta_contable_id' => $cuentaDiff->id, 'glosa_detalle' => 'Faltante en arqueo de caja', 'debe' => $montoAbs, 'haber' => 0],
                            ['cuenta_contable_id' => $cuentaCaja->id, 'glosa_detalle' => 'Ajuste de saldo en Caja M/N', 'debe' => 0, 'haber' => $montoAbs],
                        ], $request->user()->id);
                        $asientoId = $asiento->id;
                    }
                } else {
                    $cuentaDiff = $this->contabilidad->resolverCuenta('SOBRANTE_CAJA', '4.2.1.01.01');
                    if ($cuentaCaja && $cuentaDiff) {
                        $asiento = $this->contabilidad->registrarAsientoManual([
                            'tipo_comprobante' => 'TRS',
                            'fecha' => now()->toDateString(),
                            'glosa' => sprintf('Arqueo de Caja #%d: Sobrante de efectivo por Bs %s', $sesion->id, number_format($diferencia, 2)),
                        ], [
                            ['cuenta_contable_id' => $cuentaCaja->id, 'glosa_detalle' => 'Ingreso por sobrante en arqueo de caja', 'debe' => $diferencia, 'haber' => 0],
                            ['cuenta_contable_id' => $cuentaDiff->id, 'glosa_detalle' => 'Sobrante en arqueo de caja', 'debe' => 0, 'haber' => $diferencia],
                        ], $request->user()->id);
                        $asientoId = $asiento->id;
                    }
                }
            }

            $sesion->update([
                'usuario_cierre_id' => $request->user()->id,
                'fecha_cierre' => now(),
                'monto_esperado_efectivo' => $esperado,
                'monto_real_efectivo' => $real,
                'diferencia' => $diferencia,
                'estado' => 'CERRADA',
                'observacion_cierre' => $validated['observacion_cierre'] ?? null,
                'asiento_cierre_id' => $asientoId,
            ]);
        });

        return redirect()->route('panel.caja.index')
            ->with('exito', sprintf('Caja cerrada. Esperado: Bs %s | Real: Bs %s | Diferencia: Bs %s.', number_format($esperado, 2), number_format($real, 2), number_format($diferencia, 2)));
    }
}
