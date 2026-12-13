<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuentaContable;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Services\ContabilidadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'proveedor', 'lotesInventario' => fn ($q) => $q->orderByRaw('fecha_vencimiento IS NULL')->orderBy('fecha_vencimiento')->orderBy('id')])
            ->withSum('movimientosInventario as stock_fisico_calc', 'cantidad')
            ->selectSub(
                \App\Models\DetallePedido::selectRaw('COALESCE(SUM(cantidad_reservada), 0)')
                    ->whereColumn('producto_id', 'productos.id')
                    ->whereHas('pedido', function ($q) {
                        $q->whereIn('estado', ['PENDIENTE', 'RESERVADO', 'PENDIENTE_ABASTECIMIENTO', 'LISTO_ENTREGA']);
                    }),
                'cantidad_reservada_calc'
            )
            ->where('activo', true);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        if ($request->filled('ciclo')) {
            $query->whereHas('lotesInventario', fn ($q) => $q->where('ciclo_natura', trim((string) $request->input('ciclo'))));
        }

        if ($request->filled('lote')) {
            $query->whereHas('lotesInventario', fn ($q) => $q->where('codigo_lote', trim((string) $request->input('lote'))));
        }

        if ($request->boolean('stock_critico')) {
            $query->whereRaw('(SELECT COALESCE(SUM(cantidad), 0) FROM movimientos_inventario WHERE movimientos_inventario.producto_id = productos.id) <= 3');
        }

        if ($request->input('vencimiento') === 'vencidos') {
            $query->whereHas('lotesInventario', fn ($q) => $q->whereNotNull('fecha_vencimiento')->whereDate('fecha_vencimiento', '<', now()->toDateString()));
        } elseif ($request->input('vencimiento') === 'proximos') {
            $query->whereHas('lotesInventario', fn ($q) => $q->whereBetween('fecha_vencimiento', [now()->toDateString(), now()->addDays(90)->toDateString()]));
        } elseif ($request->input('vencimiento') === 'sin_fecha') {
            $query->whereHas('lotesInventario', fn ($q) => $q->whereNull('fecha_vencimiento'));
        }

        $productos = $query->orderBy('nombre')->paginate(8)->withQueryString();
        $productosAjuste = Producto::where('activo', true)->orderBy('nombre')->get(['id', 'nombre', 'codigo']);

        return view('panel.inventario.index', compact('productos', 'productosAjuste'));
    }

    public function movimientos(Request $request)
    {
        $query = MovimientoInventario::with(['producto', 'registradoPor', 'detalleCompra.compra', 'detalleVenta.venta']);

        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->input('producto_id'));
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->input('tipo'));
        }

        $movimientos = $query->latest('fecha')->paginate(20)->withQueryString();
        $productos = Producto::orderBy('nombre')->get();

        return view('panel.inventario.movimientos', compact('movimientos', 'productos'));
    }

    public function ajuste(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'tipo' => ['required', 'in:AJUSTE_ENTRADA,AJUSTE_SALIDA'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'observacion' => ['required', 'string', 'max:255'],
        ]);

        $cantidadSigned = $validated['tipo'] === 'AJUSTE_ENTRADA' ? $validated['cantidad'] : -$validated['cantidad'];

        DB::transaction(function () use ($validated, $cantidadSigned, $request): void {
            $producto = Producto::whereKey($validated['producto_id'])->lockForUpdate()->firstOrFail();

            if ($cantidadSigned < 0 && $producto->stock_fisico < abs($cantidadSigned)) {
                throw ValidationException::withMessages([
                    'cantidad' => 'El ajuste no puede dejar el inventario en negativo.',
                ]);
            }

            $costoUnitario = round((float) $producto->costo_promedio, 2);
            $costoTotal = round(abs($cantidadSigned) * $costoUnitario, 2);

            $movimiento = MovimientoInventario::create([
                'producto_id' => $producto->id,
                'registrado_por_usuario_id' => $request->user()->id,
                'tipo' => $validated['tipo'],
                'cantidad' => $cantidadSigned,
                'costo_unitario' => $costoUnitario,
                'costo_total' => $costoTotal,
                'fecha' => now(),
                'observacion' => $validated['observacion'],
            ]);

            if ($costoTotal > 0) {
                $ctaInventario = CuentaContable::whereIn('codigo', ['1.1.3.01.01', '1.1.3.01'])
                    ->where('permite_movimiento', true)
                    ->orderByRaw('LENGTH(codigo) DESC')
                    ->first();

                $codigosContrapartida = $validated['tipo'] === 'AJUSTE_ENTRADA'
                    ? ['4.2.1.01.01', '4.2.1.01']
                    : ['6.3.1.01.01', '6.3.1.01'];

                $ctaContrapartida = CuentaContable::whereIn('codigo', $codigosContrapartida)
                    ->where('permite_movimiento', true)
                    ->orderByRaw('LENGTH(codigo) DESC')
                    ->first();

                if ($ctaInventario && $ctaContrapartida) {
                    $esEntrada = $validated['tipo'] === 'AJUSTE_ENTRADA';
                    $etiqueta = $esEntrada ? 'Entrada / Sobrante' : 'Salida / Merma';

                    $detalles = $esEntrada
                        ? [
                            ['cuenta_contable_id' => $ctaInventario->id, 'debe' => $costoTotal, 'haber' => 0],
                            ['cuenta_contable_id' => $ctaContrapartida->id, 'debe' => 0, 'haber' => $costoTotal],
                        ]
                        : [
                            ['cuenta_contable_id' => $ctaContrapartida->id, 'debe' => $costoTotal, 'haber' => 0],
                            ['cuenta_contable_id' => $ctaInventario->id, 'debe' => 0, 'haber' => $costoTotal],
                        ];

                    try {
                        app(ContabilidadService::class)->registrarAsientoManual([
                            'tipo_comprobante' => 'TRS',
                            'fecha' => now()->toDateString(),
                            'glosa' => "Ajuste de inventario ({$etiqueta}) — {$producto->nombre}: {$validated['observacion']}",
                        ], $detalles, $request->user()->id);
                    } catch (InvalidArgumentException $e) {
                        throw ValidationException::withMessages(['observacion' => $e->getMessage()]);
                    }
                }
            }
        });

        return redirect()->back()->with('exito', 'Ajuste de inventario registrado correctamente.');
    }
}
