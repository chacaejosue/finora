<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompraRequest;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\MovimientoInventario;
use App\Models\LoteInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        $query = Compra::with(['proveedor', 'registradoPor', 'detalles']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->input('proveedor_id'));
        }

        $compras = $query->latest('id')->paginate(15)->withQueryString();
        $proveedores = Proveedor::where('activo', true)->orderBy('nombre')->get();

        return view('panel.compras.index', compact('compras', 'proveedores'));
    }

    public function create()
    {
        $proveedores = Proveedor::where('activo', true)->orderBy('nombre')->get();
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();

        $cuentaCaja = \App\Models\CuentaContable::where('codigo', '1.1.1.01.01')->first();
        $cuentaBancos = \App\Models\CuentaContable::where('codigo', '1.1.1.02.01')->first();
        $saldoCaja = $cuentaCaja ? (float) $cuentaCaja->saldo_actual : 0.0;
        $saldoBancos = $cuentaBancos ? (float) $cuentaBancos->saldo_actual : 0.0;

        return view('panel.compras.create', compact('proveedores', 'productos', 'saldoCaja', 'saldoBancos'));
    }

    public function store(CompraRequest $request)
    {
        $validated = $request->validated();

        $compra = DB::transaction(function () use ($validated, $request) {
            $compra = Compra::create([
                'proveedor_id' => $validated['proveedor_id'],
                'registrado_por_usuario_id' => $request->user()->id,
                'fecha_solicitud' => now(),
                'forma_pago' => $validated['forma_pago'] ?? 'CONTADO',
                'metodo_pago' => $validated['metodo_pago'] ?? null,
                'estado' => 'BORRADOR',
                'observaciones' => $validated['observaciones'] ?? null,
            ]);

            foreach ($validated['detalles'] as $item) {
                $productoId = $item['producto_id'] ?? null;

                $costo = (float) $item['costo_unitario'];

                if (! $productoId && ! empty($item['nuevo_producto_nombre'])) {
                    $categoriaId = Categoria::first()?->id ?? 1;
                    $codigo = ! empty($item['nuevo_producto_codigo'])
                        ? mb_strtoupper(trim($item['nuevo_producto_codigo']), 'UTF-8')
                        : 'TEMP-'.strtoupper(Str::random(6));

                    $nuevoProducto = Producto::create([
                        'proveedor_id' => $validated['proveedor_id'],
                        'categoria_id' => $categoriaId,
                        'codigo' => $codigo,
                        'nombre' => mb_strtoupper(trim($item['nuevo_producto_nombre']), 'UTF-8'),
                        'descripcion' => 'Registrado automáticamente desde Compra #'.$compra->id,
                        'precio_venta_actual' => $costo > 0 ? round($costo * 1.30, 2) : 0,
                        'publicado' => false,
                        'activo' => true,
                    ]);

                    $productoId = $nuevoProducto->id;
                }

                DetalleCompra::create([
                    'compra_id' => $compra->id,
                    'producto_id' => $productoId,
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $costo,
                    'ciclo_natura' => $item['ciclo_natura'] ?? null,
                ]);
            }

            return $compra;
        });

        return redirect()->route('panel.compras.show', $compra)
            ->with('exito', 'Compra guardada en borrador correctamente.');
    }

    public function show(Compra $compra)
    {
        $compra->load(['proveedor', 'registradoPor', 'detalles.producto']);

        return view('panel.compras.show', compact('compra'));
    }

    public function cambiarEstado(Request $request, Compra $compra)
    {
        $nuevoEstado = $request->input('estado');
        $estadosValidos = ['BORRADOR', 'SOLICITADA', 'EN_CAMINO', 'RECIBIDA', 'CANCELADA'];

        if (! in_array($nuevoEstado, $estadosValidos)) {
            return redirect()->back()->withErrors(['error' => 'Estado no válido.']);
        }

        if ($compra->estado === 'RECIBIDA') {
            return redirect()->back()->withErrors(['error' => 'Una compra que ya ha sido recibida no puede modificar su estado.']);
        }

        if ($nuevoEstado === 'RECIBIDA' && $request->has('recepcion')) {
            $request->validate([
                'recepcion' => ['array'],
                'recepcion.*.cantidad' => ['required', 'integer', 'min:1'],
                'recepcion.*.ciclo_natura' => ['nullable', 'string', 'max:30'],
                'recepcion.*.codigo_lote' => ['nullable', 'string', 'max:120'],
                'recepcion.*.fecha_vencimiento' => ['nullable', 'date'],
                'recepcion.*.observaciones' => ['nullable', 'string', 'max:500'],
            ]);
        }

        DB::transaction(function () use ($compra, $nuevoEstado, $request) {
            if ($nuevoEstado === 'RECIBIDA') {
                $compra->loadMissing('detalles.producto');
                $compra->update([
                    'estado' => 'RECIBIDA',
                    'fecha_recepcion' => now(),
                    'fecha_vencimiento_pago' => $compra->forma_pago === 'CREDITO'
                        ? now('America/La_Paz')->addDays(21)->toDateString()
                        : null,
                ]);

                foreach ($compra->detalles as $detalle) {
                    Producto::whereKey($detalle->producto_id)->lockForUpdate()->firstOrFail();

                    $datosRecepcion = $request->input("recepcion.{$detalle->id}", []);
                    $cantidadRecibida = (int) ($datosRecepcion['cantidad'] ?? $detalle->cantidad);
                    if ($cantidadRecibida !== (int) $detalle->cantidad) {
                        throw ValidationException::withMessages([
                            "recepcion.{$detalle->id}.cantidad" => "La recepción parcial de {$detalle->producto->nombre} todavía no está habilitada. Debe recibir la cantidad completa: {$detalle->cantidad}.",
                        ]);
                    }

                    $ciclo = trim((string) ($datosRecepcion['ciclo_natura'] ?? $detalle->ciclo_natura ?? '')) ?: null;
                    $codigoLote = trim((string) ($datosRecepcion['codigo_lote'] ?? ''));
                    if ($codigoLote === '') {
                        $codigoLote = sprintf('INT-C%s-COMP%04d-P%s', $ciclo ?: 'SN', $compra->id, str_pad((string) $detalle->id, 2, '0', STR_PAD_LEFT));
                        $tipoLote = 'INTERNO';
                    } else {
                        $tipoLote = 'PROVEEDOR';
                    }

                    $costoNetoUnitario = round((float) $detalle->costo_unitario * 0.87, 2);
                    $lote = LoteInventario::create([
                        'producto_id' => $detalle->producto_id,
                        'detalle_compra_id' => $detalle->id,
                        'ciclo_natura' => $ciclo,
                        'codigo_lote' => $codigoLote,
                        'tipo_lote' => $tipoLote,
                        'fecha_recepcion' => now()->toDateString(),
                        'fecha_vencimiento' => $datosRecepcion['fecha_vencimiento'] ?? null,
                        'cantidad_inicial' => $cantidadRecibida,
                        'cantidad_disponible' => $cantidadRecibida,
                        'costo_unitario' => $costoNetoUnitario,
                        'estado' => 'DISPONIBLE',
                        'observaciones' => $datosRecepcion['observaciones'] ?? null,
                    ]);

                    MovimientoInventario::create([
                        'producto_id' => $detalle->producto_id,
                        'lote_inventario_id' => $lote->id,
                        'registrado_por_usuario_id' => $request->user()->id,
                        'detalle_compra_id' => $detalle->id,
                        'tipo' => 'ENTRADA_COMPRA',
                        'cantidad' => $detalle->cantidad,
                        'costo_unitario' => $costoNetoUnitario,
                        'costo_total' => round($detalle->cantidad * $costoNetoUnitario, 2),
                        'fecha' => now(),
                        'observacion' => "Ingreso por recepción de compra #{$compra->id}",
                    ]);
                }

                if ($compra->forma_pago !== 'CREDITO') {
                    app(\App\Services\CajaService::class)->registrarMovimientoOperativo(
                        'EGRESO',
                        'COMPRA',
                        $compra->metodo_pago ?: 'EFECTIVO',
                        (float) $compra->total,
                        "Pago de compra #{$compra->id}",
                        $compra,
                        $request->user()->id
                    );
                }
            } else {
                $compra->update(['estado' => $nuevoEstado]);
            }
        });

        return redirect()->route('panel.compras.show', $compra)
            ->with('exito', 'Estado de la compra actualizado a '.\App\Support\EstadoLabel::format($nuevoEstado).'.');
    }

    public function pagar(Request $request, Compra $compra)
    {
        if (! $compra->estaPendientePago()) {
            return redirect()->back()->withErrors(['error' => 'Esta compra no tiene un pago pendiente a proveedor.']);
        }

        $validated = $request->validate([
            'metodo_pago' => ['required', 'in:EFECTIVO,QR,TRANSFERENCIA'],
        ]);

        $metodo = strtoupper($validated['metodo_pago']);

        DB::transaction(function () use ($compra, $metodo, $request) {
            $compra->loadMissing(['proveedor', 'detalles']);
            $compra->update([
                'pagada_en' => now('America/La_Paz'),
                'metodo_pago_cancelacion' => $metodo,
            ]);

            app(\App\Services\CajaService::class)->registrarMovimientoOperativo(
                'EGRESO',
                'PAGO_PROVEEDOR',
                $metodo,
                (float) $compra->total,
                "Pago factura proveedor Compra #{$compra->id} ({$compra->proveedor?->nombre})",
                $compra,
                $request->user()->id
            );

            app(\App\Services\ContabilidadService::class)->contabilizarPagoProveedor(
                $compra,
                $metodo,
                $request->user()->id
            );
        });

        return redirect()->route('panel.compras.show', $compra)
            ->with('exito', "Pago de compra #{$compra->id} registrado correctamente ({$metodo}).");
    }
}
