<?php

use App\Http\Controllers\Admin\CajaController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\CompraController;
use App\Http\Controllers\Admin\ContabilidadController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\PagoController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\ProveedorController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\VentaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PedidoPublicoController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

// Landing pública
Route::get('/', [CatalogoController::class, 'landing'])->name('landing');

// Catálogo público conectado a MySQL
Route::get('/categorias', [CatalogoController::class, 'index'])->name('categorias');
Route::get('/ofertas', [CatalogoController::class, 'ofertas'])->name('ofertas');
Route::post('/productos/{producto}/like', [CatalogoController::class, 'toggleLike'])->name('productos.like');
Route::get('/carrito', [PedidoPublicoController::class, 'create'])->name('carrito');
Route::post('/carrito/pedido', [PedidoPublicoController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('carrito.pedido');


// Rutas de autenticación (solo para visitantes sin sesión)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return response()
            ->view('login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    })->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.authenticate');
});

// Cierre de sesión (para usuarios autenticados)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Mi Cuenta / Portal de Cliente (para usuarios autenticados)
Route::middleware(['auth', 'rol.cliente'])->get('/mi-cuenta', [PanelController::class, 'cliente'])->name('mi-cuenta');

// Panel privado para usuarios autenticados
Route::middleware('auth')->prefix('panel')->group(function () {

    // Rutas exclusivas del CONSULTOR
    Route::middleware('rol.consultor')->group(function () {
        Route::get('/', [PanelController::class, 'index'])->name('panel');
        Route::name('panel.')->group(function () {
            Route::get('/index', [PanelController::class, 'index'])->name('index');
            Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
            Route::get('/reportes/exportar', [ReporteController::class, 'exportar'])->name('reportes.exportar');

            // Usuarios (Reservado exclusivamente a CONSULTOR)
            Route::patch('usuarios/{usuario}/toggle', [UsuarioController::class, 'toggleStatus'])->name('usuarios.toggle');
            Route::resource('usuarios', UsuarioController::class)->except(['destroy', 'show']);

            // Administración de Maestros y Catálogo (Reservado a CONSULTOR)
            Route::resource('proveedores', ProveedorController::class)->except(['show']);
            Route::resource('categorias', CategoriaController::class)->except(['show']);
            Route::patch('productos/{producto}/toggle', [ProductoController::class, 'toggleStatus'])->name('productos.toggle');
            Route::resource('productos', ProductoController::class)->only(['destroy']);

            // Acciones sensibles operativas (Reservado a CONSULTOR)
            Route::post('clientes/{cliente}/acceso', [ClienteController::class, 'crearAcceso'])->name('clientes.acceso');
            Route::post('inventario/ajuste', [InventarioController::class, 'ajuste'])->name('inventario.ajuste');
            Route::patch('ventas/{venta}/anular', [VentaController::class, 'anular'])->name('ventas.anular');
        });
    });

    // Rutas para roles operativos (CONSULTOR / COLABORADOR)
    Route::middleware('rol.operativo')->name('panel.')->group(function () {
        Route::get('/colaborador', [PanelController::class, 'operativo'])->name('colaborador');

        // Catálogo de Productos (Consulta, Creación y Edición para operativos; Desactivar/Toggle solo Consultor)
        Route::resource('productos', ProductoController::class)->except(['destroy', 'show']);

        // Clientes (Operativo)
        Route::patch('clientes/{cliente}/toggle', [ClienteController::class, 'toggleStatus'])->name('clientes.toggle');
        Route::resource('clientes', ClienteController::class);

        // Compras / Abastecimiento
        Route::patch('compras/{compra}/estado', [CompraController::class, 'cambiarEstado'])->name('compras.estado');
        Route::patch('compras/{compra}/pagar', [CompraController::class, 'pagar'])->name('compras.pagar');
        Route::resource('compras', CompraController::class)->except(['destroy', 'edit', 'update']);

        // Inventario (Consulta)
        Route::get('inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('inventario/movimientos', [InventarioController::class, 'movimientos'])->name('inventario.movimientos');

        // Pedidos
        Route::get('pedidos/ultimos', [PedidoController::class, 'ultimos'])->name('pedidos.ultimos');
        Route::post('pedidos/{pedido}/reservar', [PedidoController::class, 'reservarStock'])->name('pedidos.reservar');
        Route::post('pedidos/{pedido}/ajustar-reservado', [PedidoController::class, 'ajustarAReservado'])->name('pedidos.ajustarReservado');
        Route::patch('pedidos/{pedido}/entregar', [PedidoController::class, 'entregar'])->name('pedidos.entregar');
        Route::patch('pedidos/{pedido}/estado', [PedidoController::class, 'cambiarEstado'])->name('pedidos.cambiarEstado');
        Route::resource('pedidos', PedidoController::class)->except(['destroy', 'edit', 'update']);

        // Ventas (Registro, Edición de Borrador y Confirmación)
        Route::get('ventas/{venta}/comprobante', [VentaController::class, 'comprobante'])->name('ventas.comprobante');
        Route::patch('ventas/{venta}/confirmar', [VentaController::class, 'confirmar'])->name('ventas.confirmar');
        Route::resource('ventas', VentaController::class);

        // Pagos
        Route::resource('pagos', PagoController::class)->only(['index', 'create', 'store']);

        // Caja diaria (Colaborador puede ver y registrar movimientos operativos; solo Consultor abre/cierra)
        Route::get('caja', [CajaController::class, 'index'])->name('caja.index');
    });

    // Apertura y Cierre/Arqueo de Caja (Exclusivo CONSULTOR)
    Route::middleware('rol.consultor')->name('panel.')->group(function () {
        Route::post('caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
        Route::post('caja/movimiento', [CajaController::class, 'registrarMovimiento'])->name('caja.movimiento');
        Route::post('caja/{sesion}/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');
    });

    // Alias amigable dentro de panel si el usuario navega a /panel/contabilidad
    Route::middleware('rol.consultor')->prefix('contabilidad')->group(function () {
        Route::get('/', fn () => redirect()->route('contabilidad.index'));
    });
});

// Módulo Contable (Normativa Bolivia - Ciclo Contable Completo - Exclusivo CONSULTOR)
Route::middleware(['auth', 'rol.consultor'])->prefix('contabilidad')->name('contabilidad.')->group(function () {
    Route::get('/', [ContabilidadController::class, 'index'])->name('index');
    Route::get('/balance-apertura', [ContabilidadController::class, 'balanceApertura'])->name('balance-apertura');
    Route::post('/balance-apertura', [ContabilidadController::class, 'storeBalanceApertura'])->name('balance-apertura.store');
    Route::get('/libro-diario', [ContabilidadController::class, 'libroDiario'])->name('libro-diario');
    Route::get('/asientos/crear', [ContabilidadController::class, 'createAsiento'])->name('asientos.crear');
    Route::post('/asientos', [ContabilidadController::class, 'storeAsiento'])->name('asientos.store');
    Route::post('/asientos/{asiento}/anular', [ContabilidadController::class, 'anularAsiento'])->name('asientos.anular');
    Route::get('/libro-mayor', [ContabilidadController::class, 'libroMayor'])->name('libro-mayor');
    Route::get('/sumas-saldos', [ContabilidadController::class, 'sumasSaldos'])->name('sumas-saldos');
    Route::get('/estados-financieros', [ContabilidadController::class, 'estadosFinancieros'])->name('estados-financieros');
    Route::get('/kardex-valorado', [ContabilidadController::class, 'kardexValorado'])->name('kardex-valorado');
    Route::get('/plan-cuentas', [ContabilidadController::class, 'planCuentas'])->name('plan-cuentas');
    Route::get('/plan-cuentas/crear', [ContabilidadController::class, 'createCuenta'])->name('plan-cuentas.crear');
    Route::get('/plan-cuentas/{cuenta}/editar', [ContabilidadController::class, 'editCuenta'])->name('plan-cuentas.editar');
    Route::get('/plan-cuentas/sugerir-codigo/{padre}', [ContabilidadController::class, 'sugerirCodigoCuenta'])->name('plan-cuentas.sugerir');
    Route::post('/plan-cuentas', [ContabilidadController::class, 'storeCuenta'])->name('plan-cuentas.store');
    Route::patch('/plan-cuentas/{cuenta}', [ContabilidadController::class, 'updateCuenta'])->name('plan-cuentas.update');
    Route::patch('/plan-cuentas/{cuenta}/toggle', [ContabilidadController::class, 'toggleCuenta'])->name('plan-cuentas.toggle');
    Route::get('/configuracion-empresa', [ContabilidadController::class, 'configuracionEmpresa'])->name('configuracion-empresa');
    Route::post('/configuracion-empresa', [ContabilidadController::class, 'updateConfiguracionEmpresa'])->name('configuracion-empresa.update');
    Route::post('/configuracion-empresa/firma', [ContabilidadController::class, 'updateFirma'])->name('configuracion-empresa.firma');
    Route::get('/periodos', [ContabilidadController::class, 'periodos'])->name('periodos');
    Route::patch('/periodos/{periodo}/toggle', [ContabilidadController::class, 'togglePeriodo'])->name('periodos.toggle');
});
