<?php

namespace App\Http\Controllers;

use App\Models\Asiento;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Cuota;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\SesionCaja;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PanelController extends Controller
{
    /**
     * Muestra el panel principal del consultor.
     */
    public function index(): View
    {
        /** @var Usuario $usuario */
        $usuario = Auth::user();

        $inicioMes = now()->startOfMonth();
        $finMes = now()->endOfMonth();

        // 1. Cobros pendientes del mes / activos
        $cobrosPendientesMes = (float) Cuota::whereHas('venta', function ($q) {
            $q->where('estado', 'CONFIRMADA');
        })
            ->where('estado', '!=', 'PAGADA')
            ->whereBetween('fecha_vencimiento', [$inicioMes, $finMes])
            ->selectRaw('SUM(monto - monto_pagado) as total')
            ->value('total') ?? 0.0;

        if ($cobrosPendientesMes == 0) {
            $cobrosPendientesMes = (float) Venta::where('estado', 'CONFIRMADA')
                ->where('forma_pago', 'CREDITO')
                ->with(['detalles', 'pagos'])
                ->get()
                ->sum(fn ($v) => $v->saldo_pendiente);
        }

        // 2. Ganancia Neta Estimada del Mes
        $ventasMes = Venta::where('estado', 'CONFIRMADA')
            ->whereBetween('fecha', [$inicioMes, $finMes])
            ->with('detalles.producto')
            ->get();

        $gananciaEstimadaMes = 0.0;
        foreach ($ventasMes as $v) {
            foreach ($v->detalles as $det) {
                $costoUnit = (float) ($det->producto->costo_promedio > 0 ? $det->producto->costo_promedio : ($det->precio_unitario * 0.70));
                $gananciaEstimadaMes += ($det->precio_unitario - $costoUnit) * $det->cantidad;
            }
            $gananciaEstimadaMes -= (float) $v->descuento;
        }
        $gananciaEstimadaMes = max(0, $gananciaEstimadaMes);

        // 3. Clientes con Cuotas Vencidas (Morosidad)
        $cuotasVencidasCount = Cuota::whereHas('venta', function ($q) {
            $q->where('estado', 'CONFIRMADA');
        })
            ->where('estado', '!=', 'PAGADA')
            ->where('fecha_vencimiento', '<', now()->toDateString())
            ->whereRaw('monto > monto_pagado')
            ->distinct('venta_id')
            ->count();

        // 4. Productos con Stock Crítico (<= 3 unidades)
        $stockCriticoCount = Producto::where('activo', true)
            ->where(function ($q) {
                $q->whereRaw('(SELECT COALESCE(SUM(cantidad), 0) FROM movimientos_inventario WHERE movimientos_inventario.producto_id = productos.id) <= 3');
            })
            ->count();

        // 5. Pedidos pendientes de atención
        $pedidosPendientes = Pedido::whereIn('estado', [
            'PENDIENTE',
            'RESERVADO',
            'PENDIENTE_ABASTECIMIENTO',
            'LISTO_ENTREGA',
        ])->count();

        // 6. Últimas ventas recientes
        $ultimasVentas = Venta::with(['cliente', 'detalles'])
            ->latest('fecha')
            ->limit(5)
            ->get();

        // 7. Guía inteligente de puesta en marcha (solo para CONSULTOR mientras falte algún paso)
        $guiaInicial = [];
        if ($usuario->rol === 'CONSULTOR') {
            $pasos = [
                [
                    'titulo' => 'Crea tu primera categoría',
                    'descripcion' => 'Organiza el catálogo (ej. Perfumería, Cuidado Facial, Corporal).',
                    'completado' => Categoria::exists(),
                    'url' => route('panel.categorias.index'),
                    'cta' => 'Ir a Categorías',
                    'icono' => 'category',
                ],
                [
                    'titulo' => 'Registra un proveedor',
                    'descripcion' => 'Asocia tus productos y futuras compras de reposición.',
                    'completado' => Proveedor::exists(),
                    'url' => route('panel.proveedores.index'),
                    'cta' => 'Ir a Proveedores',
                    'icono' => 'local_shipping',
                ],
                [
                    'titulo' => 'Agrega tu primer producto',
                    'descripcion' => 'Carga imagen, precio, categoría y stock previo si tienes.',
                    'completado' => Producto::exists(),
                    'url' => route('panel.productos.create'),
                    'url_revisar' => route('panel.productos.index'),
                    'cta' => 'Crear Producto',
                    'icono' => 'inventory_2',
                ],
                [
                    'titulo' => 'Registra el Balance de Apertura',
                    'descripcion' => 'Define tu capital inicial en Caja y Bancos para operar.',
                    'completado' => Asiento::where('tipo_comprobante', 'APE')->where('estado', 'APROBADO')->exists(),
                    'url' => route('contabilidad.balance-apertura'),
                    'cta' => 'Ir a Apertura',
                    'icono' => 'account_balance',
                ],
                [
                    'titulo' => 'Registra una compra inicial',
                    'descripcion' => 'Ingresa mercadería nueva y calcula el costo promedio.',
                    'completado' => Compra::exists(),
                    'url' => route('panel.compras.create'),
                    'url_revisar' => route('panel.compras.index'),
                    'cta' => 'Registrar Compra',
                    'icono' => 'shopping_bag',
                ],
                [
                    'titulo' => 'Abre tu primera sesión de caja',
                    'descripcion' => 'Habilita cobros en efectivo y control diario de ingresos.',
                    'completado' => SesionCaja::exists(),
                    'url' => route('panel.caja.index'),
                    'cta' => 'Ir a Caja',
                    'icono' => 'point_of_sale',
                ],
            ];

            $completados = collect($pasos)->where('completado', true)->count();
            if ($completados < count($pasos)) {
                $siguienteAsignado = false;
                foreach ($pasos as &$paso) {
                    $paso['actual'] = ! $paso['completado'] && ! $siguienteAsignado;
                    if ($paso['actual']) {
                        $siguienteAsignado = true;
                    }
                }
                unset($paso);

                $guiaInicial = [
                    'pasos' => $pasos,
                    'completados' => $completados,
                    'total' => count($pasos),
                    'porcentaje' => (int) round(($completados / count($pasos)) * 100),
                ];
            }
        }

        return view('panel', [
            'usuario' => $usuario,
            'pedidosPendientes' => $pedidosPendientes,
            'cobrosPendientesMes' => $cobrosPendientesMes,
            'gananciaEstimadaMes' => $gananciaEstimadaMes,
            'cuotasVencidasCount' => $cuotasVencidasCount,
            'stockCriticoCount' => $stockCriticoCount,
            'ultimasVentas' => $ultimasVentas,
            'guiaInicial' => $guiaInicial,
        ]);
    }

    /**
     * Muestra el panel operativo del colaborador.
     */
    public function operativo(): View
    {
        /** @var Usuario $usuario */
        $usuario = Auth::user();

        return view('panel.colaborador', [
            'usuario' => $usuario,
            'pedidosPendientes' => Pedido::whereIn('estado', [
                'PENDIENTE',
                'RESERVADO',
                'PENDIENTE_ABASTECIMIENTO',
                'LISTO_ENTREGA',
            ])->count(),
            'ventasPendientes' => Venta::where('estado', 'BORRADOR')->count(),
            'productosActivos' => Producto::where('activo', true)->count(),
        ]);
    }

    /**
     * Muestra el dashboard privado del cliente autenticado.
     */
    public function cliente(): View
    {
        /** @var Usuario $usuario */
        $usuario = Auth::user();

        $cliente = $usuario;
        $pedidos = $cliente->pedidos()
            ->with('detalles.producto.categoria')
            ->latest('fecha')
            ->limit(8)
            ->get();
        $ventas = $cliente->ventas()
            ->with(['detalles.producto', 'cuotas', 'pagos'])
            ->latest('fecha')
            ->limit(8)
            ->get();

        $recomendados = Producto::with(['categoria', 'proveedor'])
            ->where('activo', true)
            ->where('publicado', true)
            ->whereHas('categoria', fn ($query) => $query->where('activo', true))
            ->orderByDesc('en_oferta')
            ->orderByDesc('likes')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('cliente.index', compact('usuario', 'cliente', 'pedidos', 'ventas', 'recomendados'));
    }
}
