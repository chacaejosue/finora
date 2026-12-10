<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asiento;
use App\Models\ConfiguracionContable;
use App\Models\ConfiguracionEmpresa;
use App\Models\CuentaContable;
use App\Models\DetalleAsiento;
use App\Models\MovimientoInventario;
use App\Models\PeriodoContable;
use App\Models\Producto;
use App\Services\ContabilidadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class ContabilidadController extends Controller
{
    public function __construct(private ContabilidadService $contabilidad)
    {
        if (CuentaContable::count() === 0) {
            (new \Database\Seeders\ContabilidadBoliviaSeeder())->run();
        }
    }

    /**
     * 1. Dashboard / Resumen Contable en tiempo real.
     */
    public function index(Request $request)
    {
        $anio = $request->input('anio', now()->year);
        $mes = $request->input('mes', now()->month);

        // Sumas de saldos actuales por tipo de cuenta
        $saldosPorTipo = DB::table('detalles_asiento')
            ->join('cuentas_contables', 'detalles_asiento.cuenta_contable_id', '=', 'cuentas_contables.id')
            ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
            ->where('asientos.estado', 'APROBADO')
            ->select(
                'cuentas_contables.tipo',
                DB::raw('SUM(detalles_asiento.debe) as total_debe'),
                DB::raw('SUM(detalles_asiento.haber) as total_haber')
            )
            ->groupBy('cuentas_contables.tipo')
            ->get()
            ->keyBy('tipo');

        // Cálculos patrimoniales
        $activoDebe = (float) ($saldosPorTipo->get('ACTIVO')?->total_debe ?? 0);
        $activoHaber = (float) ($saldosPorTipo->get('ACTIVO')?->total_haber ?? 0);
        $totalActivo = max(0, $activoDebe - $activoHaber);

        $pasivoDebe = (float) ($saldosPorTipo->get('PASIVO')?->total_debe ?? 0);
        $pasivoHaber = (float) ($saldosPorTipo->get('PASIVO')?->total_haber ?? 0);
        $totalPasivo = max(0, $pasivoHaber - $pasivoDebe);

        $patrimonioDebe = (float) ($saldosPorTipo->get('PATRIMONIO')?->total_debe ?? 0);
        $patrimonioHaber = (float) ($saldosPorTipo->get('PATRIMONIO')?->total_haber ?? 0);
        $totalPatrimonioBase = $patrimonioHaber - $patrimonioDebe;

        $ingresosHaber = (float) ($saldosPorTipo->get('INGRESO')?->total_haber ?? 0);
        $ingresosDebe = (float) ($saldosPorTipo->get('INGRESO')?->total_debe ?? 0);
        $totalIngresos = max(0, $ingresosHaber - $ingresosDebe);

        $costosDebe = (float) ($saldosPorTipo->get('COSTO')?->total_debe ?? 0);
        $costosHaber = (float) ($saldosPorTipo->get('COSTO')?->total_haber ?? 0);
        $totalCostos = max(0, $costosDebe - $costosHaber);

        $gastosDebe = (float) ($saldosPorTipo->get('GASTO')?->total_debe ?? 0);
        $gastosHaber = (float) ($saldosPorTipo->get('GASTO')?->total_haber ?? 0);
        $totalGastos = max(0, $gastosDebe - $gastosHaber);

        $resultadoGestion = $totalIngresos - ($totalCostos + $totalGastos);
        $patrimonioNeto = $totalPatrimonioBase + $resultadoGestion;

        // Indicadores tributarios específicos (IVA Crédito Fiscal vs Débito Fiscal)
        $cuentaCreditoFiscal = CuentaContable::where('codigo', '1.1.2.03.01')->first();
        $cuentaDebitoFiscal = CuentaContable::where('codigo', '2.1.2.01.01')->first();
        $cuentaItPorPagar = CuentaContable::where('codigo', '2.1.2.02.01')->first();

        $saldoCreditoFiscal = $cuentaCreditoFiscal
            ? (float) DB::table('detalles_asiento')
                ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
                ->where('asientos.estado', 'APROBADO')
                ->where('detalles_asiento.cuenta_contable_id', $cuentaCreditoFiscal->id)
                ->selectRaw('SUM(debe) - SUM(haber) as saldo')
                ->value('saldo') ?? 0
            : 0;

        $saldoDebitoFiscalMes = $cuentaDebitoFiscal
            ? (float) DB::table('detalles_asiento')
                ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
                ->where('asientos.estado', 'APROBADO')
                ->where('detalles_asiento.cuenta_contable_id', $cuentaDebitoFiscal->id)
                ->whereYear('asientos.fecha', $anio)
                ->whereMonth('asientos.fecha', $mes)
                ->selectRaw('SUM(haber) - SUM(debe) as saldo')
                ->value('saldo') ?? 0
            : 0;

        $saldoItMes = $cuentaItPorPagar
            ? (float) DB::table('detalles_asiento')
                ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
                ->where('asientos.estado', 'APROBADO')
                ->where('detalles_asiento.cuenta_contable_id', $cuentaItPorPagar->id)
                ->whereYear('asientos.fecha', $anio)
                ->whereMonth('asientos.fecha', $mes)
                ->selectRaw('SUM(haber) - SUM(debe) as saldo')
                ->value('saldo') ?? 0
            : 0;

        // Últimos 8 asientos para monitor rápido
        $ultimosAsientos = Asiento::with(['usuario'])
            ->latest('id')
            ->take(8)
            ->get();

        $totalAsientos = Asiento::count();
        $asientosAutomaticos = Asiento::whereNotNull('contabilizable_type')->count();
        $asientosManuales = Asiento::whereNull('contabilizable_type')->count();

        return view('panel.contabilidad.index', compact(
            'totalActivo',
            'totalPasivo',
            'patrimonioNeto',
            'totalIngresos',
            'totalCostos',
            'totalGastos',
            'resultadoGestion',
            'saldoCreditoFiscal',
            'saldoDebitoFiscalMes',
            'saldoItMes',
            'ultimosAsientos',
            'totalAsientos',
            'asientosAutomaticos',
            'asientosManuales',
            'anio',
            'mes'
        ));
    }

    /**
     * 2. Balance de Apertura inicial formal y formulario.
     */
    public function balanceApertura()
    {
        $asientoApertura = Asiento::with(['detalles.cuentaContable'])
            ->where('tipo_comprobante', 'APE')
            ->where('estado', 'APROBADO')
            ->latest('id')
            ->first();

        $valorInventarioInicial = round((float) MovimientoInventario::where('tipo', 'SALDO_INICIAL')
            ->sum('costo_total'), 2);

        $cuentasActivo = CuentaContable::where('tipo', 'ACTIVO')
            ->where('permite_movimiento', true)
            ->orderBy('codigo')
            ->get();

        $cuentasPasivo = CuentaContable::where('tipo', 'PASIVO')
            ->where('permite_movimiento', true)
            ->orderBy('codigo')
            ->get();

        $empresaConfig = ConfiguracionEmpresa::obtenerActiva();
        $cuentaCapitalSocial = $this->contabilidad->resolverCuenta('CAPITAL_EMPRESA', '3.1.1.01.01');

        return view('panel.contabilidad.balance-apertura', compact(
            'asientoApertura',
            'cuentasActivo',
            'cuentasPasivo',
            'cuentaCapitalSocial',
            'empresaConfig',
            'valorInventarioInicial'
        ));
    }

    /**
     * Guarda el Balance de Apertura inicial.
     */
    public function storeBalanceApertura(Request $request)
    {
        $validated = $request->validate([
            'fecha'                        => ['required', 'date'],
            'glosa'                        => ['required', 'string', 'max:500'],
            'partidas'                     => ['required', 'array', 'min:1'],
            'partidas.*.cuenta_contable_id' => ['required', 'exists:cuentas_contables,id'],
            'partidas.*.monto'             => ['required', 'numeric', 'min:0'],
        ]);

        $empresaConfig = ConfiguracionEmpresa::obtenerActiva();
        $nombreCapital = $empresaConfig['nombre_cuenta_capital'];

        $cuentaCapital = $this->contabilidad->resolverCuenta('CAPITAL_EMPRESA', '3.1.1.01.01')
            ?? CuentaContable::where('codigo', '3.1.1.01.01')->firstOrFail();
        $cuentaInventario = $this->contabilidad->resolverCuenta('INVENTARIO_MERCADERIAS', '1.1.3.01.01')
            ?? CuentaContable::where('codigo', '1.1.3.01.01')->firstOrFail();

        $detalles    = [];
        $totalActivo = 0.0;
        $totalPasivo = 0.0;

        foreach ($validated['partidas'] as $item) {
            $monto = (float) $item['monto'];
            if ($monto <= 0) {
                continue;
            }

            $cuenta = CuentaContable::find($item['cuenta_contable_id']);
            if (! $cuenta) {
                continue;
            }

            // El inventario inicial se toma automáticamente del kardex para
            // evitar que se registre dos veces manualmente en la apertura.
            if ($cuenta->id === $cuentaInventario->id) {
                continue;
            }

            if ($cuenta->tipo === 'ACTIVO') {
                $totalActivo += $monto;
                $detalles[] = [
                    'cuenta_contable_id' => $cuenta->id,
                    'glosa_detalle'      => 'Saldo inicial ' . $cuenta->nombre,
                    'debe'               => $monto,
                    'haber'              => 0,
                ];
            } elseif ($cuenta->tipo === 'PASIVO') {
                $totalPasivo += $monto;
                $detalles[] = [
                    'cuenta_contable_id' => $cuenta->id,
                    'glosa_detalle'      => 'Saldo inicial obligación ' . $cuenta->nombre,
                    'debe'               => 0,
                    'haber'              => $monto,
                ];
            }
        }

        $valorInventarioInicial = round((float) MovimientoInventario::where('tipo', 'SALDO_INICIAL')
            ->sum('costo_total'), 2);

        if ($valorInventarioInicial > 0) {
            $totalActivo += $valorInventarioInicial;
            $detalles[] = [
                'cuenta_contable_id' => $cuentaInventario->id,
                'glosa_detalle'      => 'Existencias iniciales cargadas desde el inventario de apertura',
                'debe'               => $valorInventarioInicial,
                'haber'              => 0,
            ];
        }

        // Capital = Activo - Pasivo  (Norma Contable N.° 1)
        $capitalInicial = round($totalActivo - $totalPasivo, 2);
        if ($capitalInicial < 0) {
            return back()->withErrors(['error' => 'El total del pasivo inicial no puede superar al activo para apertura de actividades.']);
        }

        if ($capitalInicial > 0) {
            $detalles[] = [
                'cuenta_contable_id' => $cuentaCapital->id,
                'glosa_detalle'      => 'Aporte y conformación de ' . $nombreCapital . ' inicial',
                'debe'               => 0,
                'haber'              => $capitalInicial,
            ];
        }

        try {
            $asientoPrevio = Asiento::where('tipo_comprobante', 'APE')
                ->where('estado', 'APROBADO')
                ->first();
            if ($asientoPrevio) {
                $this->contabilidad->revertirAsiento($asientoPrevio, 'Reemplazo por nuevo Balance de Apertura', auth()->id());
            }

            $this->contabilidad->registrarBalanceApertura([
                'fecha' => $validated['fecha'],
                'glosa' => $validated['glosa'],
            ], $detalles, auth()->id());

            return redirect()->route('contabilidad.balance-apertura')
                ->with('exito', 'Balance de Apertura registrado con éxito. Se generó el Comprobante de Apertura (APE).');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Error al registrar balance de apertura: ' . $e->getMessage()]);
        }
    }

    /**
     * 3. Libro Diario general.
     */
    public function libroDiario(Request $request)
    {
        $query = Asiento::with(['detalles.cuentaContable', 'usuario']);

        if ($request->filled('tipo_id')) {
            $query->where('tipo_comprobante', strtoupper((string) $request->input('tipo_id')));
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->input('fecha_desde'));
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->input('fecha_hasta'));
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('numero', 'like', "%{$s}%")
                    ->orWhere('glosa', 'like', "%{$s}%");
            });
        }

        $asientos = $query->orderBy('fecha', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $tiposComprobante = Asiento::catalogoTiposComprobante();

        return view('panel.contabilidad.libro-diario', compact('asientos', 'tiposComprobante'));
    }

    /**
     * Formulario de Nuevo Asiento Manual.
     */
    public function createAsiento()
    {
        $tiposComprobante = Asiento::catalogoTiposComprobante();
        $cuentas = CuentaContable::where('permite_movimiento', true)
            ->where('activo', true)
            ->orderBy('codigo')
            ->get();

        return view('panel.contabilidad.asientos-crear', compact('tiposComprobante', 'cuentas'));
    }

    /**
     * Guarda un Asiento Manual con validación en vivo de partida doble.
     */
    public function storeAsiento(Request $request)
    {
        $validated = $request->validate([
            'tipo_comprobante_id' => ['required', Rule::in(array_keys(Asiento::TIPOS_COMPROBANTE))],
            'fecha' => ['required', 'date'],
            'glosa' => ['required', 'string', 'max:600'],
            'detalles' => ['required', 'array', 'min:2'],
            'detalles.*.cuenta_contable_id' => ['required', 'exists:cuentas_contables,id'],
            'detalles.*.debe' => ['nullable', 'numeric', 'min:0'],
            'detalles.*.haber' => ['nullable', 'numeric', 'min:0'],
            'detalles.*.glosa_detalle' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $asiento = $this->contabilidad->registrarAsientoManual([
                'tipo_comprobante' => $validated['tipo_comprobante_id'],
                'fecha' => $validated['fecha'],
                'glosa' => $validated['glosa'],
            ], $validated['detalles'], auth()->id());

            return redirect()->route('contabilidad.libro-diario')
                ->with('exito', "Comprobante {$asiento->numero} registrado exitosamente.");
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['partida_doble' => $e->getMessage()]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => 'Error al guardar comprobante: ' . $e->getMessage()]);
        }
    }

    /**
     * Anula un asiento contable generando el contra-asiento de reversión.
     */
    public function anularAsiento(Request $request, Asiento $asiento)
    {
        $motivo = $request->input('motivo', 'Anulación manual solicitada por el usuario');

        if ($asiento->estado === 'ANULADO') {
            return back()->withErrors(['error' => 'El comprobante ya se encuentra anulado.']);
        }

        try {
            $reverso = $this->contabilidad->revertirAsiento($asiento, $motivo, auth()->id());

            return redirect()->route('contabilidad.libro-diario')
                ->with('exito', "Comprobante {$asiento->numero} anulado. Se generó el contra-asiento de reversión {$reverso->numero}.");
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'No se pudo anular el comprobante: ' . $e->getMessage()]);
        }
    }

    /**
     * 4. Libro Mayor con cálculo progresivo de saldos (Deudora vs Acreedora).
     */
    public function libroMayor(Request $request)
    {
        $cuentas = CuentaContable::where('permite_movimiento', true)
            ->where('activo', true)
            ->orderBy('codigo')
            ->get();

        $cuentaId = $request->input('cuenta_id');
        $cuentaSeleccionada = $cuentaId ? CuentaContable::find($cuentaId) : $cuentas->first();

        $movimientos = collect();
        $totalDebe = 0.0;
        $totalHaber = 0.0;
        $saldoFinal = 0.0;

        if ($cuentaSeleccionada) {
            $query = DetalleAsiento::with(['asiento'])
                ->where('cuenta_contable_id', $cuentaSeleccionada->id)
                ->whereHas('asiento', function ($q) use ($request) {
                    $q->where('estado', 'APROBADO');

                    if ($request->filled('fecha_desde')) {
                        $q->whereDate('fecha', '>=', $request->input('fecha_desde'));
                    }
                    if ($request->filled('fecha_hasta')) {
                        $q->whereDate('fecha', '<=', $request->input('fecha_hasta'));
                    }
                })
                ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
                ->orderBy('asientos.fecha', 'asc')
                ->orderBy('asientos.id', 'asc')
                ->select('detalles_asiento.*');

            $movimientos = $query->get();

            // Calcular saldo progresivo respetando naturaleza deudora o acreedora
            $saldoAcumulado = 0.0;
            $esDeudora = ($cuentaSeleccionada->naturaleza === 'DEUDORA');

            foreach ($movimientos as $mov) {
                $totalDebe += (float) $mov->debe;
                $totalHaber += (float) $mov->haber;

                if ($esDeudora) {
                    $saldoAcumulado += ((float) $mov->debe - (float) $mov->haber);
                } else {
                    $saldoAcumulado += ((float) $mov->haber - (float) $mov->debe);
                }

                $mov->saldo_progresivo = $saldoAcumulado;
            }

            $saldoFinal = $saldoAcumulado;
        }

        return view('panel.contabilidad.libro-mayor', compact(
            'cuentas',
            'cuentaSeleccionada',
            'movimientos',
            'totalDebe',
            'totalHaber',
            'saldoFinal'
        ));
    }

    /**
     * 5. Balance de Comprobación de Sumas y Saldos (6 columnas).
     */
    public function sumasSaldos(Request $request)
    {
        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');

        $cuentasImputables = CuentaContable::where('permite_movimiento', true)
            ->where('activo', true)
            ->orderBy('codigo')
            ->get();

        $filas = [];
        $totalSumasDebe = 0.0;
        $totalSumasHaber = 0.0;
        $totalSaldosDeudor = 0.0;
        $totalSaldosAcreedor = 0.0;

        foreach ($cuentasImputables as $cta) {
            $query = DetalleAsiento::where('cuenta_contable_id', $cta->id)
                ->whereHas('asiento', function ($q) use ($fechaDesde, $fechaHasta) {
                    $q->where('estado', 'APROBADO');
                    if ($fechaDesde) {
                        $q->whereDate('fecha', '>=', $fechaDesde);
                    }
                    if ($fechaHasta) {
                        $q->whereDate('fecha', '<=', $fechaHasta);
                    }
                });

            $sumaDebe = (float) $query->sum('debe');
            $sumaHaber = (float) $query->sum('haber');

            // Solo mostrar cuentas que tengan movimientos o saldos
            if ($sumaDebe == 0 && $sumaHaber == 0) {
                continue;
            }

            $saldoDeudor = 0.0;
            $saldoAcreedor = 0.0;

            if ($sumaDebe >= $sumaHaber) {
                $saldoDeudor = round($sumaDebe - $sumaHaber, 2);
            } else {
                $saldoAcreedor = round($sumaHaber - $sumaDebe, 2);
            }

            $totalSumasDebe += $sumaDebe;
            $totalSumasHaber += $sumaHaber;
            $totalSaldosDeudor += $saldoDeudor;
            $totalSaldosAcreedor += $saldoAcreedor;

            $filas[] = [
                'cuenta' => $cta,
                'debe' => $sumaDebe,
                'haber' => $sumaHaber,
                'saldo_deudor' => $saldoDeudor,
                'saldo_acreedor' => $saldoAcreedor,
            ];
        }

        $cuadranSumas = abs($totalSumasDebe - $totalSumasHaber) < 0.02;
        $cuadranSaldos = abs($totalSaldosDeudor - $totalSaldosAcreedor) < 0.02;

        return view('panel.contabilidad.sumas-saldos', compact(
            'filas',
            'totalSumasDebe',
            'totalSumasHaber',
            'totalSaldosDeudor',
            'totalSaldosAcreedor',
            'cuadranSumas',
            'cuadranSaldos'
        ));
    }

    /**
     * 6. Estados Financieros (Estado de Resultados y Balance General).
     */
    public function estadosFinancieros(Request $request)
    {
        $fechaDesde = $request->input('fecha_desde', now()->startOfYear()->toDateString());
        $fechaHasta = $request->input('fecha_hasta', now()->toDateString());

        // Helper para consultar saldos por prefijo de código
        $obtenerSaldo = function (string $prefijoCodigo, string $naturaleza = 'DEUDORA') use ($fechaDesde, $fechaHasta) {
            $query = DetalleAsiento::join('cuentas_contables', 'detalles_asiento.cuenta_contable_id', '=', 'cuentas_contables.id')
                ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
                ->where('asientos.estado', 'APROBADO')
                ->where('cuentas_contables.codigo', 'like', "{$prefijoCodigo}%")
                ->whereBetween('asientos.fecha', [$fechaDesde, $fechaHasta]);

            $debe = (float) $query->sum('detalles_asiento.debe');
            $haber = (float) $query->sum('detalles_asiento.haber');

            return $naturaleza === 'DEUDORA' ? ($debe - $haber) : ($haber - $debe);
        };

        // --- ESTADO DE RESULTADOS ---
        $ventasNetas = max(0, $obtenerSaldo('4.1.1', 'ACREEDORA'));
        $otrosIngresos = max(0, $obtenerSaldo('4.2', 'ACREEDORA'));
        $totalIngresosOperativos = $ventasNetas + $otrosIngresos;

        $costoVentas = max(0, $obtenerSaldo('5.1.1', 'DEUDORA'));
        $utilidadBruta = $totalIngresosOperativos - $costoVentas;

        $itGasto = max(0, $obtenerSaldo('6.1.1.01.01', 'DEUDORA'));
        $sueldosGasto = max(0, $obtenerSaldo('6.1.1.02.01', 'DEUDORA'));
        $serviciosGasto = max(0, $obtenerSaldo('6.1.1.03.01', 'DEUDORA'));
        $alquileresGasto = max(0, $obtenerSaldo('6.1.1.04.01', 'DEUDORA'));
        $mermasGasto = max(0, $obtenerSaldo('6.3.1.01.01', 'DEUDORA'));
        $otrosGastos = max(0, $obtenerSaldo('6', 'DEUDORA') - ($itGasto + $sueldosGasto + $serviciosGasto + $alquileresGasto + $mermasGasto));

        $totalGastosOperativos = $itGasto + $sueldosGasto + $serviciosGasto + $alquileresGasto + $mermasGasto + $otrosGastos;

        $utilidadNetaAntesImpuestos = $utilidadBruta - $totalGastosOperativos;

        // IUE (25%) según Ley 843 si hay utilidad neta positiva
        $iueCalculado = $utilidadNetaAntesImpuestos > 0 ? round($utilidadNetaAntesImpuestos * 0.25, 2) : 0;
        $utilidadLiquidaGestion = $utilidadNetaAntesImpuestos - $iueCalculado;

        // --- BALANCE GENERAL ---
        // Activo Corriente
        $disponible = $obtenerSaldo('1.1.1', 'DEUDORA');
        $exigible = $obtenerSaldo('1.1.2', 'DEUDORA');
        $realizable = $obtenerSaldo('1.1.3', 'DEUDORA');
        $anticipados = $obtenerSaldo('1.1.4', 'DEUDORA');
        $totalActivoCorriente = $disponible + $exigible + $realizable + $anticipados;

        // Activo No Corriente
        $bienesUso = $obtenerSaldo('1.2.1', 'DEUDORA');
        $deprecAcum = $obtenerSaldo('1.2.2', 'ACREEDORA');
        $totalActivoNoCorriente = $bienesUso - $deprecAcum;
        $totalActivos = $totalActivoCorriente + $totalActivoNoCorriente;

        // Pasivo Corriente
        $cxpProveedores = $obtenerSaldo('2.1.1', 'ACREEDORA');
        $fiscales = $obtenerSaldo('2.1.2', 'ACREEDORA');
        $laborales = $obtenerSaldo('2.1.3', 'ACREEDORA');
        $totalPasivoCorriente = $cxpProveedores + $fiscales + $laborales;

        // Pasivo No Corriente
        $prestamosLp = $obtenerSaldo('2.2.1', 'ACREEDORA');
        $totalPasivoNoCorriente = $prestamosLp;
        $totalPasivos = $totalPasivoCorriente + $totalPasivoNoCorriente;

        // Patrimonio
        $capitalSocial = $obtenerSaldo('3.1.1.01.01', 'ACREEDORA');
        $reservas = $obtenerSaldo('3.1.1.03.01', 'ACREEDORA');
        $resultadosAcum = $obtenerSaldo('3.2.1.01.01', 'ACREEDORA');
        $resultadoDelEjercicio = $utilidadNetaAntesImpuestos; // Se integra dinámicamente

        $totalPatrimonio = $capitalSocial + $reservas + $resultadosAcum + $resultadoDelEjercicio;

        // Verificación de ecuación patrimonial
        $totalPasivoYPatrimonio = $totalPasivos + $totalPatrimonio;
        $ecuacionCuadrada = abs($totalActivos - $totalPasivoYPatrimonio) < 0.05;

        $empresaConfig = ConfiguracionEmpresa::obtenerActiva();

        return view('panel.contabilidad.estados-financieros', compact(
            'fechaDesde',
            'fechaHasta',
            'empresaConfig',
            'ventasNetas',
            'otrosIngresos',
            'totalIngresosOperativos',
            'costoVentas',
            'utilidadBruta',
            'itGasto',
            'sueldosGasto',
            'serviciosGasto',
            'alquileresGasto',
            'mermasGasto',
            'otrosGastos',
            'totalGastosOperativos',
            'utilidadNetaAntesImpuestos',
            'iueCalculado',
            'utilidadLiquidaGestion',
            'disponible',
            'exigible',
            'realizable',
            'anticipados',
            'totalActivoCorriente',
            'bienesUso',
            'deprecAcum',
            'totalActivoNoCorriente',
            'totalActivos',
            'cxpProveedores',
            'fiscales',
            'laborales',
            'totalPasivoCorriente',
            'prestamosLp',
            'totalPasivoNoCorriente',
            'totalPasivos',
            'capitalSocial',
            'reservas',
            'resultadosAcum',
            'resultadoDelEjercicio',
            'totalPatrimonio',
            'totalPasivoYPatrimonio',
            'ecuacionCuadrada'
        ));
    }

    /**
     * 7. Kardex Físico-Valorado por Costo Promedio Ponderado (CPP).
     */
    public function kardexValorado(Request $request)
    {
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();
        $productoId = $request->input('producto_id');
        $productoSeleccionado = $productoId ? Producto::find($productoId) : $productos->first();

        $movimientosKardex = collect();
        $saldoFisicoActual = 0;
        $saldoValoradoActual = 0.0;

        if ($productoSeleccionado) {
            $rawMovimientos = MovimientoInventario::with(['detalleCompra.compra', 'detalleVenta.venta'])
                ->where('producto_id', $productoSeleccionado->id)
                ->orderBy('fecha', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $saldoFisico = 0;
            $saldoValorado = 0.0;
            $cppActual = (float) $productoSeleccionado->costo_promedio;

            foreach ($rawMovimientos as $mov) {
                $cantidad = (int) $mov->cantidad;
                $esEntrada = ($cantidad > 0);
                $cantAbs = abs($cantidad);

                $costoUnitario = (float) $mov->costo_unitario;
                if ($costoUnitario <= 0) {
                    $costoUnitario = $cppActual;
                }

                $costoTotal = (float) $mov->costo_total;
                if ($costoTotal <= 0) {
                    $costoTotal = round($cantAbs * $costoUnitario, 2);
                }

                if ($esEntrada) {
                    $saldoFisico += $cantAbs;
                    $saldoValorado += $costoTotal;
                } else {
                    $saldoFisico -= $cantAbs;
                    $saldoValorado = max(0, $saldoValorado - $costoTotal);
                }

                $cppFila = $saldoFisico > 0 ? round($saldoValorado / $saldoFisico, 2) : $costoUnitario;

                $movimientosKardex->push((object) [
                    'id' => $mov->id,
                    'fecha' => $mov->fecha,
                    'tipo' => $mov->tipo,
                    'observacion' => $mov->observacion,
                    'es_entrada' => $esEntrada,
                    'cantidad_entrada' => $esEntrada ? $cantAbs : 0,
                    'cantidad_salida' => ! $esEntrada ? $cantAbs : 0,
                    'costo_unitario' => $costoUnitario,
                    'costo_total_entrada' => $esEntrada ? $costoTotal : 0,
                    'costo_total_salida' => ! $esEntrada ? $costoTotal : 0,
                    'saldo_fisico' => $saldoFisico,
                    'saldo_valorado' => $saldoValorado,
                    'cpp' => $cppFila,
                ]);
            }

            $saldoFisicoActual = $saldoFisico;
            $saldoValoradoActual = $saldoValorado;
        }

        return view('panel.contabilidad.kardex-valorado', compact(
            'productos',
            'productoSeleccionado',
            'movimientosKardex',
            'saldoFisicoActual',
            'saldoValoradoActual'
        ));
    }

    /**
     * 8. Catálogo del Plan de Cuentas y Plantillas de Contabilización.
     */
    public function planCuentas()
    {
        $cuentasRaiz = CuentaContable::with(['hijos.hijos.hijos.hijos'])
            ->whereNull('padre_id')
            ->orderBy('codigo')
            ->get();

        $todasCuentas = CuentaContable::withCount(['detallesAsiento', 'hijos'])
            ->orderBy('codigo')
            ->get();

        $cuentasPadre = $todasCuentas->filter(fn ($c) => $c->nivel < 5 && $c->activo)->values();
        $cuentasImputables = $todasCuentas->filter(fn ($c) => $c->permite_movimiento && $c->activo)->values();
        $rolesContables = $this->contabilidad->asegurarConfiguracionContable();
        $modelosContables = $this->contabilidad->obtenerModelosContables();

        return view('panel.contabilidad.plan-cuentas', compact(
            'cuentasRaiz',
            'todasCuentas',
            'cuentasPadre',
            'cuentasImputables',
            'rolesContables',
            'modelosContables'
        ));
    }

    /**
     * Formulario dedicado para crear una o varias cuentas contables.
     */
    public function createCuenta(Request $request)
    {
        $cuentasPadre = CuentaContable::where('nivel', '<', 5)
            ->where('activo', true)
            ->orderBy('codigo')
            ->get();

        $padreSeleccionado = $request->integer('padre_id') ?: null;

        return view('panel.contabilidad.plan-cuentas-crear', compact('cuentasPadre', 'padreSeleccionado'));
    }

    /**
     * Formulario dedicado para editar una cuenta contable.
     */
    public function editCuenta(CuentaContable $cuenta)
    {
        $cuenta->loadCount(['hijos', 'detallesAsiento']);

        return view('panel.contabilidad.plan-cuentas-editar', compact('cuenta'));
    }

    /**
     * Sugiere el siguiente código correlativo para una cuenta padre.
     */
    public function sugerirCodigoCuenta(CuentaContable $padre)
    {
        return response()->json([
            'codigo' => $this->contabilidad->sugerirSiguienteCodigo($padre),
            'nivel' => min(5, $padre->nivel + 1),
            'tipo' => $padre->tipo,
            'naturaleza' => $padre->naturaleza,
        ]);
    }

    /**
     * Crea una nueva cuenta contable personalizada dentro del plan de 5 niveles.
     */
    public function storeCuenta(Request $request)
    {
        $validated = $request->validate([
            'padre_id' => ['required', 'exists:cuentas_contables,id'],
            'codigo' => ['nullable', 'string', 'max:50', 'unique:cuentas_contables,codigo'],
            'nombre' => ['required', 'string', 'max:150'],
            'nombres_extra' => ['nullable', 'array'],
            'nombres_extra.*' => ['nullable', 'string', 'max:150'],
            'permite_movimiento' => ['nullable', 'boolean'],
        ]);

        $padre = CuentaContable::findOrFail($validated['padre_id']);

        if ($padre->nivel >= 5) {
            return back()->withErrors(['error' => 'El plan de cuentas admite un máximo de 5 niveles jerárquicos.']);
        }

        if ($padre->detallesAsiento()->exists()) {
            return back()->withErrors(['error' => "No se pueden agregar subcuentas bajo {$padre->codigo} porque ya posee asientos contables registrados."]);
        }

        $nivel = $padre->nivel + 1;
        $permiteMovimiento = $nivel === 5 ? true : (bool) ($validated['permite_movimiento'] ?? false);

        $nombres = collect([$validated['nombre']])
            ->merge($validated['nombres_extra'] ?? [])
            ->map(fn ($n) => trim((string) $n))
            ->filter(fn ($n) => $n !== '')
            ->values();

        $creadas = [];

        DB::transaction(function () use ($padre, $validated, $nivel, $permiteMovimiento, $nombres, &$creadas) {
            if ($padre->permite_movimiento) {
                $padre->update(['permite_movimiento' => false]);
            }

            foreach ($nombres as $idx => $nombreCuenta) {
                $codigo = $idx === 0 ? trim((string) ($validated['codigo'] ?? '')) : '';
                if ($codigo === '') {
                    $codigo = $this->contabilidad->sugerirSiguienteCodigo($padre);
                }

                $cuenta = CuentaContable::create([
                    'codigo' => $codigo,
                    'nombre' => $nombreCuenta,
                    'nivel' => $nivel,
                    'tipo' => $padre->tipo,
                    'naturaleza' => $padre->naturaleza,
                    'padre_id' => $padre->id,
                    'permite_movimiento' => $permiteMovimiento,
                    'activo' => true,
                ]);
                $creadas[] = "{$cuenta->codigo} - {$cuenta->nombre}";
            }
        });

        $mensaje = count($creadas) === 1
            ? "Cuenta {$creadas[0]} agregada correctamente al plan de cuentas."
            : count($creadas) . ' cuentas agregadas correctamente al plan de cuentas.';

        return redirect()->route('contabilidad.plan-cuentas')
            ->with('exito', $mensaje);
    }

    /**
     * Aplica un paquete predefinido de cuentas contables según rubro.
     */
    public function aplicarPaqueteCuentas(Request $request)
    {
        $validated = $request->validate([
            'paquete' => ['required', 'string', 'in:comercio,bancos,servicios,nomina'],
        ]);

        $paquetes = [
            'comercio' => [
                'titulo' => 'Comercio y Retail',
                'cuentas' => [
                    ['padre_codigo' => '1.1.1', 'nombre' => 'Caja Chica Sucursal'],
                    ['padre_codigo' => '1.1.3', 'nombre' => 'Mercadería en Tránsito'],
                    ['padre_codigo' => '6.2.1', 'nombre' => 'Material de Empaque y Bolsas'],
                    ['padre_codigo' => '6.2.1', 'nombre' => 'Publicidad y Redes Sociales'],
                ],
            ],
            'bancos' => [
                'titulo' => 'Bancos y Pagos QR (Bolivia)',
                'cuentas' => [
                    ['padre_codigo' => '1.1.1', 'nombre' => 'Banco Unión M/N'],
                    ['padre_codigo' => '1.1.1', 'nombre' => 'Banco Ganadero M/N'],
                    ['padre_codigo' => '1.1.1', 'nombre' => 'Banco Mercantil Santa Cruz M/N'],
                    ['padre_codigo' => '1.1.1', 'nombre' => 'Billetera Móvil / QR por Cobrar'],
                ],
            ],
            'servicios' => [
                'titulo' => 'Servicios y Consultoría',
                'cuentas' => [
                    ['padre_codigo' => '4.1.1', 'nombre' => 'Ingresos por Servicios y Asesorías'],
                    ['padre_codigo' => '6.1.1', 'nombre' => 'Honorarios Profesionales'],
                    ['padre_codigo' => '6.1.1', 'nombre' => 'Suscripciones y Software'],
                    ['padre_codigo' => '6.1.1', 'nombre' => 'Viáticos y Movilidad'],
                ],
            ],
            'nomina' => [
                'titulo' => 'Nómina y Cargas Sociales',
                'cuentas' => [
                    ['padre_codigo' => '2.1.3', 'nombre' => 'Aportes CNS por Pagar (10%)'],
                    ['padre_codigo' => '2.1.3', 'nombre' => 'Gestora Pública / AFP por Pagar'],
                    ['padre_codigo' => '2.1.3', 'nombre' => 'Provisión Aguinaldos'],
                    ['padre_codigo' => '6.1.1', 'nombre' => 'Cargas Sociales Patronales'],
                ],
            ],
        ];

        $config = $paquetes[$validated['paquete']];
        $agregadas = 0;

        DB::transaction(function () use ($config, &$agregadas) {
            foreach ($config['cuentas'] as $item) {
                $padre = CuentaContable::where('codigo', $item['padre_codigo'])->first();
                if (! $padre || $padre->nivel >= 5 || $padre->detallesAsiento()->exists()) {
                    continue;
                }

                $existe = CuentaContable::whereRaw('LOWER(nombre) = ?', [mb_strtolower($item['nombre'])])->exists();
                if ($existe) {
                    continue;
                }

                if ($padre->permite_movimiento) {
                    $padre->update(['permite_movimiento' => false]);
                }

                CuentaContable::create([
                    'codigo' => $this->contabilidad->sugerirSiguienteCodigo($padre),
                    'nombre' => $item['nombre'],
                    'nivel' => $padre->nivel + 1,
                    'tipo' => $padre->tipo,
                    'naturaleza' => $padre->naturaleza,
                    'padre_id' => $padre->id,
                    'permite_movimiento' => true,
                    'activo' => true,
                ]);
                $agregadas++;
            }
        });

        $msg = $agregadas > 0
            ? "Paquete «{$config['titulo']}» aplicado: {$agregadas} cuentas agregadas."
            : "El paquete «{$config['titulo']}» ya estaba aplicado en tu plan de cuentas.";

        return redirect()->route('contabilidad.plan-cuentas')->with('exito', $msg);
    }

    /**
     * Edita el nombre o imputabilidad de una cuenta existente.
     */
    public function updateCuenta(Request $request, CuentaContable $cuenta)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'permite_movimiento' => ['nullable', 'boolean'],
        ]);

        $permite = (bool) ($validated['permite_movimiento'] ?? $cuenta->permite_movimiento);
        if ($permite && $cuenta->hijos()->exists()) {
            return back()->withErrors(['error' => 'Una cuenta que tiene subcuentas no puede marcarse como imputable.']);
        }
        if (! $permite && $cuenta->detallesAsiento()->exists()) {
            return back()->withErrors(['error' => 'No puedes quitar la imputabilidad a una cuenta que ya tiene movimientos contables.']);
        }

        $cuenta->update([
            'nombre' => trim($validated['nombre']),
            'permite_movimiento' => $permite,
        ]);

        return redirect()->route('contabilidad.plan-cuentas')
            ->with('exito', "Cuenta {$cuenta->codigo} actualizada.");
    }

    /**
     * Activa o desactiva una cuenta contable validando que no tenga hijos activos ni saldo pendiente.
     */
    public function toggleCuenta(CuentaContable $cuenta)
    {
        if ($cuenta->activo) {
            if ($cuenta->hijos()->where('activo', true)->exists()) {
                return back()->withErrors(['error' => 'Desactiva primero las subcuentas activas antes de desactivar esta cuenta grupo.']);
            }
            $saldo = DetalleAsiento::where('cuenta_contable_id', $cuenta->id)
                ->whereHas('asiento', fn ($q) => $q->where('estado', 'APROBADO'))
                ->selectRaw('COALESCE(SUM(debe) - SUM(haber), 0) as neto')
                ->value('neto');

            if (abs((float) $saldo) >= 0.01) {
                return back()->withErrors(['error' => "La cuenta {$cuenta->codigo} tiene saldo vigente (Bs " . number_format(abs((float) $saldo), 2) . ') y no puede desactivarse.']);
            }
        }

        $cuenta->update(['activo' => ! $cuenta->activo]);

        return redirect()->route('contabilidad.plan-cuentas')
            ->with('exito', "Cuenta {$cuenta->codigo} " . ($cuenta->activo ? 'activada' : 'desactivada') . '.');
    }

    /**
     * Actualiza la asignación de cuentas para las plantillas automáticas del sistema.
     */
    public function updateMapeoCuentas(Request $request)
    {
        $validated = $request->validate([
            'mapeos' => ['required', 'array'],
            'mapeos.*' => ['required', 'exists:cuentas_contables,id'],
        ]);

        foreach ($validated['mapeos'] as $clave => $cuentaId) {
            $cuenta = CuentaContable::find($cuentaId);
            if (! $cuenta || ! $cuenta->permite_movimiento || ! $cuenta->activo) {
                return back()->withErrors(['error' => "La cuenta seleccionada para {$clave} debe estar activa y ser imputable."]);
            }

            ConfiguracionContable::where('clave', $clave)->update(['cuenta_contable_id' => $cuenta->id]);
        }

        return redirect()->route('contabilidad.plan-cuentas')
            ->with('exito', 'Plantillas de automatización actualizadas con las cuentas seleccionadas.');
    }

    /**
     * Vista de Configuración de Empresa y Firmas Oficiales.
     */
    public function configuracionEmpresa()
    {
        $empresaConfig = ConfiguracionEmpresa::obtenerActiva();

        return view('panel.contabilidad.configuracion-empresa', compact('empresaConfig'));
    }

    /**
     * Guarda datos de la empresa y las imágenes de firmas procesadas (PNG transparente).
     */
    public function updateConfiguracionEmpresa(Request $request)
    {
        $validated = $request->validate([
            'tipo_empresa' => ['required', Rule::in(['UNIPERSONAL', 'SRL', 'SA'])],
            'razon_social' => ['required', 'string', 'max:150'],
            'nit' => ['required', 'string', 'max:30'],
            'ciudad' => ['required', 'string', 'max:100'],
            'propietario_nombre' => ['required', 'string', 'max:150'],
            'propietario_cargo' => ['required', 'string', 'max:150'],
            'contador_nombre' => ['required', 'string', 'max:150'],
            'contador_cargo' => ['required', 'string', 'max:150'],
            'propietario_firma' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'contador_firma' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'eliminar_firma_propietario' => ['nullable', 'boolean'],
            'eliminar_firma_contador' => ['nullable', 'boolean'],
        ]);

        $registro = ConfiguracionEmpresa::first();
        if (! $registro) {
            $activa = ConfiguracionEmpresa::obtenerActiva();
            $registro = new ConfiguracionEmpresa([
                'tipo_empresa' => $activa['tipo'],
                'razon_social' => $activa['razon_social'],
                'nit' => $activa['nit'],
                'ciudad' => $activa['ciudad'],
                'propietario_nombre' => $activa['propietario_nombre'],
                'propietario_cargo' => $activa['propietario_cargo'],
                'contador_nombre' => $activa['contador_nombre'],
                'contador_cargo' => $activa['contador_cargo'],
            ]);
        }
        $registro->fill([
            'tipo_empresa' => $validated['tipo_empresa'],
            'razon_social' => trim($validated['razon_social']),
            'nit' => trim($validated['nit']),
            'ciudad' => trim($validated['ciudad']),
            'propietario_nombre' => trim($validated['propietario_nombre']),
            'propietario_cargo' => trim($validated['propietario_cargo']),
            'contador_nombre' => trim($validated['contador_nombre']),
            'contador_cargo' => trim($validated['contador_cargo']),
        ]);

        if ($request->boolean('eliminar_firma_propietario') && $registro->propietario_firma_path) {
            Storage::disk('public')->delete($registro->propietario_firma_path);
            $registro->propietario_firma_path = null;
        }
        if ($request->boolean('eliminar_firma_contador') && $registro->contador_firma_path) {
            Storage::disk('public')->delete($registro->contador_firma_path);
            $registro->contador_firma_path = null;
        }

        if ($request->hasFile('propietario_firma')) {
            if ($registro->propietario_firma_path) {
                Storage::disk('public')->delete($registro->propietario_firma_path);
            }
            $registro->propietario_firma_path = $request->file('propietario_firma')->store('firmas', 'public');
        }

        if ($request->hasFile('contador_firma')) {
            if ($registro->contador_firma_path) {
                Storage::disk('public')->delete($registro->contador_firma_path);
            }
            $registro->contador_firma_path = $request->file('contador_firma')->store('firmas', 'public');
        }

        $registro->save();

        return redirect()->route('contabilidad.configuracion-empresa')
            ->with('exito', 'Configuración de empresa y firmas oficiales guardada correctamente.');
    }

    /**
     * Actualiza una sola firma oficial desde un reporte contable.
     */
    public function updateFirma(Request $request)
    {
        $validated = $request->validate([
            'tipo_firma' => ['required', Rule::in(['propietario', 'contador'])],
            'firma' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $registro = ConfiguracionEmpresa::first();
        if (! $registro) {
            $activa = ConfiguracionEmpresa::obtenerActiva();
            $registro = new ConfiguracionEmpresa([
                'tipo_empresa' => $activa['tipo'],
                'razon_social' => $activa['razon_social'],
                'nit' => $activa['nit'],
                'ciudad' => $activa['ciudad'],
                'propietario_nombre' => $activa['propietario_nombre'],
                'propietario_cargo' => $activa['propietario_cargo'],
                'contador_nombre' => $activa['contador_nombre'],
                'contador_cargo' => $activa['contador_cargo'],
            ]);
        }
        $columna = $validated['tipo_firma'] . '_firma_path';

        if ($registro->{$columna}) {
            Storage::disk('public')->delete($registro->{$columna});
        }

        $registro->{$columna} = $request->file('firma')->store('firmas', 'public');
        $registro->save();

        $config = ConfiguracionEmpresa::obtenerActiva();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'url' => $validated['tipo_firma'] === 'contador'
                    ? $config['contador_firma_url']
                    : $config['propietario_firma_url'],
                'mensaje' => 'Firma actualizada correctamente.',
            ]);
        }

        return back()->with('exito', 'Firma actualizada correctamente.');
    }

    /**
     * Gestión de los 12 Períodos Contables de la gestión (Abierto / Cerrado).
     */
    public function periodos(Request $request)
    {
        $anio = (int) $request->input('anio', now()->year);
        $anio = max(2020, min(2100, $anio));

        for ($mes = 1; $mes <= 12; $mes++) {
            PeriodoContable::firstOrCreate(
                ['anio' => $anio, 'mes' => $mes],
                ['estado' => 'ABIERTO']
            );
        }

        $periodos = PeriodoContable::with('cerradoPor')
            ->where('anio', $anio)
            ->orderBy('mes')
            ->get();

        return view('panel.contabilidad.periodos', compact('anio', 'periodos'));
    }

    /**
     * Abre o cierra un período mensual.
     */
    public function togglePeriodo(Request $request, PeriodoContable $periodo)
    {
        if ($periodo->estado === 'ABIERTO') {
            $periodo->update([
                'estado' => 'CERRADO',
                'cerrado_por_usuario_id' => $request->user()->id,
                'fecha_cierre' => now(),
            ]);
            $msg = sprintf('Período %02d/%d CERRADO. No se permitirán registros ni anulaciones en ese mes.', $periodo->mes, $periodo->anio);
        } else {
            $periodo->update([
                'estado' => 'ABIERTO',
                'cerrado_por_usuario_id' => null,
                'fecha_cierre' => null,
            ]);
            $msg = sprintf('Período %02d/%d REABIERTO.', $periodo->mes, $periodo->anio);
        }

        return redirect()->route('contabilidad.periodos', ['anio' => $periodo->anio])
            ->with('exito', $msg);
    }
}
