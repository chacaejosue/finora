<?php

namespace App\Http\Controllers;

use App\Models\CuentaContable;
use App\Models\DetalleVenta;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        [$desde, $hasta] = $this->periodo($request);
        $ventas = $this->ventas($desde, $hasta);
        $productosMasVendidos = $this->productosMasVendidos($desde, $hasta);
        $stockBajo = Producto::with('categoria')
            ->withSum('movimientosInventario', 'cantidad')
            ->get()
            ->filter(fn (Producto $producto): bool => (int) ($producto->movimientos_inventario_sum_cantidad ?? 0) <= 3)
            ->sortBy('movimientos_inventario_sum_cantidad')
            ->take(10);

        $totalVentas = (float) $ventas->sum(fn (Venta $venta): float => $venta->total);
        $costoVentas = (float) $ventas->sum(function (Venta $venta): float {
            return (float) $venta->detalles->sum(function ($d): float {
                return (float) $d->cantidad * (float) ($d->producto?->costo_promedio ?? 0);
            });
        });
        $gananciaReal = max(0, $totalVentas - $costoVentas);
        $margenRentabilidad = $totalVentas > 0 ? round(($gananciaReal / $totalVentas) * 100, 1) : 0;
        $totalCobrado = (float) $ventas->sum(fn (Venta $venta): float => (float) $venta->pagos->where('estado', 'REGISTRADO')->sum('monto'));
        $saldoPendientePeriodo = (float) $ventas->sum(fn (Venta $venta): float => (float) $venta->saldo_pendiente);
        $ticketPromedio = $ventas->count() > 0 ? round($totalVentas / $ventas->count(), 2) : 0;

        $ventasPorDia = $ventas
            ->groupBy(fn (Venta $v): string => $v->fecha?->toDateString() ?? $desde)
            ->sortKeys()
            ->map(function ($grupo, string $fecha): array {
                $total = (float) $grupo->sum(fn (Venta $v): float => $v->total);
                $costo = (float) $grupo->sum(fn (Venta $v): float => (float) $v->detalles->sum(
                    fn ($d): float => (float) $d->cantidad * (float) ($d->producto?->costo_promedio ?? 0)
                ));
                return [
                    'fecha' => $fecha,
                    'label' => Carbon::parse($fecha)->format('d/m'),
                    'ventas' => round($total, 2),
                    'ganancia' => round(max(0, $total - $costo), 2),
                    'cantidad' => $grupo->count(),
                ];
            })
            ->values();

        $ventasPorCategoria = DetalleVenta::query()
            ->select(
                DB::raw("COALESCE(categorias.nombre, 'Sin categoría') as nombre"),
                DB::raw('SUM(detalle_ventas.cantidad) as unidades'),
                DB::raw('SUM(detalle_ventas.cantidad * detalle_ventas.precio_unitario) as importe')
            )
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('productos', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->leftJoin('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->where('ventas.estado', 'CONFIRMADA')
            ->whereBetween('ventas.fecha', ["{$desde} 00:00:00", "{$hasta} 23:59:59"])
            ->groupBy('categorias.id', 'categorias.nombre')
            ->orderByDesc('importe')
            ->limit(6)
            ->get();

        $topClientes = $ventas
            ->groupBy('cliente_id')
            ->map(function ($grupo): array {
                $cliente = $grupo->first()->cliente;
                $nombre = trim(($cliente?->persona?->nombre ?? $cliente?->nombre ?? '') . ' ' . ($cliente?->persona?->apellido ?? $cliente?->apellido ?? ''));
                return [
                    'nombre' => $nombre !== '' ? $nombre : 'Consumidor Final',
                    'compras' => $grupo->count(),
                    'total' => round((float) $grupo->sum(fn (Venta $v): float => $v->total), 2),
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values();

        $saldosContables = DB::table('detalles_asiento')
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

        $totalActivoContable = max(0, (float) ($saldosContables->get('ACTIVO')?->total_debe ?? 0) - (float) ($saldosContables->get('ACTIVO')?->total_haber ?? 0));
        $totalPasivoContable = max(0, (float) ($saldosContables->get('PASIVO')?->total_haber ?? 0) - (float) ($saldosContables->get('PASIVO')?->total_debe ?? 0));
        $patrimonioBaseContable = (float) ($saldosContables->get('PATRIMONIO')?->total_haber ?? 0) - (float) ($saldosContables->get('PATRIMONIO')?->total_debe ?? 0);
        $ingresosContables = max(0, (float) ($saldosContables->get('INGRESO')?->total_haber ?? 0) - (float) ($saldosContables->get('INGRESO')?->total_debe ?? 0));
        $costosContables = max(0, (float) ($saldosContables->get('COSTO')?->total_debe ?? 0) - (float) ($saldosContables->get('COSTO')?->total_haber ?? 0));
        $gastosContables = max(0, (float) ($saldosContables->get('GASTO')?->total_debe ?? 0) - (float) ($saldosContables->get('GASTO')?->total_haber ?? 0));
        $resultadoContable = $ingresosContables - ($costosContables + $gastosContables);
        $patrimonioNetoContable = $patrimonioBaseContable + $resultadoContable;

        $saldoIvaCredito = (float) DB::table('detalles_asiento')
            ->join('cuentas_contables', 'detalles_asiento.cuenta_contable_id', '=', 'cuentas_contables.id')
            ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
            ->where('asientos.estado', 'APROBADO')
            ->where('cuentas_contables.codigo', 'like', '1.1.2.03%')
            ->selectRaw('COALESCE(SUM(debe) - SUM(haber), 0) as saldo')
            ->value('saldo');

        $saldoIvaDebito = (float) DB::table('detalles_asiento')
            ->join('cuentas_contables', 'detalles_asiento.cuenta_contable_id', '=', 'cuentas_contables.id')
            ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
            ->where('asientos.estado', 'APROBADO')
            ->where('cuentas_contables.codigo', 'like', '2.1.2.01%')
            ->whereBetween('asientos.fecha', [$desde, $hasta])
            ->selectRaw('COALESCE(SUM(haber) - SUM(debe), 0) as saldo')
            ->value('saldo');

        $saldoItPeriodo = (float) DB::table('detalles_asiento')
            ->join('cuentas_contables', 'detalles_asiento.cuenta_contable_id', '=', 'cuentas_contables.id')
            ->join('asientos', 'detalles_asiento.asiento_id', '=', 'asientos.id')
            ->where('asientos.estado', 'APROBADO')
            ->where('cuentas_contables.codigo', 'like', '2.1.2.02%')
            ->whereBetween('asientos.fecha', [$desde, $hasta])
            ->selectRaw('COALESCE(SUM(haber) - SUM(debe), 0) as saldo')
            ->value('saldo');

        return view('panel.reportes.index', [
            'desde' => $desde,
            'hasta' => $hasta,
            'ventas' => $ventas,
            'totalVentas' => $totalVentas,
            'costoVentas' => $costoVentas,
            'gananciaReal' => $gananciaReal,
            'margenRentabilidad' => $margenRentabilidad,
            'totalCobrado' => $totalCobrado,
            'saldoPendientePeriodo' => $saldoPendientePeriodo,
            'ticketPromedio' => $ticketPromedio,
            'ventasPorDia' => $ventasPorDia,
            'ventasPorCategoria' => $ventasPorCategoria,
            'topClientes' => $topClientes,
            'totalActivoContable' => $totalActivoContable,
            'totalPasivoContable' => $totalPasivoContable,
            'patrimonioNetoContable' => $patrimonioNetoContable,
            'resultadoContable' => $resultadoContable,
            'saldoIvaCredito' => $saldoIvaCredito,
            'saldoIvaDebito' => $saldoIvaDebito,
            'saldoItPeriodo' => $saldoItPeriodo,
            'ventasContado' => $ventas->where('forma_pago', 'CONTADO')->count(),
            'ventasCredito' => $ventas->where('forma_pago', 'CREDITO')->count(),
            'productosMasVendidos' => $productosMasVendidos,
            'stockBajo' => $stockBajo,
            'pedidosPendientes' => Pedido::whereIn('estado', ['PENDIENTE', 'RESERVADO', 'PENDIENTE_ABASTECIMIENTO'])->count(),
            'clientesConSaldo' => Venta::where('forma_pago', 'CREDITO')
                ->whereIn('estado', ['CONFIRMADA', 'BORRADOR'])
                ->with(['pagos', 'detalles'])
                ->get()
                ->filter(fn (Venta $venta): bool => $venta->saldo_pendiente > 0.01)
                ->count(),
        ]);
    }

    public function exportar(Request $request): StreamedResponse
    {
        [$desde, $hasta] = $this->periodo($request);
        $ventas = $this->ventas($desde, $hasta);

        return response()->streamDownload(function () use ($ventas): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Venta', 'Fecha', 'Cliente', 'Forma de pago', 'Estado', 'Total Venta', 'Costo Estimado', 'Ganancia Real', 'Pagado', 'Saldo']);

            foreach ($ventas as $venta) {
                $costoVenta = (float) $venta->detalles->sum(fn ($d): float => (float) $d->cantidad * (float) ($d->producto?->costo_promedio ?? 0));
                $gananciaVenta = max(0, $venta->total - $costoVenta);

                fputcsv($handle, [
                    $venta->id,
                    $venta->fecha?->format('Y-m-d H:i'),
                    trim(($venta->cliente?->nombre ?? '') . ' ' . ($venta->cliente?->apellido ?? '')),
                    $venta->forma_pago,
                    $venta->estado,
                    number_format($venta->total, 2, '.', ''),
                    number_format($costoVenta, 2, '.', ''),
                    number_format($gananciaVenta, 2, '.', ''),
                    number_format((float) $venta->pagos->where('estado', 'REGISTRADO')->sum('monto'), 2, '.', ''),
                    number_format($venta->saldo_pendiente, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, "reporte-ventas-{$desde}-{$hasta}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function periodo(Request $request): array
    {
        $validated = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        return [
            Carbon::parse($validated['desde'] ?? now()->startOfMonth())->toDateString(),
            Carbon::parse($validated['hasta'] ?? now())->toDateString(),
        ];
    }

    private function ventas(string $desde, string $hasta)
    {
        return Venta::with(['cliente', 'detalles.producto', 'pagos'])
            ->where('estado', 'CONFIRMADA')
            ->whereBetween('fecha', ["{$desde} 00:00:00", "{$hasta} 23:59:59"])
            ->latest('fecha')
            ->get();
    }

    private function productosMasVendidos(string $desde, string $hasta)
    {
        return DetalleVenta::query()
            ->select(
                'productos.nombre',
                DB::raw('SUM(detalle_ventas.cantidad) as unidades'),
                DB::raw('SUM(detalle_ventas.cantidad * detalle_ventas.precio_unitario) as importe'),
                DB::raw('SUM(detalle_ventas.cantidad * (detalle_ventas.precio_unitario - COALESCE(productos.costo_promedio, 0))) as ganancia')
            )
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('productos', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->where('ventas.estado', 'CONFIRMADA')
            ->whereBetween('ventas.fecha', ["{$desde} 00:00:00", "{$hasta} 23:59:59"])
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('unidades')
            ->limit(10)
            ->get();
    }
}
