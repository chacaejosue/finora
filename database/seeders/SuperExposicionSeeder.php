<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\CuentaContable;
use App\Models\Cuota;
use App\Models\DetalleCompra;
use App\Models\DetallePedido;
use App\Models\DetalleVenta;
use App\Models\LoteInventario;
use App\Models\MovimientoCaja;
use App\Models\MovimientoInventario;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\PeriodoContable;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\SesionCaja;
use App\Models\Usuario;
use App\Models\Venta;
use App\Services\CajaService;
use App\Services\ContabilidadService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperExposicionSeeder extends Seeder
{
    public function run(): void
    {
        $consultorEmail = 'consultora@finora.com';

        if (Usuario::where('email', $consultorEmail)->exists() && Producto::count() >= 10) {
            $this->command?->warn('Los datos de exposición ya parecen estar cargados.');
            $this->command?->line('Si deseas reiniciar todo desde cero, ejecuta: <comment>php artisan migrate:fresh && php artisan db:seed --class=SuperExposicionSeeder</comment>');

            return;
        }

        // 1. Plan de cuentas de Bolivia
        $this->call([
            ContabilidadBoliviaSeeder::class,
        ]);

        DB::transaction(function (): void {
            $contabilidad = app(ContabilidadService::class);
            $contabilidad->asegurarConfiguracionContable();

            // 2. Usuarios administrativos y clientes
            $consultor = $this->crearUsuario('CONSULTOR', 'consultora@finora.com', 'Maricel', 'Demo');
            $colaborador = $this->crearUsuario('COLABORADOR', 'colaborador@finora.com', 'Alex', 'Operaciones');
            $this->crearUsuario('COLABORADOR', 'camila@finora.com', 'Camila', 'Torrez');
            $clientes = $this->crearClientes();

            // 3. Período contable y Balance de Apertura
            $this->crearBalanceApertura($contabilidad, $consultor);

            // 4. Proveedores, 6 categorías y 14 productos
            $catalogo = $this->crearCatalogo();

            // 5. Compras recibidas (con inventario + lotes + asientos) y compra solicitada
            $lotes = $this->crearComprasEInventario($contabilidad, $consultor, $catalogo['proveedores'], $catalogo['productos']);

            // 6. Sesión de Caja #1 (Día anterior: abierta, con movimientos y cerrada con arqueo)
            $sesionAyer = $this->crearCajaCerradaAyer($consultor);

            // 7. Sesión de Caja #2 (Hoy: abierta y operativa para el video)
            $sesionHoy = $this->crearCajaAbiertaHoy($consultor);

            // 8. Ventas (contado, crédito con cuotas, borrador) + Pagos + Caja + Asientos
            $this->crearVentasYPagos($contabilidad, $consultor, $colaborador, $clientes, $catalogo['productos'], $lotes, $sesionAyer, $sesionHoy);

            // 9. Pedidos web en distintos estados
            $this->crearPedidos($consultor, $colaborador, $clientes, $catalogo['productos']);
        });

        $this->command?->info('SuperExposicionSeeder ejecutado con éxito: sistema poblado con plan de cuentas, balance de apertura, 6 categorías, 14 productos, clientes con cuotas, caja cerrada/abierta y asientos.');
    }

    private function crearUsuario(string $rol, string $email, string $nombre, string $apellido): Usuario
    {
        $password = 'finora123';

        return Usuario::firstOrCreate(
            ['email' => $email],
            [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'telefono' => $rol === 'CONSULTOR' ? '70000000' : '70000001',
                'password' => Hash::make($password),
                'rol' => $rol,
                'activo' => true,
            ]
        );
    }

    /**
     * @return array<int, Usuario>
     */
    private function crearClientes(): array
    {
        $clientePass = 'finora123';

        $datos = [
            ['nombre' => 'Ana', 'apellido' => 'López', 'email' => 'ana.lopez@gmail.com', 'telefono' => '71100001', 'password' => Hash::make($clientePass), 'obs' => 'Cliente frecuente con acceso al portal (/mi-cuenta), cuotas y pedidos.'],
            ['nombre' => 'Diego', 'apellido' => 'Salas', 'email' => 'diego.salas@hotmail.com', 'telefono' => '71100002', 'password' => Hash::make($clientePass), 'obs' => 'Cliente frecuente con crédito en cuotas.'],
            ['nombre' => 'Bruno', 'apellido' => 'Mendoza', 'email' => null, 'telefono' => '71100003', 'password' => null, 'obs' => 'Cliente de tienda física (sin correo registrado).'],
            ['nombre' => 'Carla', 'apellido' => 'Ríos', 'email' => 'carla.rios@gmail.com', 'telefono' => '71100004', 'password' => null, 'obs' => 'Cliente habitual de perfumería.'],
            ['nombre' => 'Elena', 'apellido' => 'Vargas', 'email' => null, 'telefono' => '71100005', 'password' => null, 'obs' => 'Cliente con venta en borrador (contacto por teléfono).'],
            ['nombre' => 'Sofía', 'apellido' => 'Gutiérrez', 'email' => null, 'telefono' => '71100006', 'password' => null, 'obs' => 'Cliente nueva de catálogo web (contacto por WhatsApp).'],
        ];

        $clientes = [];
        foreach ($datos as $dato) {
            $criterio = $dato['email'] !== null
                ? ['email' => $dato['email']]
                : ['telefono' => $dato['telefono'], 'rol' => 'CLIENTE'];

            $clientes[] = Usuario::firstOrCreate(
                $criterio,
                [
                    'nombre' => $dato['nombre'],
                    'apellido' => $dato['apellido'],
                    'telefono' => $dato['telefono'],
                    'email' => $dato['email'],
                    'rol' => 'CLIENTE',
                    'password' => $dato['password'],
                    'activo' => true,
                    'observaciones' => $dato['obs'],
                ]
            );
        }

        return $clientes;
    }

    private function crearBalanceApertura(ContabilidadService $contabilidad, Usuario $consultor): void
    {
        PeriodoContable::firstOrCreate(
            ['anio' => now()->year, 'mes' => now()->month],
            ['estado' => 'ABIERTO']
        );

        $caja = CuentaContable::where('codigo', '1.1.1.01.01')->firstOrFail();
        $banco = CuentaContable::where('codigo', '1.1.1.02.01')->firstOrFail();
        $capital = CuentaContable::where('codigo', '3.1.1.01.01')->firstOrFail();

        $contabilidad->registrarBalanceApertura([
            'fecha' => now()->subDays(10)->toDateString(),
            'glosa' => 'Balance de Apertura - Inicio de Operaciones Finora',
        ], [
            ['cuenta_contable_id' => $caja->id, 'glosa_detalle' => 'Efectivo inicial en Caja M/N', 'debe' => 3500.00, 'haber' => 0],
            ['cuenta_contable_id' => $banco->id, 'glosa_detalle' => 'Saldo inicial en Banco M/N', 'debe' => 6500.00, 'haber' => 0],
            ['cuenta_contable_id' => $capital->id, 'glosa_detalle' => 'Aporte de Capital Social', 'debe' => 0, 'haber' => 10000.00],
        ], $consultor->id);
    }

    /**
     * @return array{proveedores: array<string, Proveedor>, productos: array<string, array<string, mixed>>}
     */
    private function crearCatalogo(): array
    {
        $proveedores = [];
        foreach ([
            ['nombre' => 'Natura Cosméticos Bolivia', 'email' => 'pedidos@natura-bolivia.test', 'telefono' => '33001122'],
        ] as $dato) {
            $proveedores[$dato['nombre']] = Proveedor::firstOrCreate(['nombre' => $dato['nombre']], [...$dato, 'activo' => true]);
        }

        $categorias = [];
        foreach ([
            ['nombre' => 'Perfumería Masculina', 'descripcion' => 'Colonias y eau de parfum masculinos.'],
            ['nombre' => 'Perfumería Femenina', 'descripcion' => 'Fragancias florales, dulces y amaderadas para mujer.'],
            ['nombre' => 'Cuidado Facial', 'descripcion' => 'Limpieza, hidratación y sérums faciales.'],
            ['nombre' => 'Cuidado Corporal', 'descripcion' => 'Cremas hidratantes, aceites y jabones vegetales.'],
            ['nombre' => 'Maquillaje', 'descripcion' => 'Labiales, máscaras, bases y correctores.'],
            ['nombre' => 'Cabello', 'descripcion' => 'Shampoos, acondicionadores y óleos reparadores.'],
        ] as $dato) {
            $categorias[$dato['nombre']] = Categoria::firstOrCreate(['nombre' => $dato['nombre']], [...$dato, 'activo' => true]);
        }

        $datosProductos = [
            ['codigo' => 'NAT-64750', 'nombre' => 'Eau de Toilette Paz y Humor', 'categoria' => 'Perfumería Masculina', 'linea' => 'Humor', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 560.00, 'costo' => 350.00, 'stock' => 6, 'likes' => 34, 'vence_meses' => 24, 'desc' => 'Fragancia masculina aromática herbal de 75 ml con notas vibrantes de bergamota, geranio y cedro. Ideal para el uso diario.', 'imagen' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600&q=80'],
            ['codigo' => 'NAT-93619', 'nombre' => 'Eau de Parfum Essencial Oud', 'categoria' => 'Perfumería Masculina', 'linea' => 'Essencial', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 800.00, 'precio_oferta' => 720.00, 'en_oferta' => true, 'costo' => 500.00, 'stock' => 4, 'likes' => 29, 'vence_meses' => 30, 'desc' => 'Perfume amaderado intenso de 100 ml que combina la nobleza de la madera oud con copaíba y especias cálidas de larga duración.', 'imagen' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80'],
            ['codigo' => 'NAT-59848', 'nombre' => 'Eau de Parfum Homem Essence', 'categoria' => 'Perfumería Masculina', 'linea' => 'Homem', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 680.00, 'costo' => 430.00, 'stock' => 5, 'likes' => 21, 'vence_meses' => 28, 'desc' => 'Deo parfum masculino de 100 ml con maderas nobles, cedro, pachulí y un toque cítrico sofisticado para ocasiones especiales.', 'imagen' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=600&q=80'],
            ['codigo' => 'NAT-71001', 'nombre' => 'Eau de Toilette Biografía Clásico', 'categoria' => 'Perfumería Masculina', 'linea' => 'Biografía', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 610.00, 'costo' => 380.00, 'stock' => 0, 'likes' => 18, 'vence_meses' => 24, 'desc' => 'Clásico masculino fresco y amaderado de 100 ml con notas de salvia, nuez moscada y sándalo. Equilibrado y atemporal.', 'imagen' => 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?w=600&q=80'],
            ['codigo' => 'NAT-82104', 'nombre' => 'Luna Radiante Deo Parfum 75 ml', 'categoria' => 'Perfumería Femenina', 'linea' => 'Luna', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 590.00, 'precio_oferta' => 510.00, 'en_oferta' => true, 'costo' => 360.00, 'stock' => 8, 'likes' => 42, 'vence_meses' => 26, 'desc' => 'Chipre floral luminoso con notas de naranja amarga, flor de paramela y pachulí. Aporta frescura y elegancia todo el día.', 'imagen' => 'https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?w=600&q=80'],
            ['codigo' => 'NAT-82109', 'nombre' => 'Ilía Secreto Eau de Parfum', 'categoria' => 'Perfumería Femenina', 'linea' => 'Ilía', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 640.00, 'costo' => 400.00, 'stock' => 3, 'likes' => 15, 'vence_meses' => 22, 'desc' => 'Fragancia floral intensa y envolvente de 50 ml con muguet, jazmín, haba tonka y un toque cremoso de café arábigo.', 'imagen' => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=600&q=80'],
            ['codigo' => 'NAT-31011', 'nombre' => 'Chronos Gel Crema Antisignos', 'categoria' => 'Cuidado Facial', 'linea' => 'Chronos', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 320.00, 'precio_oferta' => 275.00, 'en_oferta' => true, 'costo' => 190.00, 'stock' => 10, 'likes' => 27, 'vence_meses' => 18, 'desc' => 'Tratamiento facial hidratante con ácido hialurónico y activos de jambú que suaviza líneas de expresión y mejora la firmeza.', 'imagen' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=600&q=80'],
            ['codigo' => 'NAT-31022', 'nombre' => 'Chronos Espuma de Limpieza Suave 150 ml', 'categoria' => 'Cuidado Facial', 'linea' => 'Chronos', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 165.00, 'costo' => 95.00, 'stock' => 14, 'likes' => 12, 'vence_meses' => 16, 'desc' => 'Espuma cremosa libre de sulfatos con betaína de cupuaçu que limpia suavemente sin resecar, manteniendo la hidratación natural.', 'imagen' => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=600&q=80'],
            ['codigo' => 'NAT-41001', 'nombre' => 'Crema Nutritiva Tododia Frambuesa', 'categoria' => 'Cuidado Corporal', 'linea' => 'Tododia', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 145.00, 'costo' => 82.00, 'stock' => 20, 'likes' => 31, 'vence_meses' => 20, 'desc' => 'Crema corporal prebiótica de 400 ml con manteca de cacao y aceite de linaza. Nutrición profunda y aroma frutal a frambuesa y pimienta rosa.', 'imagen' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=600&q=80'],
            ['codigo' => 'NAT-41005', 'nombre' => 'Caja de Jabones Tododia Avena x5', 'categoria' => 'Cuidado Corporal', 'linea' => 'Tododia', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 85.00, 'costo' => 48.00, 'stock' => 18, 'likes' => 14, 'vence_meses' => 24, 'desc' => 'Pack de 5 jabones en barra 100% vegetales de 90 g cada uno. Limpieza gentil con espuma cremosa y fragancia suave a avena.', 'imagen' => 'https://images.unsplash.com/photo-1584302179602-e4c3d3fd629d?w=600&q=80'],
            ['codigo' => 'NAT-41008', 'nombre' => 'Óleo Trifásico Ekos Maracuyá', 'categoria' => 'Cuidado Corporal', 'linea' => 'Ekos', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 210.00, 'costo' => 125.00, 'stock' => 9, 'likes' => 19, 'vence_meses' => 18, 'desc' => 'Aceite corporal trifásico de 200 ml con óleo bruto de maracuyá de la Amazonía. Hidrata la piel en la ducha y ayuda a calmar tensiones.', 'imagen' => 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?w=600&q=80'],
            ['codigo' => 'NAT-51001', 'nombre' => 'Labial Velvet Una Coral Intenso', 'categoria' => 'Maquillaje', 'linea' => 'Una', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 135.00, 'costo' => 75.00, 'stock' => 12, 'likes' => 24, 'vence_meses' => 18, 'desc' => 'Labial de acabado aterciopelado con alta pigmentación desde la primera pasada, enriquecido con manteca de tukumá y vitamina E.', 'imagen' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=600&q=80'],
            ['codigo' => 'NAT-51004', 'nombre' => 'Máscara Pestañas Secret Una', 'categoria' => 'Maquillaje', 'linea' => 'Una', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 155.00, 'precio_oferta' => 129.00, 'en_oferta' => true, 'costo' => 88.00, 'stock' => 11, 'likes' => 26, 'vence_meses' => 12, 'desc' => 'Máscara multifunción con cepillo articulable de 180° que aporta volumen extremo, alargamiento y curvatura sin grumos.', 'imagen' => 'https://images.unsplash.com/photo-1631214524020-7e18db9a8f92?w=600&q=80'],
            ['codigo' => 'NAT-61001', 'nombre' => 'Lumina Óleo Reparador Capilar', 'categoria' => 'Cabello', 'linea' => 'Lumina', 'proveedor' => 'Natura Cosméticos Bolivia', 'precio' => 175.00, 'costo' => 100.00, 'stock' => 16, 'likes' => 20, 'vence_meses' => 20, 'desc' => 'Óleo ligero de 100 ml con biotecnología Pró-teia que sella puntas abiertas, controla el frizz y protege del calor del secador.', 'imagen' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=600&q=80'],
        ];

        $productos = [];
        foreach ($datosProductos as $dato) {
            $producto = Producto::firstOrCreate(
                ['codigo' => $dato['codigo']],
                [
                    'proveedor_id' => $proveedores[$dato['proveedor']]->id,
                    'marca_linea' => $dato['linea'],
                    'categoria_id' => $categorias[$dato['categoria']]->id,
                    'nombre' => mb_strtoupper($dato['nombre'], 'UTF-8'),
                    'descripcion' => $dato['desc'],
                    'precio_venta_actual' => $dato['precio'],
                    'precio_oferta' => $dato['precio_oferta'] ?? null,
                    'en_oferta' => $dato['en_oferta'] ?? false,
                    'likes' => $dato['likes'],
                    'imagen_principal' => $dato['imagen'],
                    'publicado' => true,
                    'activo' => true,
                ]
            );
            $dato['producto'] = $producto;
            $productos[$dato['codigo']] = $dato;
        }

        return ['proveedores' => $proveedores, 'productos' => $productos];
    }

    /**
     * @param  array<string, Proveedor>  $proveedores
     * @param  array<string, array<string, mixed>>  $productos
     * @return array<string, LoteInventario>
     */
    private function crearComprasEInventario(
        ContabilidadService $contabilidad,
        Usuario $consultor,
        array $proveedores,
        array $productos
    ): array {
        $compra1 = Compra::create([
            'proveedor_id' => $proveedores['Natura Cosméticos Bolivia']->id,
            'registrado_por_usuario_id' => $consultor->id,
            'fecha_solicitud' => now()->subDays(7),
            'fecha_recepcion' => now()->subDays(5),
            'estado' => 'RECIBIDA',
            'observaciones' => 'Abastecimiento inicial Ciclo 14 Natura.',
        ]);

        $cicloActual = 'Ciclo 14/2026';
        $lotesPorCodigo = [];
        foreach ($productos as $codigo => $dato) {
            if ($dato['stock'] <= 0) {
                continue;
            }
            $detalle = DetalleCompra::create([
                'compra_id' => $compra1->id,
                'producto_id' => $dato['producto']->id,
                'cantidad' => $dato['stock'],
                'costo_unitario' => $dato['costo'],
                'ciclo_natura' => $cicloActual,
            ]);
            $lote = LoteInventario::create([
                'producto_id' => $dato['producto']->id,
                'detalle_compra_id' => $detalle->id,
                'ciclo_natura' => $cicloActual,
                'codigo_lote' => 'LOT-C14-'.substr($codigo, -4),
                'tipo_lote' => 'PROVEEDOR',
                'fecha_recepcion' => now()->subDays(5)->toDateString(),
                'fecha_vencimiento' => now()->addMonths($dato['vence_meses'] ?? 24)->toDateString(),
                'cantidad_inicial' => $dato['stock'],
                'cantidad_disponible' => $dato['stock'],
                'costo_unitario' => $dato['costo'],
                'estado' => 'DISPONIBLE',
                'observaciones' => "Lote recibido en compra #{$compra1->id} ({$cicloActual}).",
            ]);
            $lotesPorCodigo[$codigo] = $lote;
            MovimientoInventario::create([
                'producto_id' => $dato['producto']->id,
                'lote_inventario_id' => $lote->id,
                'registrado_por_usuario_id' => $consultor->id,
                'detalle_compra_id' => $detalle->id,
                'tipo' => 'ENTRADA_COMPRA',
                'cantidad' => $dato['stock'],
                'fecha' => now()->subDays(5),
                'observacion' => "Ingreso por compra #{$compra1->id} ({$lote->codigo_lote}).",
            ]);
        }
        $contabilidad->procesarRecepcionCompra($compra1->fresh('detalles.producto'));

        // Compra solicitada pendiente de recepción para mostrar en el panel
        $compraPendiente = Compra::create([
            'proveedor_id' => $proveedores['Natura Cosméticos Bolivia']->id,
            'registrado_por_usuario_id' => $consultor->id,
            'fecha_solicitud' => now()->subDay(),
            'estado' => 'SOLICITADA',
            'observaciones' => 'Reposición programada de Biografía Clásico y cremas Tododia.',
        ]);
        DetalleCompra::create([
            'compra_id' => $compraPendiente->id,
            'producto_id' => $productos['NAT-71001']['producto']->id,
            'cantidad' => 5,
            'costo_unitario' => $productos['NAT-71001']['costo'],
            'ciclo_natura' => 'Ciclo 15/2026',
        ]);

        return $lotesPorCodigo;
    }

    private function crearCajaCerradaAyer(Usuario $consultor): SesionCaja
    {
        return SesionCaja::create([
            'usuario_apertura_id' => $consultor->id,
            'usuario_cierre_id' => $consultor->id,
            'fecha_apertura' => now()->subDay()->setTime(8, 30),
            'fecha_cierre' => now()->subDay()->setTime(19, 0),
            'monto_apertura' => 500.00,
            'monto_esperado_efectivo' => 1035.00,
            'monto_real_efectivo' => 1035.00,
            'diferencia' => 0.00,
            'estado' => 'CERRADA',
            'observacion_apertura' => 'Apertura de caja jornada anterior.',
            'observacion_cierre' => 'Arqueo cuadrado sin novedades.',
        ]);
    }

    private function crearCajaAbiertaHoy(Usuario $consultor): SesionCaja
    {
        return SesionCaja::create([
            'usuario_apertura_id' => $consultor->id,
            'fecha_apertura' => now()->setTime(8, 30),
            'monto_apertura' => 500.00,
            'estado' => 'ABIERTA',
            'observacion_apertura' => 'Caja abierta del día para atención de ventas y cobranza.',
        ]);
    }

    /**
     * @param  array<int, Usuario>  $clientes
     * @param  array<string, array<string, mixed>>  $productos
     * @param  array<string, LoteInventario>  $lotes
     */
    private function crearVentasYPagos(
        ContabilidadService $contabilidad,
        Usuario $consultor,
        Usuario $colaborador,
        array $clientes,
        array $productos,
        array $lotes,
        SesionCaja $sesionAyer,
        SesionCaja $sesionHoy
    ): void {
        // 1. Venta al contado de ayer (Ana López) -> incluida en la caja cerrada de ayer
        $ventaContadoAyer = Venta::create([
            'cliente_id' => $clientes[0]->id,
            'registrado_por_usuario_id' => $consultor->id,
            'fecha' => now()->subDay()->setTime(11, 15),
            'forma_pago' => 'CONTADO',
            'estado' => 'CONFIRMADA',
            'descuento' => 0,
        ]);
        $det1 = DetalleVenta::create([
            'venta_id' => $ventaContadoAyer->id,
            'producto_id' => $productos['NAT-64750']['producto']->id,
            'cantidad' => 1,
            'precio_unitario' => $productos['NAT-64750']['precio'],
            'costo_unitario' => $productos['NAT-64750']['costo'],
        ]);
        MovimientoInventario::create([
            'producto_id' => $det1->producto_id,
            'lote_inventario_id' => $lotes['NAT-64750']->id,
            'registrado_por_usuario_id' => $consultor->id,
            'detalle_venta_id' => $det1->id,
            'tipo' => 'SALIDA_VENTA',
            'cantidad' => -1,
            'fecha' => now()->subDay()->setTime(11, 15),
            'observacion' => "Salida por venta #{$ventaContadoAyer->id}.",
        ]);
        $lotes['NAT-64750']->decrement('cantidad_disponible', 1);
        $pago1 = Pago::create([
            'venta_id' => $ventaContadoAyer->id,
            'registrado_por_usuario_id' => $consultor->id,
            'monto' => 560.00,
            'fecha' => now()->subDay()->setTime(11, 15),
            'metodo' => 'EFECTIVO',
            'estado' => 'REGISTRADO',
            'observacion' => 'Pago al contado en efectivo.',
        ]);
        MovimientoCaja::create([
            'sesion_caja_id' => $sesionAyer->id,
            'usuario_id' => $consultor->id,
            'tipo' => 'INGRESO',
            'origen' => 'VENTA',
            'metodo' => 'EFECTIVO',
            'monto' => 560.00,
            'concepto' => "Venta contado #{$ventaContadoAyer->id} - Ana López",
            'referencia_type' => Venta::class,
            'referencia_id' => $ventaContadoAyer->id,
            'fecha' => now()->subDay()->setTime(11, 15),
        ]);
        MovimientoCaja::create([
            'sesion_caja_id' => $sesionAyer->id,
            'usuario_id' => $consultor->id,
            'tipo' => 'EGRESO',
            'origen' => 'MANUAL',
            'metodo' => 'EFECTIVO',
            'monto' => 25.00,
            'concepto' => 'Envío y entrega local de pedido',
            'fecha' => now()->subDay()->setTime(16, 0),
        ]);
        $contabilidad->contabilizarVenta($ventaContadoAyer->fresh('detalles.producto', 'pagos'));

        // 2. Venta a CRÉDITO en 3 cuotas para Ana López (cuenta de cliente con acceso /mi-cuenta)
        $ventaCreditoAna = Venta::create([
            'cliente_id' => $clientes[0]->id,
            'registrado_por_usuario_id' => $consultor->id,
            'fecha' => now()->subDays(3),
            'forma_pago' => 'CREDITO',
            'numero_cuotas' => 3,
            'estado' => 'CONFIRMADA',
            'descuento' => 0,
        ]);
        foreach ([['codigo' => 'NAT-82104', 'cantidad' => 1], ['codigo' => 'NAT-41001', 'cantidad' => 1]] as $item) {
            $prod = $productos[$item['codigo']];
            $det = DetalleVenta::create([
                'venta_id' => $ventaCreditoAna->id,
                'producto_id' => $prod['producto']->id,
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $prod['precio_oferta'] ?? $prod['precio'],
                'costo_unitario' => $prod['costo'],
            ]);
            MovimientoInventario::create([
                'producto_id' => $det->producto_id,
                'lote_inventario_id' => $lotes[$item['codigo']]->id,
                'registrado_por_usuario_id' => $consultor->id,
                'detalle_venta_id' => $det->id,
                'tipo' => 'SALIDA_VENTA',
                'cantidad' => -$item['cantidad'],
                'fecha' => now()->subDays(3),
                'observacion' => "Salida por venta a crédito #{$ventaCreditoAna->id}.",
            ]);
            $lotes[$item['codigo']]->decrement('cantidad_disponible', $item['cantidad']);
        }
        $ventaCreditoAna->refresh();
        $totalAna = (float) $ventaCreditoAna->total; // 510 + 145 = 655.00
        $cuotaAna = round($totalAna / 3, 2);
        $ultimaCuotaAna = round($totalAna - ($cuotaAna * 2), 2);
        $abonoParcial = round($cuotaAna / 2, 2);

        Cuota::create(['venta_id' => $ventaCreditoAna->id, 'numero' => 1, 'monto' => $cuotaAna, 'monto_pagado' => $cuotaAna, 'fecha_vencimiento' => now()->subDays(1), 'estado' => 'PAGADA']);
        Cuota::create(['venta_id' => $ventaCreditoAna->id, 'numero' => 2, 'monto' => $cuotaAna, 'monto_pagado' => $abonoParcial, 'fecha_vencimiento' => now()->addDays(29), 'estado' => 'PARCIAL']);
        Cuota::create(['venta_id' => $ventaCreditoAna->id, 'numero' => 3, 'monto' => $ultimaCuotaAna, 'monto_pagado' => 0, 'fecha_vencimiento' => now()->addDays(59), 'estado' => 'PENDIENTE']);

        $pagoCuota1 = Pago::create([
            'venta_id' => $ventaCreditoAna->id,
            'registrado_por_usuario_id' => $consultor->id,
            'monto' => $cuotaAna,
            'fecha' => now()->subDays(2),
            'metodo' => 'QR',
            'estado' => 'REGISTRADO',
            'observacion' => 'Pago cuota #1 por QR.',
        ]);
        $pagoCuota2 = Pago::create([
            'venta_id' => $ventaCreditoAna->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'monto' => $abonoParcial,
            'fecha' => now(),
            'metodo' => 'EFECTIVO',
            'estado' => 'REGISTRADO',
            'observacion' => 'Abono parcial a cuota #2.',
        ]);
        $contabilidad->contabilizarVenta($ventaCreditoAna->fresh('detalles.producto', 'pagos'));
        $contabilidad->contabilizarPago($pagoCuota1);
        $contabilidad->contabilizarPago($pagoCuota2);

        app(CajaService::class)->registrarMovimientoOperativo(
            'INGRESO',
            'PAGO',
            'EFECTIVO',
            $abonoParcial,
            "Abono cuota venta #{$ventaCreditoAna->id} - Ana López",
            $pagoCuota2,
            $colaborador->id
        );

        // 3. Venta a crédito para Diego Salas (4 cuotas)
        $ventaCreditoDiego = Venta::create([
            'cliente_id' => $clientes[1]->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'fecha' => now()->subDays(2),
            'forma_pago' => 'CREDITO',
            'numero_cuotas' => 4,
            'estado' => 'CONFIRMADA',
            'descuento' => 0,
        ]);
        $detDiego = DetalleVenta::create([
            'venta_id' => $ventaCreditoDiego->id,
            'producto_id' => $productos['NAT-59848']['producto']->id,
            'cantidad' => 1,
            'precio_unitario' => $productos['NAT-59848']['precio'],
            'costo_unitario' => $productos['NAT-59848']['costo'],
        ]);
        MovimientoInventario::create([
            'producto_id' => $detDiego->producto_id,
            'lote_inventario_id' => $lotes['NAT-59848']->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'detalle_venta_id' => $detDiego->id,
            'tipo' => 'SALIDA_VENTA',
            'cantidad' => -1,
            'fecha' => now()->subDays(2),
            'observacion' => "Salida por venta #{$ventaCreditoDiego->id}.",
        ]);
        $lotes['NAT-59848']->decrement('cantidad_disponible', 1);
        for ($n = 1; $n <= 4; $n++) {
            Cuota::create([
                'venta_id' => $ventaCreditoDiego->id,
                'numero' => $n,
                'monto' => 170.00,
                'monto_pagado' => $n === 1 ? 170.00 : 0,
                'fecha_vencimiento' => now()->addDays(30 * ($n - 1)),
                'estado' => $n === 1 ? 'PAGADA' : 'PENDIENTE',
            ]);
        }
        $pagoDiego = Pago::create([
            'venta_id' => $ventaCreditoDiego->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'monto' => 170.00,
            'fecha' => now()->subDay(),
            'metodo' => 'TRANSFERENCIA',
            'estado' => 'REGISTRADO',
            'observacion' => 'Cuota inicial transferencia.',
        ]);
        $contabilidad->contabilizarVenta($ventaCreditoDiego->fresh('detalles.producto', 'pagos'));
        $contabilidad->contabilizarPago($pagoDiego);

        // 4. Venta de hoy en Caja #2 (abierta) por Colaborador
        $ventaHoy = Venta::create([
            'cliente_id' => $clientes[3]->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'fecha' => now(),
            'forma_pago' => 'CONTADO',
            'estado' => 'CONFIRMADA',
            'descuento' => 0,
        ]);
        $detHoy = DetalleVenta::create([
            'venta_id' => $ventaHoy->id,
            'producto_id' => $productos['NAT-51001']['producto']->id,
            'cantidad' => 2,
            'precio_unitario' => $productos['NAT-51001']['precio'],
            'costo_unitario' => $productos['NAT-51001']['costo'],
        ]);
        MovimientoInventario::create([
            'producto_id' => $detHoy->producto_id,
            'lote_inventario_id' => $lotes['NAT-51001']->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'detalle_venta_id' => $detHoy->id,
            'tipo' => 'SALIDA_VENTA',
            'cantidad' => -2,
            'fecha' => now(),
            'observacion' => "Salida por venta #{$ventaHoy->id}.",
        ]);
        $lotes['NAT-51001']->decrement('cantidad_disponible', 2);
        Pago::create([
            'venta_id' => $ventaHoy->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'monto' => 270.00,
            'fecha' => now(),
            'metodo' => 'EFECTIVO',
            'estado' => 'REGISTRADO',
            'observacion' => 'Pago contado de hoy.',
        ]);
        app(CajaService::class)->registrarMovimientoOperativo(
            'INGRESO',
            'VENTA',
            'EFECTIVO',
            270.00,
            "Venta contado #{$ventaHoy->id} - Carla Ríos",
            $ventaHoy,
            $colaborador->id
        );
        $contabilidad->contabilizarVenta($ventaHoy->fresh('detalles.producto', 'pagos'));

        // 5. Venta en BORRADOR (Elena Vargas) para mostrar edición/confirmación
        $ventaBorrador = Venta::create([
            'cliente_id' => $clientes[4]->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'fecha' => now(),
            'forma_pago' => 'CONTADO',
            'estado' => 'BORRADOR',
            'descuento' => 0,
        ]);
        DetalleVenta::create([
            'venta_id' => $ventaBorrador->id,
            'producto_id' => $productos['NAT-31011']['producto']->id,
            'cantidad' => 1,
            'precio_unitario' => $productos['NAT-31011']['precio_oferta'],
            'costo_unitario' => $productos['NAT-31011']['costo'],
        ]);
    }

    /**
     * @param  array<int, Usuario>  $clientes
     * @param  array<string, array<string, mixed>>  $productos
     */
    private function crearPedidos(Usuario $consultor, Usuario $colaborador, array $clientes, array $productos): void
    {
        // Pedido reservado para Ana López
        $p1 = Pedido::create([
            'cliente_id' => $clientes[0]->id,
            'registrado_por_usuario_id' => $colaborador->id,
            'fecha' => now()->subDay(),
            'estado' => 'RESERVADO',
            'observaciones' => 'Pedido web reservado para entrega hoy.',
        ]);
        DetallePedido::create([
            'pedido_id' => $p1->id,
            'producto_id' => $productos['NAT-61001']['producto']->id,
            'cantidad' => 1,
            'cantidad_reservada' => 1,
            'precio_acordado' => $productos['NAT-61001']['precio'],
            'estado' => 'RESERVADO',
        ]);

        // Pedido pendiente de abastecimiento (stock 0)
        $p2 = Pedido::create([
            'cliente_id' => $clientes[2]->id,
            'registrado_por_usuario_id' => $consultor->id,
            'fecha' => now()->subDays(2),
            'estado' => 'PENDIENTE_ABASTECIMIENTO',
            'observaciones' => 'Cliente espera llegada de Biografía Clásico.',
        ]);
        DetallePedido::create([
            'pedido_id' => $p2->id,
            'producto_id' => $productos['NAT-71001']['producto']->id,
            'cantidad' => 1,
            'cantidad_reservada' => 0,
            'precio_acordado' => $productos['NAT-71001']['precio'],
            'estado' => 'PENDIENTE',
        ]);

        // Pedido nuevo web pendiente
        $p3 = Pedido::create([
            'cliente_id' => $clientes[5]->id,
            'fecha' => now(),
            'estado' => 'PENDIENTE',
            'observaciones' => 'Solicitado desde catálogo web.',
        ]);
        DetallePedido::create([
            'pedido_id' => $p3->id,
            'producto_id' => $productos['NAT-51004']['producto']->id,
            'cantidad' => 2,
            'cantidad_reservada' => 0,
            'precio_acordado' => $productos['NAT-51004']['precio_oferta'],
            'estado' => 'PENDIENTE',
        ]);
    }
}
