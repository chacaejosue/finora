@php
    $esConsultor = auth()->check() && auth()->user()->rol === 'CONSULTOR';
    $pedidosPendientesNav = auth()->check()
        ? \App\Models\Pedido::whereIn('estado', [
            'PENDIENTE',
            'RESERVADO',
            'PENDIENTE_ABASTECIMIENTO',
            'LISTO_ENTREGA',
        ])->count()
        : 0;
    $pedidosBadgeTexto = $pedidosPendientesNav > 99 ? '99+' : (string) $pedidosPendientesNav;
    $pedidosBadgeClase = $pedidosPendientesNav > 0 ? 'inline-flex' : 'hidden';
    $comprasPorPagarNav = auth()->check()
        ? \App\Models\Compra::where('estado', 'RECIBIDA')
            ->where('forma_pago', 'CREDITO')
            ->whereNull('pagada_en')
            ->count()
        : 0;
    $comprasBadgeTexto = $comprasPorPagarNav > 99 ? '99+' : (string) $comprasPorPagarNav;
    $comprasBadgeClase = $comprasPorPagarNav > 0 ? 'inline-flex' : 'hidden';
    $rutaInicioPanel = $esConsultor ? route('panel.index') : route('panel.colaborador');
    $esInicioPanel = request()->routeIs('panel', 'panel.index', 'panel.colaborador');
    $esModVentas = request()->routeIs('panel.ventas*', 'panel.pedidos*', 'panel.pagos*', 'panel.caja*');
    $esModCatalogo = request()->routeIs('panel.productos*', 'panel.inventario*', 'panel.compras*', 'panel.categorias*', 'panel.proveedores*');
    $esModContable = request()->routeIs('contabilidad.index', 'contabilidad.balance-apertura*', 'contabilidad.libro-diario*', 'contabilidad.asientos*', 'contabilidad.libro-mayor*', 'contabilidad.sumas-saldos*', 'contabilidad.estados-financieros*', 'contabilidad.kardex-valorado*', 'contabilidad.plan-cuentas*', 'contabilidad.periodos*', 'contabilidad.configuracion-empresa*', 'panel.reportes*');
    $esModClientes = request()->routeIs('panel.clientes*', 'panel.usuarios*');

    $subpaginasVentas = [];
    if ($esConsultor) {
        $subpaginasVentas[] = ['label' => 'Caja', 'route' => 'panel.caja.index', 'active' => request()->routeIs('panel.caja*'), 'icon' => 'point_of_sale'];
    }
    $subpaginasVentas[] = ['label' => 'Pedidos', 'route' => 'panel.pedidos.index', 'active' => request()->routeIs('panel.pedidos*'), 'icon' => 'shopping_bag'];
    $subpaginasVentas[] = ['label' => 'Ventas', 'route' => 'panel.ventas.index', 'active' => request()->routeIs('panel.ventas*'), 'icon' => 'receipt_long'];
    $subpaginasVentas[] = ['label' => 'Créditos y Pagos', 'route' => 'panel.pagos.index', 'active' => request()->routeIs('panel.pagos*'), 'icon' => 'payments'];

    $subpaginasCatalogo = [];
    if ($esConsultor) {
        $subpaginasCatalogo[] = ['label' => 'Categorías', 'route' => 'panel.categorias.index', 'active' => request()->routeIs('panel.categorias*'), 'icon' => 'category'];
        $subpaginasCatalogo[] = ['label' => 'Proveedores', 'route' => 'panel.proveedores.index', 'active' => request()->routeIs('panel.proveedores*'), 'icon' => 'storefront'];
    }
    $subpaginasCatalogo[] = ['label' => 'Productos', 'route' => 'panel.productos.index', 'active' => request()->routeIs('panel.productos*'), 'icon' => 'package_2'];
    $subpaginasCatalogo[] = ['label' => 'Compras', 'route' => 'panel.compras.index', 'active' => request()->routeIs('panel.compras*'), 'icon' => 'local_shipping'];
    $subpaginasCatalogo[] = ['label' => 'Existencias', 'route' => 'panel.inventario.index', 'active' => request()->routeIs('panel.inventario*'), 'icon' => 'warehouse'];

    $subpaginasContable = $esConsultor ? [
        ['label' => 'Plan de Cuentas', 'route' => 'contabilidad.plan-cuentas', 'active' => request()->routeIs('contabilidad.plan-cuentas*'), 'icon' => 'account_tree'],
        ['label' => 'Balance Apertura', 'route' => 'contabilidad.balance-apertura', 'active' => request()->routeIs('contabilidad.balance-apertura*'), 'icon' => 'flag'],
        ['label' => 'Libro Diario', 'route' => 'contabilidad.libro-diario', 'active' => request()->routeIs('contabilidad.libro-diario*', 'contabilidad.asientos*', 'contabilidad.libro-mayor*', 'contabilidad.sumas-saldos*'), 'icon' => 'menu_book'],
        ['label' => 'Estados Financieros', 'route' => 'contabilidad.estados-financieros', 'active' => request()->routeIs('contabilidad.estados-financieros*', 'contabilidad.kardex-valorado*', 'contabilidad.periodos*', 'contabilidad.configuracion-empresa*'), 'icon' => 'query_stats'],
        ['label' => 'Reportes', 'route' => 'panel.reportes.index', 'active' => request()->routeIs('panel.reportes*'), 'icon' => 'analytics'],
    ] : [];

    $subpaginasClientes = [
        ['label' => 'Cartera de Clientes', 'route' => 'panel.clientes.index', 'active' => request()->routeIs('panel.clientes*'), 'icon' => 'group'],
    ];
    if ($esConsultor) {
        $subpaginasClientes[] = ['label' => 'Usuarios', 'route' => 'panel.usuarios.index', 'active' => request()->routeIs('panel.usuarios*'), 'icon' => 'manage_accounts'];
    }

    $moduloActivoNombre = match(true) {
        $esModVentas => 'Ventas y Pedidos',
        $esModCatalogo => 'Catálogo e Inventario',
        $esModContable => 'Contabilidad',
        $esModClientes => $esConsultor ? 'Clientes y Usuarios' : 'Clientes',
        default => 'Inicio',
    };

    $subpaginasActivas = match(true) {
        $esModVentas => $subpaginasVentas,
        $esModCatalogo => $subpaginasCatalogo,
        $esModContable => $subpaginasContable,
        $esModClientes => $subpaginasClientes,
        default => [],
    };

    $subpaginaActual = match(true) {
        request()->routeIs('contabilidad.libro-mayor*') => 'Libro Mayor',
        request()->routeIs('contabilidad.sumas-saldos*') => 'Sumas y Saldos',
        request()->routeIs('contabilidad.asientos*') => 'Nuevo Asiento',
        request()->routeIs('contabilidad.kardex-valorado*') => 'Kardex Valorado',
        request()->routeIs('contabilidad.periodos*') => 'Períodos',
        request()->routeIs('contabilidad.configuracion-empresa*') => 'Empresa y Firmas',
        default => collect($subpaginasActivas)->firstWhere('active', true)['label'] ?? $moduloActivoNombre,
    };
