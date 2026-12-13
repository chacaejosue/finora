<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Panel</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>

    <!-- Tipografías de Google -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- Iconos Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-[#008da2] selection:text-white flex flex-col min-h-screen">

    <!-- Barra de navegación superior minimalista (Estilo Landing) -->
    <header class="bg-white/85 backdrop-blur-md border-b border-slate-100 sticky top-0 z-30 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-2">
            <!-- Marca Finora -->
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <a class="inline-flex items-center gap-2.5 sm:gap-3 group min-w-0" href="{{ route('panel.index') }}">
                    <div class="relative w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center shrink-0">
                        <img
                            src="{{ asset('images/branding/finora-isotipo.svg') }}"
                            alt="Finora"
                            class="h-8 sm:h-9 w-auto object-contain group-hover:scale-105 transition-transform duration-300"
                        />
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-heading text-lg sm:text-xl font-extrabold tracking-tight text-[#0e1b2e] truncate">Finora</span>
                        <span class="text-[10px] font-semibold text-slate-400 -mt-1 tracking-wide hidden sm:block">
                            {{ $usuario->rol === 'CONSULTOR' ? 'Panel del Consultor' : 'Panel del Colaborador' }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Acciones de usuario -->
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <!-- Contenido Principal -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

        <!-- Hero Minimalista (Mismo diseño que Landing) -->
        <section class="hero-gradient rounded-3xl p-6 sm:p-10 border border-white shadow-soft relative overflow-hidden">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-xs text-[#008da2] text-xs font-bold px-3.5 py-1.5 rounded-full shadow-2xs border border-cyan-100">
                        <span class="w-2 h-2 rounded-full bg-[#008da2] animate-pulse"></span>
                        {{ $usuario->rol === 'CONSULTOR' ? 'Panel del Consultor' : 'Panel Comercial' }}
                    </span>

                    <h1 class="font-heading text-2xl sm:text-4xl font-extrabold tracking-tight text-[#0e1b2e] leading-tight">
                        ¡{{ $usuario->persona->saludo }}, {{ mb_convert_case($usuario->persona->nombre, MB_CASE_TITLE, 'UTF-8') }}!
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        @if ($usuario->rol === 'CONSULTOR')
                            Controla ventas, inventario, contabilidad y clientes desde un solo lugar.
                        @else
                            Gestiona ventas, pedidos, inventario y cobros.
                        @endif
                    </p>
                </div>

                <!-- Acciones Rápidas en Píldoras -->
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('panel.ventas.create') }}"
                       class="btn-bounce inline-flex items-center gap-2 bg-[#008da2] hover:bg-[#007c91] text-white font-bold px-6 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                        <span>Nueva Venta</span>
                    </a>
                    <a href="{{ route('panel.productos.create') }}"
                       class="btn-bounce inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-[#0e1b2e] font-bold px-5 py-3.5 rounded-full border border-slate-200/80 shadow-2xs transition-all text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[18px] text-[#008da2]">add_box</span>
                        <span>Nuevo Producto</span>
                    </a>
                </div>
            </div>
        </section>

        @if (! empty($guiaInicial))
        @php
            $pasoActual = collect($guiaInicial['pasos'])->firstWhere('actual', true);
        @endphp
        <!-- Guía de Puesta en Marcha (Equilibrada y Minimalista) -->
        <section id="guiaPuestaEnMarcha" class="finora-reveal bg-white rounded-3xl p-5 sm:p-6 border border-cyan-100/80 shadow-soft space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-heading font-extrabold text-base sm:text-lg text-[#0e1b2e]">
                        Primeros pasos para empezar
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Configura tu negocio en orden antes de registrar ventas.
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-full border border-slate-100">
                        <span class="text-[11px] font-bold text-[#008da2]">{{ $guiaInicial['completados'] }}/{{ $guiaInicial['total'] }}</span>
                        <div class="w-16 h-1.5 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full rounded-full bg-[#008da2] transition-all duration-500" style="width: {{ $guiaInicial['porcentaje'] }}%"></div>
                        </div>
                    </div>
                    <button type="button" onclick="window.localStorage.setItem('finora-ocultar-guia', '1'); document.getElementById('guiaPuestaEnMarcha')?.remove();" class="text-[11px] font-semibold text-slate-400 hover:text-slate-600 transition-colors cursor-pointer" title="Ocultar guía">
                        Ocultar
                    </button>
                </div>
            </div>
            <script>
                if (window.localStorage.getItem('finora-ocultar-guia') === '1') {
                    document.getElementById('guiaPuestaEnMarcha')?.remove();
                }
            </script>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                @foreach ($guiaInicial['pasos'] as $index => $paso)
                    <a href="{{ $paso['completado'] ? ($paso['url_revisar'] ?? $paso['url']) : $paso['url'] }}"
                       class="flex items-center gap-2 px-3 py-2.5 rounded-2xl border text-xs transition-all {{ $paso['completado'] ? 'bg-emerald-50/50 border-emerald-200/70 text-emerald-800 hover:bg-emerald-50' : ($paso['actual'] ? 'bg-cyan-50/80 border-[#008da2] text-[#0e1b2e] font-bold shadow-2xs' : 'bg-slate-50/70 border-slate-200/60 text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100/70') }}">
                        <span class="w-5 h-5 rounded-full text-[10px] font-extrabold flex items-center justify-center shrink-0 {{ $paso['completado'] ? 'bg-emerald-500 text-white' : ($paso['actual'] ? 'bg-[#008da2] text-white' : 'bg-slate-200 text-slate-600') }}">
                            @if ($paso['completado'])
                                <span class="material-symbols-outlined text-[13px]">check</span>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </span>
                        <span class="truncate">{{ $paso['titulo'] }}</span>
                    </a>
                @endforeach
            </div>

            @if ($pasoActual)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100">
                    <p class="text-xs text-slate-600">
                        <span class="font-bold text-[#008da2]">Siguiente:</span>
                        <span class="font-semibold text-[#0e1b2e]">{{ $pasoActual['titulo'] }}</span>
                        <span class="text-slate-400 mx-1">&mdash;</span>
                        <span>{{ $pasoActual['descripcion'] }}</span>
                    </p>
                    <a href="{{ $pasoActual['url'] }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold shadow-xs transition-colors shrink-0">
                        <span>{{ $pasoActual['cta'] }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            @endif
        </section>
        @endif

        <!-- Tarjetas de Métricas Clave (KPIs Minimalistas) -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Cuentas por Cobrar -->
            <a href="{{ route('panel.pagos.index') }}"
               class="bg-white rounded-3xl p-5 border border-slate-100 hover:border-amber-200/80 shadow-soft hover:shadow-md transition-all group flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                        </div>
                        <span class="text-xs font-bold text-slate-500">Por Cobrar</span>
                    </div>
                    <span class="material-symbols-outlined text-[16px] text-slate-300 group-hover:text-amber-600 group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                </div>
                <div>
                    <div class="text-2xl sm:text-[26px] font-black text-[#0e1b2e] font-heading tracking-tight">
                        @money($cobrosPendientesMes ?? 0)
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Cobros pendientes del mes</p>
                </div>
            </a>

            <!-- Ganancia del Mes -->
            <a href="{{ route('panel.reportes.index') }}"
               class="bg-white rounded-3xl p-5 border border-slate-100 hover:border-emerald-200/80 shadow-soft hover:shadow-md transition-all group flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">trending_up</span>
                        </div>
                        <span class="text-xs font-bold text-slate-500">Ganancia del Mes</span>
                    </div>
                    <span class="material-symbols-outlined text-[16px] text-slate-300 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                </div>
                <div>
                    <div class="text-2xl sm:text-[26px] font-black text-emerald-600 font-heading tracking-tight">
                        @money($gananciaEstimadaMes ?? 0)
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">{{ ($detallesSinCosto ?? 0) > 0 ? 'Solo ítems con costo registrado' : 'Margen neto confirmado' }}</p>
                </div>
            </a>

            <!-- Alerta de Morosidad -->
            <a href="{{ route('panel.clientes.index') }}"
               class="bg-white rounded-3xl p-5 border border-slate-100 hover:border-rose-200/80 shadow-soft hover:shadow-md transition-all group flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">timer_off</span>
                        </div>
                        <span class="text-xs font-bold text-slate-500">Morosidad</span>
                    </div>
                    <span class="material-symbols-outlined text-[16px] text-slate-300 group-hover:text-rose-600 group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                </div>
                <div>
                    <div class="text-2xl sm:text-[26px] font-black {{ ($cuotasVencidasCount ?? 0) > 0 ? 'text-rose-600' : 'text-[#0e1b2e]' }} font-heading tracking-tight">
                        {{ $cuotasVencidasCount ?? 0 }} {{ ($cuotasVencidasCount ?? 0) === 1 ? 'venta' : 'ventas' }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Con cuotas vencidas impagas</p>
                </div>
            </a>

            <!-- Stock Crítico -->
            <a href="{{ route('panel.inventario.index', ['stock_critico' => 1]) }}"
               class="bg-white rounded-3xl p-5 border border-slate-100 hover:border-cyan-200/80 shadow-soft hover:shadow-md transition-all group flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-cyan-50 text-[#008da2] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">inventory</span>
                        </div>
                        <span class="text-xs font-bold text-slate-500">Stock Crítico</span>
                    </div>
                    <span class="material-symbols-outlined text-[16px] text-slate-300 group-hover:text-[#008da2] group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                </div>
                <div>
                    <div class="text-2xl sm:text-[26px] font-black {{ ($stockCriticoCount ?? 0) > 0 ? 'text-amber-600' : 'text-[#0e1b2e]' }} font-heading tracking-tight">
                        {{ $stockCriticoCount ?? 0 }} {{ ($stockCriticoCount ?? 0) === 1 ? 'producto' : 'productos' }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Existencias &le; 3 unidades</p>
                </div>
            </a>
        </section>

        <!-- Últimas Ventas y Operaciones Recientes -->
        @if (isset($ultimasVentas) && $ultimasVentas->isNotEmpty())
            <section class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-soft space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-finora-navy">Últimas Ventas Registradas</h3>
                        <p class="text-xs text-slate-500">Acceso rápido a las transacciones más recientes.</p>
                    </div>
                    <a href="{{ route('panel.ventas.index') }}" class="text-xs font-bold text-finora-blue hover:underline">
                        Ver todas las ventas &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs divide-y divide-slate-100">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase">
                            <tr>
                                <th class="py-2.5 px-3"># Venta</th>
                                <th class="py-2.5 px-3">Cliente</th>
                                <th class="py-2.5 px-3">Fecha</th>
                                <th class="py-2.5 px-3">Modalidad</th>
                                <th class="py-2.5 px-3 text-right">Total</th>
                                <th class="py-2.5 px-3 text-center">Estado</th>
                                <th class="py-2.5 px-3 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($ultimasVentas as $uv)
                                <tr>
                                    <td class="py-3 px-3 font-bold text-finora-navy">#{{ $uv->id }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-700">
                                        {{ $uv->cliente->persona->nombre }} {{ $uv->cliente->persona->apellido }}
                                    </td>
                                    <td class="py-3 px-3 text-slate-500">{{ $uv->fecha ? $uv->fecha->format('d/m/Y') : '-' }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $uv->forma_pago === 'CREDITO' ? 'bg-purple-50 text-purple-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $uv->forma_pago }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-extrabold text-finora-navy">@money($uv->total)</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $uv->estado === 'CONFIRMADA' ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                            {{ \App\Support\EstadoLabel::format($uv->estado) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <a href="{{ route('panel.ventas.show', $uv) }}" class="inline-flex items-center gap-1 text-xs font-bold text-finora-blue hover:underline">
                                            Ver ficha &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

    </main>

@include('partials.panel-footer')

</body>
</html>
