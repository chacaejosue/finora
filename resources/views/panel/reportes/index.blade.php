<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finora | Reportes</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}">
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased flex flex-col min-h-screen dark:bg-slate-950 dark:text-slate-100">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90 dark:border-slate-700 dark:bg-slate-900/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-3">
            <a class="inline-flex items-center gap-3 group min-w-0" href="{{ route('panel.index') }}">
                <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform">
                </div>
                <span class="min-w-0">
                    <span class="block truncate font-heading text-lg font-extrabold tracking-tight text-finora-navy leading-tight">Finora</span>
                    <span class="hidden text-[10px] font-medium tracking-wide text-slate-400 -mt-0.5 sm:block">Reportes</span>
                </span>
            </a>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 mx-auto w-full min-w-0 max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <!-- Encabezado Minimalista + Exportar CSV -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Reportes Comerciales</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Rentabilidad, ventas, cobranza y rendimiento de productos.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                <a href="{{ route('contabilidad.periodos') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600 transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Períodos Contables</span>
                </a>
                <a href="{{ route('panel.reportes.exportar', ['desde' => $desde, 'hasta' => $hasta]) }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-white border border-slate-200 hover:border-[#008da2] text-xs font-bold text-[#0e1b2e] hover:text-[#008da2] shadow-2xs transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    <span>Exportar CSV</span>
                </a>
            </div>
        </div>

        <!-- Filtro de Fechas Alineado -->
        <form method="GET" action="{{ route('panel.reportes.index') }}" class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-100 shadow-soft flex flex-col sm:flex-row sm:items-end gap-3">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="desde" class="block text-[11px] font-bold text-slate-500 mb-1">Desde</label>
                    <input type="date" id="desde" name="desde" value="{{ $desde }}" class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                </div>
                <div>
                    <label for="hasta" class="block text-[11px] font-bold text-slate-500 mb-1">Hasta</label>
                    <input type="date" id="hasta" name="hasta" value="{{ $hasta }}" class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                </div>
            </div>
            <button type="submit" class="btn-bounce inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-[#0e1b2e] hover:bg-slate-800 text-white text-xs font-bold transition-colors cursor-pointer shrink-0">
                <span class="material-symbols-outlined text-[16px]">refresh</span>
                <span>Actualizar</span>
            </button>
        </form>

        <!-- Tira Compacta de Indicadores Clave -->
        @php
            $totalTx = max(1, (int) $ventasContado + (int) $ventasCredito);
            $pctContado = round(($ventasContado / $totalTx) * 100);
            $pctCredito = 100 - $pctContado;
            $baseVentas = max(1, (float) $totalVentas);
            $pctCosto = min(100, round(((float) $costoVentas / $baseVentas) * 100));
            $pctGanancia = max(0, 100 - $pctCosto);
            $pctCobrado = min(100, round(((float) $totalCobrado / $baseVentas) * 100));
            $maxImporteProd = max(1, (float) ($productosMasVendidos->max('importe') ?? 1));
            $maxImporteCat = max(1, (float) ($ventasPorCategoria->max('importe') ?? 1));
            $maxTotalCliente = max(1, (float) ($topClientes->max('total') ?? 1));
        @endphp

        <section class="grid min-w-0 grid-cols-2 lg:grid-cols-4 gap-3">
            <article class="bg-white rounded-2xl border border-slate-100 px-4 py-3.5 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Ventas del Periodo</span>
                    <span class="material-symbols-outlined text-base text-[#008da2]">point_of_sale</span>
                </div>
                <p class="mt-1 text-xl font-heading font-black text-[#0e1b2e]">@money($totalVentas)</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Ticket prom: <strong class="text-[#0e1b2e]">@money($ticketPromedio)</strong></p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-100 px-4 py-3.5 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Ganancia Neta</span>
                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">+{{ $margenRentabilidad }}%</span>
                </div>
                <p class="mt-1 text-xl font-heading font-black text-emerald-600">@money($gananciaReal)</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Costo mercadería: @money($costoVentas)</p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-100 px-4 py-3.5 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Cobrado vs Pendiente</span>
                    <span class="rounded-full bg-cyan-50 px-2 py-0.5 text-[10px] font-extrabold text-[#008da2]">{{ $totalVentas > 0 ? $pctCobrado : 0 }}%</span>
                </div>
                <p class="mt-1 text-xl font-heading font-black text-[#0e1b2e]">@money($totalCobrado)</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Por cobrar: <strong class="text-amber-600">@money($saldoPendientePeriodo)</strong></p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-100 px-4 py-3.5 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Operaciones</span>
                    <span class="material-symbols-outlined text-base text-slate-500">receipt_long</span>
                </div>
                <p class="mt-1 text-xl font-heading font-black text-[#0e1b2e]">{{ $ventas->count() }} <span class="text-xs font-semibold text-slate-400">ventas</span></p>
                <p class="mt-0.5 text-[11px] text-slate-500">{{ $pedidosPendientes }} pedidos · {{ $clientesConSaldo }} con deuda</p>
            </article>
        </section>

        <!-- Fila Principal de Gráficos: Evolución Temporal (8 cols) + Ventas por Categoría (4 cols) -->
        <div class="grid gap-5 lg:grid-cols-12">
            <!-- Gráfico de Área y Línea: Evolución Diaria -->
            <section class="lg:col-span-8 bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Evolución Diaria: Ventas vs Ganancia</h2>
                        <p class="text-[11px] text-slate-400">Tendencia de ingresos y utilidad neta por día</p>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] font-bold">
                        <span class="inline-flex items-center gap-1.5 text-[#0e1b2e]">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#008da2]"></span> Ventas
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-emerald-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Ganancia
                        </span>
                    </div>
                </div>

                @if ($ventasPorDia->count() > 0)
                    @php
                        $svgW = 640;
                        $svgH = 190;
                        $padL = 16;
                        $padR = 16;
                        $padT = 16;
                        $padB = 28;
                        $plotW = $svgW - $padL - $padR;
                        $plotH = $svgH - $padT - $padB;
                        $maxY = max(1, (float) $ventasPorDia->max('ventas'));
                        $nDias = $ventasPorDia->count();

                        $ptsVentas = [];
                        $ptsGanancia = [];
                        foreach ($ventasPorDia as $idx => $dia) {
                            $x = $nDias === 1
                                ? $padL + ($plotW / 2)
                                : $padL + ($idx / ($nDias - 1)) * $plotW;
                            $yV = $padT + $plotH - (($dia['ventas'] / $maxY) * $plotH);
                            $yG = $padT + $plotH - (($dia['ganancia'] / $maxY) * $plotH);
                            $ptsVentas[] = ['x' => round($x, 1), 'y' => round($yV, 1), 'dia' => $dia];
                            $ptsGanancia[] = ['x' => round($x, 1), 'y' => round($yG, 1), 'dia' => $dia];
                        }
                        $polyVentas = collect($ptsVentas)->map(fn($p) => "{$p['x']},{$p['y']}")->implode(' ');
                        $polyGanancia = collect($ptsGanancia)->map(fn($p) => "{$p['x']},{$p['y']}")->implode(' ');
                        $areaVentas = $nDias > 1
                            ? "{$padL}," . ($padT + $plotH) . " {$polyVentas} " . end($ptsVentas)['x'] . "," . ($padT + $plotH)
                            : '';
                        $labelStep = max(1, (int) ceil($nDias / 7));
                    @endphp
                    <div class="w-full overflow-hidden">
                        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-48 sm:h-52" role="img" aria-label="Evolución diaria de ventas y ganancia">
                            <defs>
                                <linearGradient id="gradVentasFinora" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#00c1de" stop-opacity="0.28"/>
                                    <stop offset="100%" stop-color="#00c1de" stop-opacity="0.01"/>
                                </linearGradient>
                            </defs>
                            <!-- Líneas guía horizontales -->
                            @for ($g = 0; $g <= 3; $g++)
                                @php $gy = round($padT + ($g / 3) * $plotH, 1); @endphp
                                <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-dasharray="4 4" stroke-width="1"/>
                            @endfor

                            @if ($nDias > 1)
                                <polygon points="{{ $areaVentas }}" fill="url(#gradVentasFinora)"/>
                                <polyline points="{{ $polyVentas }}" fill="none" stroke="#00c1de" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="{{ $polyGanancia }}" fill="none" stroke="#10b981" stroke-width="2.25" stroke-dasharray="5 3" stroke-linecap="round" stroke-linejoin="round"/>
                            @endif

                            <!-- Puntos con tooltip nativo -->
                            @foreach ($ptsVentas as $idx => $p)
                                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="4" fill="#ffffff" stroke="#00c1de" stroke-width="2.5">
                                    <title>{{ $p['dia']['label'] }}: Ventas Bs {{ number_format($p['dia']['ventas'], 2) }} ({{ $p['dia']['cantidad'] }} tx)</title>
                                </circle>
                                <circle cx="{{ $ptsGanancia[$idx]['x'] }}" cy="{{ $ptsGanancia[$idx]['y'] }}" r="3.5" fill="#10b981" stroke="#ffffff" stroke-width="1.5">
                                    <title>{{ $p['dia']['label'] }}: Ganancia Bs {{ number_format($p['dia']['ganancia'], 2) }}</title>
                                </circle>
                                @if ($idx % $labelStep === 0 || $idx === $nDias - 1)
                                    <text x="{{ $p['x'] }}" y="{{ $svgH - 6 }}" text-anchor="middle" fill="#94a3b8" font-size="10" font-weight="600">{{ $p['dia']['label'] }}</text>
                                @endif
                            @endforeach
                        </svg>
                    </div>
                @else
                    <div class="h-48 flex flex-col items-center justify-center text-xs text-slate-400">
                        <span class="material-symbols-outlined text-3xl text-slate-300 mb-1">show_chart</span>
                        <span>No hay ventas registradas en este periodo para graficar.</span>
                    </div>
                @endif

                <!-- Tira de Indicadores de Salud Comercial -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 mt-2 border-t border-slate-100">
                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="font-semibold text-slate-500">Margen neto</span>
                            <span class="font-extrabold text-emerald-600">{{ $totalVentas > 0 ? $pctGanancia : 0 }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden flex">
                            <div class="h-full bg-slate-300" style="width: {{ $totalVentas > 0 ? $pctCosto : 0 }}%"></div>
                            <div class="h-full bg-emerald-500" style="width: {{ $totalVentas > 0 ? $pctGanancia : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="font-semibold text-slate-500">Cobranza efectiva</span>
                            <span class="font-extrabold text-[#008da2]">{{ $totalVentas > 0 ? $pctCobrado : 0 }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full bg-[#008da2] rounded-full" style="width: {{ $totalVentas > 0 ? $pctCobrado : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="font-semibold text-slate-500">Contado / Crédito</span>
                            <span class="font-extrabold text-[#0e1b2e]">{{ $pctContado }}% / {{ $pctCredito }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden flex">
                            <div class="h-full bg-[#008da2]" style="width: {{ $ventasContado + $ventasCredito > 0 ? $pctContado : 0 }}%"></div>
                            <div class="h-full bg-finora-royal" style="width: {{ $ventasContado + $ventasCredito > 0 ? $pctCredito : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Ventas por Categoría (Barras Horizontales) -->
            <section class="lg:col-span-4 bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft flex flex-col justify-between">
                <div>
                    <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Ventas por Categoría</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5 mb-4">Participación en ingresos del periodo</p>

                    <div class="space-y-3.5">
                        @forelse ($ventasPorCategoria as $cat)
                            @php
                                $anchoCat = round(((float) $cat->importe / $maxImporteCat) * 100);
                                $pctCatTotal = $totalVentas > 0 ? round(((float) $cat->importe / $totalVentas) * 100, 1) : 0;
                            @endphp
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-bold text-[#0e1b2e] truncate">{{ $cat->nombre }}</span>
                                    <span class="shrink-0 font-mono font-bold text-slate-700">@money($cat->importe) <span class="text-[10px] text-slate-400">({{ $pctCatTotal }}%)</span></span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#0e1b2e] to-[#00c1de]" style="width: {{ $anchoCat }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-10 text-center text-xs text-slate-400">Sin datos de categorías.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        <!-- Segunda Fila de Gráficos: Top Productos (6 cols) + Top Clientes (6 cols) -->
        <div class="grid gap-5 lg:grid-cols-2">
            <!-- Top Productos Más Vendidos -->
            <section class="bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Top Productos Más Vendidos</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Ingresos y ganancia generada</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @forelse ($productosMasVendidos->take(6) as $producto)
                        @php
                            $anchoBarra = round(((float) $producto->importe / $maxImporteProd) * 100);
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="font-bold text-[#0e1b2e] truncate">{{ $producto->nombre }}</span>
                                <span class="shrink-0 font-bold text-[#0e1b2e]">
                                    {{ $producto->unidades }} u. · @money($producto->importe)
                                    @if (($producto->ganancia ?? 0) > 0)
                                        <span class="text-emerald-600 text-[11px]">(+@money($producto->ganancia))</span>
                                    @endif
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#00c1de] to-[#008da2]" style="width: {{ $anchoBarra }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-slate-400">No hay ventas confirmadas en este periodo.</p>
                    @endforelse
                </div>
            </section>

            <!-- Top Clientes del Periodo -->
            <section class="bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Principales Clientes</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Mayor volumen de compra en el periodo</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @forelse ($topClientes as $cli)
                        @php
                            $anchoCli = round(($cli['total'] / $maxTotalCliente) * 100);
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="font-bold text-[#0e1b2e] truncate">{{ $cli['nombre'] }}</span>
                                <span class="shrink-0 font-bold text-slate-700">{{ $cli['compras'] }} compras · <strong class="text-[#0e1b2e]">@money($cli['total'])</strong></span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500" style="width: {{ $anchoCli }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-slate-400">No hay clientes registrados en este periodo.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Resumen Contable y Monitor Fiscal (ex Resumen Contable integrado en Reportes) -->
        <section class="bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Situación Contable y Fiscal (Ley 843)</h2>
                    <p class="text-[11px] text-slate-400">Saldos aprobados del libro mayor y posición tributaria IVA / IT</p>
                </div>
                <a href="{{ route('contabilidad.estados-financieros') }}" class="text-xs font-bold text-[#008da2] hover:underline">
                    Ver Estados Financieros &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-2xl bg-slate-50/80 border border-slate-100 px-4 py-3">
                    <span class="text-[11px] font-bold text-slate-400 block">Total Activo</span>
                    <span class="text-base font-heading font-black text-[#0e1b2e] font-mono">@money($totalActivoContable)</span>
                </div>
                <div class="rounded-2xl bg-slate-50/80 border border-slate-100 px-4 py-3">
                    <span class="text-[11px] font-bold text-slate-400 block">Total Pasivo</span>
                    <span class="text-base font-heading font-black text-rose-600 font-mono">@money($totalPasivoContable)</span>
                </div>
                <div class="rounded-2xl bg-slate-50/80 border border-slate-100 px-4 py-3">
                    <span class="text-[11px] font-bold text-slate-400 block">Patrimonio Neto</span>
                    <span class="text-base font-heading font-black text-[#0e1b2e] font-mono">@money($patrimonioNetoContable)</span>
                </div>
                <div class="rounded-2xl bg-slate-50/80 border border-slate-100 px-4 py-3">
                    <span class="text-[11px] font-bold text-slate-400 block">Resultado Contable</span>
                    <span class="text-base font-heading font-black font-mono {{ $resultadoContable >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">@money($resultadoContable)</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                <div class="flex items-center justify-between rounded-2xl border border-cyan-100 bg-cyan-50/40 px-4 py-2.5 text-xs">
                    <span class="font-bold text-[#008da2]">Crédito Fiscal IVA (13%)</span>
                    <span class="font-mono font-extrabold text-[#0e1b2e]">@money($saldoIvaCredito)</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl border border-rose-100 bg-rose-50/40 px-4 py-2.5 text-xs">
                    <span class="font-bold text-rose-700">Débito Fiscal IVA (13%)</span>
                    <span class="font-mono font-extrabold text-[#0e1b2e]">@money($saldoIvaDebito)</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl border border-amber-100 bg-amber-50/40 px-4 py-2.5 text-xs">
                    <span class="font-bold text-amber-800">IT por Pagar (3%)</span>
                    <span class="font-mono font-extrabold text-[#0e1b2e]">@money($saldoItPeriodo)</span>
                </div>
            </div>
        </section>

        <!-- Stock Bajo (si existe) + Ventas del Periodo -->
        @if ($stockBajo->isNotEmpty())
            <section class="bg-white rounded-3xl border border-slate-100 p-6 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Alertas de Stock Bajo</h2>
                    <a href="{{ route('panel.inventario.index') }}" class="text-xs font-bold text-[#008da2] hover:underline">Ver inventario &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach ($stockBajo as $producto)
                        <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-2xl bg-slate-50/80 border border-slate-100 text-xs">
                            <span class="font-semibold text-[#0e1b2e] truncate">{{ $producto->nombre }}</span>
                            <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">{{ $producto->movimientos_inventario_sum_cantidad ?? 0 }} u.</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="finora-data-card overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-soft">
            <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">Ventas del Periodo</h2>
                <span class="text-xs font-bold text-slate-400">{{ $ventas->count() }} registros</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-xs">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr><th class="px-5 py-3">Venta</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3">Cliente</th><th class="px-5 py-3">Pago</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3 text-right">Saldo</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[#0e1b2e]">
                        @forelse ($ventas as $venta)
                            <tr class="hover:bg-slate-50/70 transition-colors"><td class="px-5 py-3 font-bold">#{{ $venta->id }}</td><td class="px-5 py-3 text-slate-500">{{ $venta->fecha?->format('d/m/Y') }}</td><td class="px-5 py-3 font-semibold">{{ $venta->cliente?->persona?->nombre ?? '—' }}</td><td class="px-5 py-3">{{ $venta->forma_pago }}</td><td class="px-5 py-3 text-right font-extrabold">@money($venta->total)</td><td class="px-5 py-3 text-right font-semibold {{ $venta->saldo_pendiente > 0 ? 'text-rose-600' : 'text-emerald-600' }}">@money($venta->saldo_pendiente)</td></tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">No hay ventas para mostrar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
