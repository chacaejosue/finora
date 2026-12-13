<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VentaRequest;
use App\Models\DetalleVenta;
use App\Models\MovimientoInventario;
use App\Models\LoteInventario;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::with(['cliente', 'pedido', 'registradoPor', 'detalles', 'pagos']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        if ($request->filled('forma_pago')) {
            $query->where('forma_pago', $request->input('forma_pago'));
        }

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->input('cliente_id'));
        }

        $ventas = $query->latest('id')->paginate(15)->withQueryString();
        $clientes = Usuario::clientes()->where('activo', true)->get();

        return view('panel.ventas.index', compact('ventas', 'clientes'));
    }

    public function create(Request $request)
    {
        $pedido = null;
        if ($request->filled('pedido_id')) {
            $pedido = Pedido::with(['cliente', 'detalles.producto'])->find($request->input('pedido_id'));
        }

        $clientes = Usuario::clientes()->where('activo', true)->get();
        $productos = Producto::where('activo', true)->get();

        return view('panel.ventas.create', compact('clientes', 'productos', 'pedido'));
    }

    public function store(VentaRequest $request)
    {
        $validated = $request->validated();

        $venta = DB::transaction(function () use ($validated, $request) {
            $clienteId = $validated['cliente_id'] ?? null;

            if (! $clienteId && ! empty($validated['nuevo_cliente_nombre'])) {
                $nuevoCliente = Usuario::create([
                    'nombre' => mb_strtoupper(trim($validated['nuevo_cliente_nombre']), 'UTF-8'),
                    'apellido' => ! empty($validated['nuevo_cliente_apellido']) ? mb_strtoupper(trim($validated['nuevo_cliente_apellido']), 'UTF-8') : null,
                    'telefono' => $validated['nuevo_cliente_telefono'] ?? null,
                    'rol' => 'CLIENTE',
                    'password' => null,
                    'activo' => true,
                    'observaciones' => 'Registrado automáticamente desde venta directa / WhatsApp',
                ]);

                $clienteId = $nuevoCliente->id;
            }

            $venta = Venta::create([
                'cliente_id' => $clienteId,
                'pedido_id' => $validated['pedido_id'] ?? null,
                'registrado_por_usuario_id' => $request->user()->id,
                'fecha' => now(),
                'forma_pago' => $validated['forma_pago'],
                'metodo_pago' => $validated['metodo_pago'] ?? null,
                'numero_cuotas' => $validated['forma_pago'] === 'CREDITO' ? ($validated['numero_cuotas'] ?? 1) : null,
                'frecuencia_cuotas' => $validated['forma_pago'] === 'CREDITO' ? ($validated['frecuencia_cuotas'] ?? 'MENSUAL') : null,
                'estado' => 'BORRADOR',
                'descuento' => $validated['descuento'] ?? 0,
            ]);

            foreach ($validated['detalles'] as $item) {
                $prod = Producto::find($item['producto_id']);
                // Se registra el precio de venta y costo de compra más reciente si existe
                $ultimoCosto = DB::table('detalle_compras')
                    ->where('producto_id', $item['producto_id'])
                    ->latest('id')
                    ->value('costo_unitario') ?? 0;

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'costo_unitario' => $ultimoCosto,
                ]);
            }

            return $venta;
        });

        return redirect()->route('panel.ventas.show', $venta)
            ->with('exito', 'Venta registrada en borrador correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'registradoPor', 'detalles.producto', 'pagos', 'cuotas', 'pedido']);

        return view('panel.ventas.show', compact('venta'));
    }

    public function comprobante(Venta $venta)
    {
        $venta->load(['cliente', 'registradoPor', 'detalles.producto', 'pagos', 'cuotas', 'pedido']);
        $empresa = \App\Models\ConfiguracionEmpresa::obtenerActiva();

        return view('panel.ventas.comprobante', compact('venta', 'empresa'));
    }

    public function edit(Venta $venta)
    {
        if ($venta->estado !== 'BORRADOR') {
            return redirect()->route('panel.ventas.show', $venta)
                ->withErrors(['error' => 'Solo las ventas en estado BORRADOR pueden ser editadas.']);
        }

        $venta->load(['cliente', 'detalles.producto', 'pedido']);
        $clientes = Usuario::clientes()->where('activo', true)->get();
        $productos = Producto::where('activo', true)->get();

        return view('panel.ventas.edit', compact('venta', 'clientes', 'productos'));
    }

    public function update(VentaRequest $request, Venta $venta)
    {
        if ($venta->estado !== 'BORRADOR') {
            return redirect()->route('panel.ventas.show', $venta)
                ->withErrors(['error' => 'Solo las ventas en estado BORRADOR pueden ser editadas.']);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($venta, $validated) {
            $clienteId = $validated['cliente_id'] ?? null;

            if (! $clienteId && ! empty($validated['nuevo_cliente_nombre'])) {
                $nuevoCliente = Usuario::create([
                    'nombre' => mb_strtoupper(trim($validated['nuevo_cliente_nombre']), 'UTF-8'),
                    'apellido' => ! empty($validated['nuevo_cliente_apellido']) ? mb_strtoupper(trim($validated['nuevo_cliente_apellido']), 'UTF-8') : null,
                    'telefono' => $validated['nuevo_cliente_telefono'] ?? null,
                    'rol' => 'CLIENTE',
                    'password' => null,
                    'activo' => true,
                    'observaciones' => 'Registrado automáticamente desde venta directa / WhatsApp',
                ]);

                $clienteId = $nuevoCliente->id;
            }

            $venta->update([
                'cliente_id' => $clienteId,
                'forma_pago' => $validated['forma_pago'],
                'metodo_pago' => $validated['metodo_pago'] ?? null,
                'numero_cuotas' => $validated['forma_pago'] === 'CREDITO' ? ($validated['numero_cuotas'] ?? 1) : null,
                'frecuencia_cuotas' => $validated['forma_pago'] === 'CREDITO' ? ($validated['frecuencia_cuotas'] ?? 'MENSUAL') : null,
                'descuento' => $validated['descuento'] ?? 0,
            ]);

            $venta->detalles()->delete();

            foreach ($validated['detalles'] as $item) {
                $ultimoCosto = DB::table('detalle_compras')
                    ->where('producto_id', $item['producto_id'])
                    ->latest('id')
                    ->value('costo_unitario') ?? 0;

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'costo_unitario' => $ultimoCosto,
                ]);
            }
        });

        return redirect()->route('panel.ventas.show', $venta)
            ->with('exito', 'Venta en borrador actualizada exitosamente.');
    }

    public function destroy(Venta $venta)
    {
        if ($venta->estado !== 'BORRADOR') {
            return redirect()->route('panel.ventas.show', $venta)
                ->withErrors(['error' => 'Solo las ventas en estado BORRADOR pueden ser descartadas o eliminadas.']);
        }

        DB::transaction(function () use ($venta) {
            $venta->detalles()->delete();
            $venta->delete();
        });

        return redirect()->route('panel.ventas.index')
            ->with('exito', 'Venta en borrador eliminada correctamente.');
    }

    public function confirmar(Request $request, Venta $venta)
    {
        if ($venta->estado === 'CONFIRMADA') {
            return redirect()->back()->withErrors(['error' => 'Esta venta ya fue confirmada anteriormente.']);
        }

        if (in_array($venta->estado, ['CANCELADA', 'ANULADA'])) {
            return redirect()->back()->withErrors(['error' => 'Una venta cancelada o anulada no puede ser confirmada.']);
        }

        DB::transaction(function () use ($venta, $request): void {
            $venta->load(['detalles', 'pedido']);
            $productoIds = $venta->detalles->pluck('producto_id')->unique()->values();
            $productos = Producto::whereKey($productoIds)->lockForUpdate()->get()->keyBy('id');
            $pedidoId = $venta->pedido_id;

            foreach ($venta->detalles as $detalle) {
                $producto = $productos->get($detalle->producto_id);
                $stockFisico = (int) MovimientoInventario::where('producto_id', $detalle->producto_id)->sum('cantidad');
                $reservasQuery = DB::table('detalle_pedidos')
                    ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
                    ->where('detalle_pedidos.producto_id', $detalle->producto_id)
                    ->whereIn('pedidos.estado', ['PENDIENTE', 'RESERVADO', 'PENDIENTE_ABASTECIMIENTO', 'LISTO_ENTREGA']);

                if ($pedidoId) {
                    $reservasQuery->where('detalle_pedidos.pedido_id', '!=', $pedidoId);
                }

                $reservasOtrosPedidos = (int) $reservasQuery->sum('detalle_pedidos.cantidad_reservada');
                $stockDisponible = max(0, $stockFisico - $reservasOtrosPedidos);

                if (! $producto || $stockDisponible < $detalle->cantidad) {
                    $nombreProd = $producto ? $producto->nombre : "Producto #{$detalle->producto_id}";
                    $disponible = max(0, $stockDisponible);
                    $faltante = $detalle->cantidad - $disponible;

                    throw ValidationException::withMessages([
                        'stock' => "Stock insuficiente para '{$nombreProd}'. Cantidad requerida: {$detalle->cantidad}, disponible en almacén: {$disponible}. Faltan {$faltante} unidad(es). Puedes registrar una reposición en Compras o adquirir las unidades en tu portal de Natura.",
                    ]);
                }
            }

            $venta->update(['estado' => 'CONFIRMADA']);

            // Generar salidas por lote usando FEFO. Los vencidos se advierten en
            // Existencias, pero por ahora no bloquean la venta.
            foreach ($venta->detalles as $det) {
                $yaExisteMovimiento = MovimientoInventario::where('detalle_venta_id', $det->id)->exists();
                if (! $yaExisteMovimiento) {
                    $cantidadPendiente = abs((int) $det->cantidad);
                    $stockActual = (int) MovimientoInventario::where('producto_id', $det->producto_id)->sum('cantidad');
                    $lotes = LoteInventario::where('producto_id', $det->producto_id)
                        ->where('cantidad_disponible', '>', 0)
                        ->orderByRaw('fecha_vencimiento IS NULL')
                        ->orderBy('fecha_vencimiento')
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();

                    if ($lotes->isEmpty() && $stockActual > 0) {
                        $lotes = collect([LoteInventario::create([
                            'producto_id' => $det->producto_id,
                            'codigo_lote' => 'LOTE-AUTO-'.str_pad((string) $det->producto_id, 5, '0', STR_PAD_LEFT),
                            'tipo_lote' => 'INTERNO',
                            'cantidad_inicial' => $stockActual,
                            'cantidad_disponible' => $stockActual,
                            'costo_unitario' => round((float) ($det->producto?->costo_promedio ?? 0), 2),
                            'estado' => 'DISPONIBLE',
                            'observaciones' => 'Lote interno generado para existencias anteriores.',
                        ])]);
                    }

                    $costoTotalVenta = 0;
                    foreach ($lotes as $lote) {
                        if ($cantidadPendiente <= 0) break;

                        $cantidadSalida = min($cantidadPendiente, (int) $lote->cantidad_disponible);
                        if ($cantidadSalida <= 0) continue;

                        $costoUnitario = round((float) $lote->costo_unitario, 2);
                        MovimientoInventario::create([
                            'producto_id' => $det->producto_id,
                            'lote_inventario_id' => $lote->id,
                            'registrado_por_usuario_id' => $request->user()->id,
                            'detalle_venta_id' => $det->id,
                            'tipo' => 'SALIDA_VENTA',
                            'cantidad' => -1 * $cantidadSalida,
                            'costo_unitario' => $costoUnitario,
                            'costo_total' => round($cantidadSalida * $costoUnitario, 2),
                            'fecha' => now(),
                            'observacion' => "Salida por confirmación de venta #{$venta->id} · Lote {$lote->codigo_lote}",
                        ]);

                        $lote->decrement('cantidad_disponible', $cantidadSalida);
                        $lote->refresh();
                        if ($lote->cantidad_disponible <= 0) {
                            $lote->update(['estado' => 'AGOTADO']);
                        }

                        $costoTotalVenta += $cantidadSalida * $costoUnitario;
                        $cantidadPendiente -= $cantidadSalida;
                    }

                    if ($cantidadPendiente > 0) {
                        throw ValidationException::withMessages([
                            'stock' => "No se pudo asignar el lote completo para la venta #{$venta->id}.",
                        ]);
                    }

                    if ($det->cantidad > 0) {
                        $det->update(['costo_unitario' => round($costoTotalVenta / $det->cantidad, 2)]);
                    }
                }
            }

            // Si proviene de un pedido, liberar las reservas y mantener el estado apropiado.
            if ($venta->pedido) {
                foreach ($venta->pedido->detalles as $detPed) {
                    $detPed->update(['cantidad_reservada' => 0, 'estado' => 'RESERVADO']);
                }
                if ($venta->pedido->estado !== 'COMPLETADO') {
                    $venta->pedido->update(['estado' => 'LISTO_ENTREGA']);
                }
            }

            // Si es a crédito, generar directamente las cuotas vinculadas a la venta.
            if ($venta->forma_pago === 'CREDITO') {
                if ($venta->cuotas()->doesntExist()) {
                    $numeroCuotas = max(1, (int) ($venta->numero_cuotas ?: 1));
                    $frecuencia = $venta->frecuencia_cuotas ?: 'MENSUAL';
                    $montoFinanciado = (float) $venta->total;
                    $montoBase = round($montoFinanciado / $numeroCuotas, 2);
                    $totalCuotas = 0;

                    for ($numero = 1; $numero <= $numeroCuotas; $numero++) {
                        $montoCuota = $numero === $numeroCuotas
                            ? round($montoFinanciado - $totalCuotas, 2)
                            : $montoBase;
                        $totalCuotas += $montoCuota;

                        $fechaVencimiento = match ($frecuencia) {
                            'SEMANAL' => now()->addDays(7 * $numero),
                            'QUINCENAL' => now()->addDays(15 * $numero),
                            default => now()->addMonthsNoOverflow($numero),
                        };

                        $venta->cuotas()->create([
                            'numero' => $numero,
                            'monto' => $montoCuota,
                            'monto_pagado' => 0,
                            'fecha_vencimiento' => $fechaVencimiento,
                            'estado' => 'PENDIENTE',
                        ]);
                    }
                }
            } else {
                Pago::create([
                    'venta_id' => $venta->id,
                    'registrado_por_usuario_id' => $request->user()->id,
                    'monto' => $venta->total,
                    'fecha' => now(),
                    'metodo' => $venta->metodo_pago ?: 'EFECTIVO',
                    'estado' => 'REGISTRADO',
                    'observacion' => 'Pago automático por venta de contado confirmada.',
                ]);

                app(\App\Services\CajaService::class)->registrarMovimientoOperativo(
                    'INGRESO',
                    'VENTA',
                    $venta->metodo_pago ?: 'EFECTIVO',
                    (float) $venta->total,
                    "Venta al contado #{$venta->id}",
                    $venta,
                    $request->user()->id
                );
            }
        });

        return redirect()->route('panel.ventas.show', $venta)
            ->with('exito', 'Venta confirmada exitosamente. Salidas de inventario registradas.');
    }

    public function anular(Venta $venta)
    {
        if ($venta->estado === 'ANULADA') {
            return redirect()->back()->withErrors(['error' => 'La venta ya se encuentra anulada.']);
        }

        DB::transaction(function () use ($venta) {
            $eraConfirmada = ($venta->estado === 'CONFIRMADA');
            $venta->update(['estado' => 'ANULADA']);

            if ($eraConfirmada) {
                // Registrar reverso en movimientos de inventario preservando el costo histórico
                foreach ($venta->detalles as $det) {
                    $salidasOriginales = MovimientoInventario::where('detalle_venta_id', $det->id)
                        ->where('tipo', 'SALIDA_VENTA')
                        ->get();

                    foreach ($salidasOriginales as $salidaOriginal) {
                        $costoUnitario = round((float) $salidaOriginal->costo_unitario, 2);
                        MovimientoInventario::create([
                            'producto_id' => $det->producto_id,
                            'lote_inventario_id' => $salidaOriginal->lote_inventario_id,
                            'registrado_por_usuario_id' => auth()->id(),
                            'detalle_venta_id' => $det->id,
                            'tipo' => 'REVERSO',
                            'cantidad' => abs($salidaOriginal->cantidad),
                            'costo_unitario' => $costoUnitario,
                            'costo_total' => round(abs($salidaOriginal->cantidad) * $costoUnitario, 2),
                            'fecha' => now(),
                            'observacion' => "Reverso por anulación de venta #{$venta->id} · Lote ".($salidaOriginal->loteInventario?->codigo_lote ?? 'anterior'),
                        ]);

                        if ($salidaOriginal->lote_inventario_id) {
                            LoteInventario::whereKey($salidaOriginal->lote_inventario_id)->increment('cantidad_disponible', abs($salidaOriginal->cantidad));
                            LoteInventario::whereKey($salidaOriginal->lote_inventario_id)->update(['estado' => 'DISPONIBLE']);
                        }
                    }

                    if ($salidasOriginales->isEmpty()) {
                        $costoUnitario = round((float) ($det->producto?->costo_promedio ?? 0), 2);
                        MovimientoInventario::create([
                            'producto_id' => $det->producto_id,
                            'registrado_por_usuario_id' => auth()->id(),
                            'detalle_venta_id' => $det->id,
                            'tipo' => 'REVERSO',
                            'cantidad' => abs($det->cantidad),
                            'costo_unitario' => $costoUnitario,
                            'costo_total' => round(abs($det->cantidad) * $costoUnitario, 2),
                            'fecha' => now(),
                            'observacion' => "Reverso por anulación de venta #{$venta->id}",
                        ]);
                    }
                }

                // Revertir los asientos contables aprobados vinculados a la venta
                $contabilidad = app(\App\Services\ContabilidadService::class);
                foreach ($venta->asientos()->where('estado', 'APROBADO')->get() as $asiento) {
                    $contabilidad->revertirAsiento($asiento, "Anulación de Venta #{$venta->id}", auth()->id());
                }
            }
        });

        return redirect()->route('panel.ventas.show', $venta)
            ->with('exito', 'Venta anulada correctamente.');
    }
}
