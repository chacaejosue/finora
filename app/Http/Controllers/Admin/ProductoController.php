<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Models\Asiento;
use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\MovimientoInventario;
use App\Models\LoteInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Services\ServicioImagenProducto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Muestra el listado de productos con filtros y paginación.
     */
    public function index(Request $request)
    {
        $query = Producto::with(['proveedor', 'categoria'])
            ->withSum('movimientosInventario as stock_fisico_calc', 'cantidad')
            ->selectSub(
                DetallePedido::selectRaw('COALESCE(SUM(cantidad_reservada), 0)')
                    ->whereColumn('producto_id', 'productos.id')
                    ->whereHas('pedido', function ($q) {
                        $q->whereIn('estado', ['PENDIENTE', 'RESERVADO', 'PENDIENTE_ABASTECIMIENTO', 'LISTO_ENTREGA']);
                    }),
                'cantidad_reservada_calc'
            );

        // Filtro por término de búsqueda (código o nombre)
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        // Filtro por categoría
        if ($categoriaId = $request->input('categoria_id')) {
            $query->where('categoria_id', $categoriaId);
        }

        // Filtro por marca o línea
        if ($marcaLinea = trim((string) $request->input('marca_linea', ''))) {
            $query->where('marca_linea', 'like', "%{$marcaLinea}%");
        }

        // Filtro por estado activo
        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        // Filtro por visibilidad real en web (publicado=1 exige también activo=1)
        if ($request->filled('publicado')) {
            if ($request->boolean('publicado')) {
                $query->where('publicado', true)->where('activo', true);
            } else {
                $query->where(function ($q) {
                    $q->where('publicado', false)->orWhere('activo', false);
                });
            }
        }

        $productos = $query->orderBy('created_at', 'desc')->paginate(8)->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('panel.productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'proveedores' => $proveedores,
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        $proveedores = Proveedor::where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('panel.productos.create', [
            'proveedores' => $proveedores,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Almacena un nuevo producto en la base de datos.
     */
    public function store(ProductoRequest $request)
    {
        $datos = $request->validated();
        $stockInicial = (int) ($datos['stock_inicial'] ?? 0);
        $costoInicial = (float) ($datos['costo_inicial'] ?? 0);
        $codigoLoteInicial = trim((string) ($datos['codigo_lote_inicial'] ?? ''));
        $cicloNaturaInicial = trim((string) ($datos['ciclo_natura_inicial'] ?? ''));
        $fechaVencimientoInicial = $datos['fecha_vencimiento_inicial'] ?? null;
        unset(
            $datos['stock_inicial'],
            $datos['costo_inicial'],
            $datos['codigo_lote_inicial'],
            $datos['ciclo_natura_inicial'],
            $datos['fecha_vencimiento_inicial']
        );

        if ($stockInicial > 0 && $costoInicial <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'costo_inicial' => 'Debes indicar el costo de compra por unidad cuando registres stock inicial.',
                ]);
        }

        if ($stockInicial > 0 && Asiento::where('tipo_comprobante', 'APE')->where('estado', 'APROBADO')->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'stock_inicial' => 'El Balance de Apertura ya está registrado. El stock nuevo debe ingresar mediante una compra o un ajuste de inventario.',
                ]);
        }

        // Manejo de la carga de imagen optimizada (detalle + miniatura WebP)
        if ($request->hasFile('imagen')) {
            $datos['imagen_principal'] = app(ServicioImagenProducto::class)->storeOptimized($request->file('imagen'));
        } elseif ($request->filled('imagen_url')) {
            $datos['imagen_principal'] = $request->input('imagen_url');
        }

        $datos['publicado'] = $request->boolean('publicado');
        $datos['activo'] = $request->boolean('activo', true);
        $datos['en_oferta'] = $request->boolean('en_oferta');
        if ($datos['en_oferta'] && ! empty($datos['precio_oferta']) && (float) $datos['precio_oferta'] > 0) {
            $datos['precio_oferta'] = (float) $datos['precio_oferta'];
        } else {
            $datos['precio_oferta'] = null;
            $datos['en_oferta'] = false;
        }
        if ($costoInicial > 0) {
            $datos['costo_promedio'] = $costoInicial;
        }

        $producto = Producto::create($datos);

        if ($stockInicial > 0) {
            $lote = LoteInventario::create([
                'producto_id' => $producto->id,
                'codigo_lote' => $codigoLoteInicial !== ''
                    ? $codigoLoteInicial
                    : 'LOTE-INICIAL-'.str_pad((string) $producto->id, 5, '0', STR_PAD_LEFT),
                'tipo_lote' => $codigoLoteInicial !== '' ? 'PROVEEDOR' : 'INTERNO',
                'ciclo_natura' => $cicloNaturaInicial !== '' ? $cicloNaturaInicial : null,
                'fecha_recepcion' => now()->toDateString(),
                'fecha_vencimiento' => $fechaVencimientoInicial ?: null,
                'cantidad_inicial' => $stockInicial,
                'cantidad_disponible' => $stockInicial,
                'costo_unitario' => $costoInicial,
                'estado' => 'DISPONIBLE',
                'observaciones' => 'Saldo inicial de existencias al comenzar el uso de Finora',
            ]);

            MovimientoInventario::create([
                'producto_id' => $producto->id,
                'lote_inventario_id' => $lote->id,
                'registrado_por_usuario_id' => $request->user()?->id,
                'tipo' => 'SALDO_INICIAL',
                'cantidad' => $stockInicial,
                'costo_unitario' => $costoInicial,
                'costo_total' => round($stockInicial * $costoInicial, 2),
                'fecha' => now(),
                'observacion' => 'Saldo inicial de existencias al comenzar el uso de Finora',
            ]);
        }

        return redirect()->route('panel.productos.index')
            ->with('exito', 'Producto registrado correctamente.');
    }

    /**
     * Muestra el formulario para editar un producto existente.
     */
    public function edit(Producto $producto)
    {
        $this->recordarRetorno('productos', 'panel.productos.index');
        $proveedores = Proveedor::where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('panel.productos.edit', [
            'producto' => $producto,
            'proveedores' => $proveedores,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Actualiza la información del producto en la base de datos.
     */
    public function update(ProductoRequest $request, Producto $producto)
    {
        $datos = $request->validated();

        // Eliminar campos que no son columnas de la tabla
        unset(
            $datos['imagen'],
            $datos['imagen_url'],
            $datos['stock_inicial'],
            $datos['costo_inicial'],
            $datos['codigo_lote_inicial'],
            $datos['fecha_vencimiento_inicial']
        );

        if ($request->hasFile('imagen')) {
            // Nuevo archivo subido: optimizar y reemplazar imagen
            $datos['imagen_principal'] = app(ServicioImagenProducto::class)->storeOptimized($request->file('imagen'));
        } elseif ($request->filled('imagen_url')) {
            // URL externa provista: usar como imagen
            $datos['imagen_principal'] = $request->input('imagen_url');
        }
        // Si ninguno se envía: conservar imagen_principal existente (no se toca)

        $datos['publicado'] = $request->boolean('publicado');
        $datos['activo'] = $request->boolean('activo');
        $datos['en_oferta'] = $request->boolean('en_oferta');
        if ($datos['en_oferta'] && ! empty($datos['precio_oferta']) && (float) $datos['precio_oferta'] > 0) {
            $datos['precio_oferta'] = (float) $datos['precio_oferta'];
        } else {
            $datos['precio_oferta'] = null;
            $datos['en_oferta'] = false;
        }

        $producto->update($datos);

        return $this->redirigirRetorno('productos', 'panel.productos.index')
            ->with('exito', 'Producto actualizado correctamente.');
    }

    /**
     * Alterna la visibilidad pública o el estado activo de un producto.
     */
    public function toggleStatus(Request $request, Producto $producto)
    {
        if ($request->has('campo') && in_array($request->input('campo'), ['activo', 'publicado'])) {
            $campo = $request->input('campo');
            $producto->update([
                $campo => ! $producto->{$campo},
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'campo' => $campo,
                    'valor' => (bool) $producto->{$campo},
                ]);
            }

            return redirect()->back()->with('exito', 'Estado actualizado correctamente.');
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => false], 422);
        }

        return redirect()->back();
    }

    /**
     * Desactiva el producto (desactivación lógica para preservar historial comercial).
     */
    public function destroy(Producto $producto)
    {
        $producto->update(['activo' => false]);

        return redirect()->route('panel.productos.index')
            ->with('exito', 'Producto desactivado correctamente.');
    }
}