@endphp

<!-- Barra Minimalista de Navegación del Panel -->
<div id="panelNavbarContainer" class="bg-white/90 backdrop-blur-md border-b border-slate-100 sticky top-14 z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Vista Móvil: Botón Menú (Drawer) + Selector rápido de submódulo -->
        <div class="flex md:hidden items-center justify-between gap-2 py-2">
            <button id="openPanelDrawerBtn" type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 hover:bg-cyan-50 text-[#0e1b2e] border border-slate-200/80 text-xs font-bold transition-colors cursor-pointer shrink-0 whitespace-nowrap"
                    aria-label="Abrir menú de módulos" aria-expanded="false" aria-controls="panelDrawer">
                <span class="material-symbols-outlined text-[18px] text-[#008da2]">menu</span>
                <span>Módulos</span>
                <span data-pedidos-pendientes-badge
                      class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none"
                      title="Pedidos pendientes de atención">{{ $pedidosBadgeTexto }}</span>
            </button>

            @if(count($subpaginasActivas) > 0)
                <div class="relative min-w-0">
                    <button type="button" id="mobileSubnavToggle"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-cyan-50 border border-cyan-300/80 text-[#008da2] text-xs font-bold max-w-[12.5rem] cursor-pointer whitespace-nowrap"
                            aria-expanded="false">
                        <span class="truncate">{{ $subpaginaActual }}</span>
                        <span class="material-symbols-outlined text-[16px] shrink-0">expand_more</span>
                    </button>
                    <div id="mobileSubnavMenu" class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl border border-slate-200/80 p-1.5 z-40 max-h-80 overflow-y-auto">
                        <div class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                            {{ $moduloActivoNombre }}
                        </div>
                        @foreach($subpaginasActivas as $sub)
                            <a href="{{ route($sub['route']) }}"
                               class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold border border-cyan-200/70' : 'text-slate-700 hover:bg-slate-50' }}">
                                <span class="inline-flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[16px] text-[#008da2] shrink-0">{{ $sub['icon'] }}</span>
                                    <span class="truncate">{{ $sub['label'] }}</span>
                                </span>
                                @if($sub['route'] === 'panel.pedidos.index')
                                    <span data-pedidos-pendientes-badge
                                          class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none shrink-0">{{ $pedidosBadgeTexto }}</span>
                                @elseif($sub['route'] === 'panel.compras.index')
                                    <span class="{{ $comprasBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold leading-none shrink-0" title="Compras a crédito por pagar">{{ $comprasBadgeTexto }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <span class="text-xs font-bold text-slate-600 px-2 truncate">{{ $moduloActivoNombre }}</span>
            @endif
        </div>

        <!-- Vista PC: Una sola fila minimalista con dropdowns limpios por módulo -->
        <nav class="hidden md:flex items-center justify-between gap-4 py-1.5 text-xs font-semibold" aria-label="Navegación del panel">
            <div class="flex items-center gap-1.5">
                <a href="{{ $rutaInicioPanel }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full whitespace-nowrap shrink-0 transition-all {{ $esInicioPanel ? 'bg-[#0e1b2e] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#0e1b2e] hover:bg-slate-100/80' }}">
                    <span class="material-symbols-outlined text-[16px]">space_dashboard</span>
                    <span>Inicio</span>
                </a>

                <span class="h-4 w-px bg-slate-200 mx-1"></span>

                <!-- 1. Catálogo e Inventario -->
                <div class="relative group">
                    <a href="{{ route('panel.productos.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full whitespace-nowrap shrink-0 transition-all {{ $esModCatalogo ? 'bg-[#008da2] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#0e1b2e] hover:bg-cyan-50/70' }}">
                        <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                        <span>Catálogo</span>
                        <span class="{{ $comprasBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full {{ $esModCatalogo ? 'bg-white text-amber-700' : 'bg-amber-500 text-white' }} text-[10px] font-extrabold leading-none" title="Compras a crédito por pagar">{{ $comprasBadgeTexto }}</span>
                        <span class="material-symbols-outlined text-[15px] opacity-80 transition-transform group-hover:rotate-180">expand_more</span>
                    </a>
                    <div class="opacity-0 translate-y-1.5 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 ease-out absolute left-0 top-full pt-1.5 w-52 z-40">
                        <div class="rounded-2xl bg-white shadow-xl border border-slate-200/80 p-1.5 flex flex-col gap-0.5">
                            @foreach($subpaginasCatalogo as $sub)
                                <a href="{{ route($sub['route']) }}"
                                   class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0e1b2e]' }}">
                                    <span class="inline-flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[16px] text-[#008da2]">{{ $sub['icon'] }}</span>
                                        <span>{{ $sub['label'] }}</span>
                                    </span>
                                    @if($sub['route'] === 'panel.compras.index')
                                        <span class="{{ $comprasBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold leading-none shrink-0" title="Compras a crédito por pagar">{{ $comprasBadgeTexto }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 2. Clientes y Usuarios -->
                <div class="relative group">
                    <a href="{{ route('panel.clientes.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full whitespace-nowrap shrink-0 transition-all {{ $esModClientes ? 'bg-[#008da2] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#0e1b2e] hover:bg-cyan-50/70' }}">
                        <span class="material-symbols-outlined text-[16px]">group</span>
                        <span>Clientes</span>
                        @if(count($subpaginasClientes) > 1)
                            <span class="material-symbols-outlined text-[15px] opacity-80 transition-transform group-hover:rotate-180">expand_more</span>
                        @endif
                    </a>
                    @if(count($subpaginasClientes) > 1)
                        <div class="opacity-0 translate-y-1.5 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 ease-out absolute left-0 top-full pt-1.5 w-52 z-40">
                            <div class="rounded-2xl bg-white shadow-xl border border-slate-200/80 p-1.5 flex flex-col gap-0.5">
                                @foreach($subpaginasClientes as $sub)
                                    <a href="{{ route($sub['route']) }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0e1b2e]' }}">
                                        <span class="material-symbols-outlined text-[16px] text-[#008da2]">{{ $sub['icon'] }}</span>
                                        <span>{{ $sub['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 3. Ventas -->
                <div class="relative group">
                    <a href="{{ route('panel.ventas.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full whitespace-nowrap shrink-0 transition-all {{ $esModVentas ? 'bg-[#008da2] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#0e1b2e] hover:bg-cyan-50/70' }}">
                        <span class="material-symbols-outlined text-[16px]">point_of_sale</span>
                        <span>Ventas</span>
                        <span data-pedidos-pendientes-badge
                              class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full {{ $esModVentas ? 'bg-white text-rose-600' : 'bg-rose-500 text-white' }} text-[10px] font-extrabold leading-none"
                              title="Pedidos pendientes de atención">{{ $pedidosBadgeTexto }}</span>
                        <span class="material-symbols-outlined text-[15px] opacity-80 transition-transform group-hover:rotate-180">expand_more</span>
                    </a>
                    <div class="opacity-0 translate-y-1.5 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 ease-out absolute left-0 top-full pt-1.5 w-52 z-40">
                        <div class="rounded-2xl bg-white shadow-xl border border-slate-200/80 p-1.5 flex flex-col gap-0.5">
                            @foreach($subpaginasVentas as $sub)
                                <a href="{{ route($sub['route']) }}"
                                   class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0e1b2e]' }}">
                                    <span class="inline-flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[16px] text-[#008da2]">{{ $sub['icon'] }}</span>
                                        <span>{{ $sub['label'] }}</span>
                                    </span>
                                    @if($sub['route'] === 'panel.pedidos.index')
                                        <span data-pedidos-pendientes-badge
                                              class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none shrink-0">{{ $pedidosBadgeTexto }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 4. Contabilidad (Solo Consultor) -->
                @if($esConsultor)
                    <div class="relative group">
                        <a href="{{ route('contabilidad.plan-cuentas') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full whitespace-nowrap shrink-0 transition-all {{ $esModContable ? 'bg-[#008da2] text-white font-bold shadow-xs' : 'text-slate-700 hover:text-[#0e1b2e] hover:bg-cyan-50/70' }}">
                            <span class="material-symbols-outlined text-[16px]">monitoring</span>
                            <span>Contabilidad</span>
                            <span class="material-symbols-outlined text-[15px] opacity-80 transition-transform group-hover:rotate-180">expand_more</span>
                        </a>
                        <div class="opacity-0 translate-y-1.5 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 ease-out absolute left-0 top-full pt-1.5 w-60 z-40">
                            <div class="rounded-2xl bg-white shadow-xl border border-slate-200/80 p-1.5 flex flex-col gap-0.5 max-h-[70vh] overflow-y-auto">
                                @foreach($subpaginasContable as $sub)
                                    <a href="{{ route($sub['route']) }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0e1b2e]' }}">
                                        <span class="material-symbols-outlined text-[16px] text-[#008da2]">{{ $sub['icon'] }}</span>
                                        <span>{{ $sub['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Indicador sutil de ubicación actual -->
            <div class="flex items-center gap-2 shrink-0">
                @if(count($subpaginasActivas) > 0)
                    <span class="text-[11px] font-semibold text-slate-500 hidden lg:inline whitespace-nowrap">
                        <strong class="text-[#0e1b2e]">{{ $subpaginaActual }}</strong>
                    </span>
                @endif
            </div>
        </nav>
    </div>
</div>

<!-- Drawer lateral de Finora Panel (Módulos y submódulos completos para móvil) -->
<div id="panelDrawerOverlay" class="fixed inset-0 bg-slate-900/35 backdrop-blur-xs z-40 hidden transition-opacity duration-300 opacity-0" aria-hidden="true"></div>

<aside id="panelDrawer" class="fixed inset-y-0 left-0 w-[min(19.5rem,calc(100vw-1rem))] bg-white z-50 shadow-2xl flex flex-col justify-between transform -translate-x-full transition-transform duration-300 ease-in-out border-r border-slate-100" aria-label="Navegación de módulos" aria-hidden="true">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
        <a class="inline-flex items-center gap-2.5 group" href="{{ route('panel.index') }}">
            <div class="w-9 h-9 rounded-2xl bg-cyan-50 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-6 w-auto object-contain"/>
            </div>
            <div class="flex flex-col">
                <span class="font-heading text-base font-extrabold text-[#0e1b2e] tracking-tight">Finora</span>
                <span class="text-[10px] font-semibold text-slate-400 -mt-0.5">Módulos</span>
            </div>
        </a>
        <button id="closePanelDrawerBtn" type="button" class="p-2 rounded-full text-slate-400 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Cerrar navegación">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto p-3.5 space-y-1.5" aria-label="Módulos del sistema">
        <a href="{{ $rutaInicioPanel }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $esInicioPanel ? 'bg-[#0e1b2e] text-white shadow-xs' : 'text-[#0e1b2e] hover:bg-slate-50' }}">
            <span class="material-symbols-outlined text-lg">space_dashboard</span>
            <span>Inicio del Panel</span>
        </a>

        @php
            $gruposDrawer = [
                [
                    'id' => 'catalogo',
                    'label' => 'Catálogo e Inventario',
                    'icon' => 'inventory_2',
                    'active' => $esModCatalogo,
                    'items' => $subpaginasCatalogo,
                ],
                [
                    'id' => 'clientes',
                    'label' => $esConsultor ? 'Clientes y Usuarios' : 'Clientes',
                    'icon' => 'group',
                    'active' => $esModClientes,
                    'items' => $subpaginasClientes,
                ],
                [
                    'id' => 'ventas',
                    'label' => 'Ventas y Pedidos',
                    'icon' => 'point_of_sale',
                    'active' => $esModVentas,
                    'items' => $subpaginasVentas,
                ],
            ];
            if ($esConsultor) {
                $gruposDrawer[] = [
                    'id' => 'contabilidad',
                    'label' => 'Contabilidad y Reportes',
                    'icon' => 'monitoring',
                    'active' => $esModContable,
                    'items' => $subpaginasContable,
                ];
            }
        @endphp

        @foreach($gruposDrawer as $grupo)
            <div class="rounded-2xl border border-slate-100/90 overflow-hidden bg-slate-50/40" data-drawer-group="{{ $grupo['id'] }}">
                <button type="button"
                        class="drawer-accordion-toggle w-full flex items-center justify-between gap-2 px-3.5 py-2.5 text-xs font-bold transition-colors cursor-pointer {{ $grupo['active'] ? 'bg-cyan-50/80 text-[#008da2]' : 'text-[#0e1b2e] hover:bg-slate-100/70' }}"
                        aria-expanded="{{ $grupo['active'] ? 'true' : 'false' }}">
                    <span class="inline-flex items-center gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-[18px] text-[#008da2] shrink-0">{{ $grupo['icon'] }}</span>
                        <span class="truncate">{{ $grupo['label'] }}</span>
                        @if($grupo['id'] === 'ventas')
                            <span data-pedidos-pendientes-badge
                                  class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none shrink-0">{{ $pedidosBadgeTexto }}</span>
                        @elseif($grupo['id'] === 'catalogo')
                            <span class="{{ $comprasBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold leading-none shrink-0" title="Compras a crédito por pagar">{{ $comprasBadgeTexto }}</span>
                        @endif
                    </span>
                    <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 drawer-accordion-chevron {{ $grupo['active'] ? 'rotate-180 text-[#008da2]' : '' }}">expand_more</span>
                </button>
                <div class="drawer-accordion-panel {{ $grupo['active'] ? '' : 'hidden' }} px-2 pb-2 pt-1 space-y-0.5 border-t border-slate-100/80">
                    @foreach($grupo['items'] as $sub)
                        <a href="{{ route($sub['route']) }}"
                           class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $sub['active'] ? 'bg-cyan-50 text-[#008da2] font-bold' : 'text-slate-600 hover:bg-white hover:text-[#0e1b2e]' }}">
                            <span class="inline-flex items-center gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-[16px] text-[#008da2] shrink-0">{{ $sub['icon'] }}</span>
                                <span class="truncate">{{ $sub['label'] }}</span>
                            </span>
                            @if($sub['route'] === 'panel.pedidos.index')
                                <span data-pedidos-pendientes-badge
                                      class="{{ $pedidosBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none shrink-0">{{ $pedidosBadgeTexto }}</span>
                            @elseif($sub['route'] === 'panel.compras.index')
                                <span class="{{ $comprasBadgeClase }} items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold leading-none shrink-0" title="Compras a crédito por pagar">{{ $comprasBadgeTexto }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="p-3.5 border-t border-slate-100 bg-[#f7fafd] space-y-2">
        <a href="{{ route('landing') }}" target="_blank" class="w-full flex items-center justify-between px-4 py-2 rounded-full text-xs font-bold text-[#0e1b2e] hover:text-[#008da2] bg-white border border-slate-200/80 shadow-2xs transition-all">
            <span class="inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-[#008da2]">storefront</span>
                <span>Ver Tienda Pública</span>
            </span>
            <span class="material-symbols-outlined text-xs">open_in_new</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-base">logout</span>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>

<script>
    (function() {
        if (window.__finoraPanelNavBound) return;
        window.__finoraPanelNavBound = true;

        function openPanelDrawer() {
            const drawer = document.getElementById('panelDrawer');
            const overlay = document.getElementById('panelDrawerOverlay');
            const openBtn = document.getElementById('openPanelDrawerBtn');
            if (!drawer || !overlay) return;
            overlay.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            openBtn?.setAttribute('aria-expanded', 'true');
            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                drawer.classList.remove('-translate-x-full');
            });
            document.body.style.overflow = 'hidden';
        }

        function closePanelDrawer() {
            const drawer = document.getElementById('panelDrawer');
            const overlay = document.getElementById('panelDrawerOverlay');
            const openBtn = document.getElementById('openPanelDrawerBtn');
            if (!drawer || !overlay) return;
            overlay.classList.add('opacity-0');
            drawer.classList.add('-translate-x-full');
            setTimeout(() => {
                overlay.classList.add('hidden');
                drawer.setAttribute('aria-hidden', 'true');
                openBtn?.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }, 240);
        }

        function closeMobileSubnav() {
            const subnavMenu = document.getElementById('mobileSubnavMenu');
            const subnavToggle = document.getElementById('mobileSubnavToggle');
            if (!subnavMenu || subnavMenu.classList.contains('hidden') || subnavMenu.classList.contains('is-closing')) return;
            subnavMenu.classList.add('is-closing');
            subnavToggle?.setAttribute('aria-expanded', 'false');
            setTimeout(() => {
                subnavMenu.classList.add('hidden');
                subnavMenu.classList.remove('is-closing');
            }, 240);
        }

        document.addEventListener('click', (e) => {
            if (e.target.closest('#openPanelDrawerBtn')) {
                e.preventDefault();
                openPanelDrawer();
                return;
            }
            if (e.target.closest('#closePanelDrawerBtn') || e.target.id === 'panelDrawerOverlay') {
                e.preventDefault();
                closePanelDrawer();
                return;
            }

            const accordionBtn = e.target.closest('.drawer-accordion-toggle');
            if (accordionBtn) {
                e.preventDefault();
                const group = accordionBtn.closest('[data-drawer-group]');
                const panel = group?.querySelector('.drawer-accordion-panel');
                const chevron = accordionBtn.querySelector('.drawer-accordion-chevron');
                if (!panel) return;

                const willOpen = panel.classList.contains('hidden');
                // Cerrar otros grupos para mantener el menú limpio
                document.querySelectorAll('#panelDrawer [data-drawer-group]').forEach((otherGroup) => {
                    if (otherGroup === group) return;
                    otherGroup.querySelector('.drawer-accordion-panel')?.classList.add('hidden');
                    otherGroup.querySelector('.drawer-accordion-toggle')?.setAttribute('aria-expanded', 'false');
                    otherGroup.querySelector('.drawer-accordion-chevron')?.classList.remove('rotate-180', 'text-[#008da2]');
                });

                panel.classList.toggle('hidden', !willOpen);
                accordionBtn.setAttribute('aria-expanded', String(willOpen));
                chevron?.classList.toggle('rotate-180', willOpen);
                chevron?.classList.toggle('text-[#008da2]', willOpen);
                return;
            }

            const subnavToggle = e.target.closest('#mobileSubnavToggle');
            const subnavMenu = document.getElementById('mobileSubnavMenu');
            if (subnavToggle && subnavMenu) {
                e.stopPropagation();
                const isHidden = subnavMenu.classList.contains('hidden') || subnavMenu.classList.contains('is-closing');
                if (isHidden) {
                    subnavMenu.classList.remove('hidden', 'is-closing');
                    subnavToggle.setAttribute('aria-expanded', 'true');
                } else {
                    closeMobileSubnav();
                }
                return;
            }
            if (subnavMenu && !subnavMenu.classList.contains('hidden') && !subnavMenu.contains(e.target)) {
                closeMobileSubnav();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePanelDrawer();
                closeMobileSubnav();
            }
        });

        window.addEventListener('finora:navigated', closePanelDrawer);
    })();
</script>
