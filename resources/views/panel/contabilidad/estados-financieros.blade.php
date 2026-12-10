<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Estados Financieros</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Estados Financieros</span>
                    </div>
                </a>
            </div>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Estados Financieros',
            'subtitulo' => 'Estado de Resultados y Balance General con cálculo de IUE (25%).',
            'accionBoton' => '<button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">print</span>Imprimir</button>'
        ])

        <!-- Selector de Periodo de Evaluación -->
        <div class="bg-white p-4 rounded-3xl border border-slate-100 mb-6 shadow-soft print:hidden">
            <form method="GET" action="{{ route('contabilidad.estados-financieros') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Periodo Desde</label>
                    <input type="date" name="fecha_desde" value="{{ $fechaDesde }}" class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Periodo Hasta</label>
                    <input type="date" name="fecha_hasta" value="{{ $fechaHasta }}" class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                </div>
                <button type="submit" class="px-5 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-xs hover:shadow-sm transition-all cursor-pointer">
                    Actualizar Estados
                </button>
            </form>
        </div>

        <!-- Pestañas de Selección entre Estado de Resultados y Balance General -->
        <div class="flex items-center gap-2 mb-6 print:hidden">
            <button type="button" id="tabBtnResultados" onclick="mostrarPestana('resultados')" class="px-4 py-2 rounded-full text-xs font-extrabold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm transition-all cursor-pointer">
                1. Estado de Resultados
            </button>
            <button type="button" id="tabBtnBalance" onclick="mostrarPestana('balance')" class="px-4 py-2 rounded-full text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:text-finora-navy hover:bg-slate-50 transition-all cursor-pointer">
                2. Balance General
            </button>
        </div>

        <!-- 1. ESTADO DE RESULTADOS -->
        <div id="seccionResultados" class="space-y-6">
            @php
                $baseResultados = max($totalIngresosOperativos, $costoVentas + $totalGastosOperativos, 1);
                $itemsResultados = [
                    ['label' => 'Ingresos Operativos', 'valor' => $totalIngresosOperativos, 'color' => 'bg-finora-cyan', 'text' => 'text-finora-navy'],
                    ['label' => 'Costo de Ventas', 'valor' => $costoVentas, 'color' => 'bg-rose-400', 'text' => 'text-rose-700'],
                    ['label' => 'Gastos Operativos', 'valor' => $totalGastosOperativos, 'color' => 'bg-amber-400', 'text' => 'text-amber-700'],
                    ['label' => $utilidadNetaAntesImpuestos >= 0 ? 'Utilidad Neta' : 'Pérdida Neta', 'valor' => abs($utilidadNetaAntesImpuestos > 0 ? $utilidadLiquidaGestion : $utilidadNetaAntesImpuestos), 'color' => $utilidadNetaAntesImpuestos >= 0 ? 'bg-emerald-500' : 'bg-rose-600', 'text' => $utilidadNetaAntesImpuestos >= 0 ? 'text-emerald-700' : 'text-rose-700'],
                ];

                $gastosDesglose = collect([
                    ['label' => 'IT (3%)', 'valor' => (float) $itGasto, 'hex' => '#00c1de'],
                    ['label' => 'Sueldos', 'valor' => (float) $sueldosGasto, 'hex' => '#0e1b2e'],
                    ['label' => 'Servicios', 'valor' => (float) $serviciosGasto, 'hex' => '#10b981'],
                    ['label' => 'Alquileres', 'valor' => (float) $alquileresGasto, 'hex' => '#f59e0b'],
                    ['label' => 'Mermas', 'valor' => (float) $mermasGasto, 'hex' => '#f43f5e'],
                    ['label' => 'Otros', 'valor' => (float) $otrosGastos, 'hex' => '#94a3b8'],
                ])->filter(fn($g) => $g['valor'] > 0)->values();
                $totalGastosDonut = $gastosDesglose->sum('valor');
                $circGastos = 213.628;
                $offsetGastos = 0;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 max-w-4xl mx-auto print:hidden">
                <!-- Gráfico 1: Cascada / Comparativa de Resultados -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Resumen de Resultados</h3>
                            <p class="text-[11px] text-slate-400">Comparativa del periodo en Bs</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $utilidadNetaAntesImpuestos >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            Margen {{ $totalIngresosOperativos > 0 ? number_format((($utilidadNetaAntesImpuestos > 0 ? $utilidadLiquidaGestion : $utilidadNetaAntesImpuestos) / $totalIngresosOperativos) * 100, 1) : '0.0' }}%
                        </span>
                    </div>
                    <div class="space-y-3">
                        @foreach($itemsResultados as $item)
                            @php $pctBar = min(100, round(($item['valor'] / $baseResultados) * 100, 1)); @endphp
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1">
                                    <span class="font-semibold text-slate-600">{{ $item['label'] }}</span>
                                    <span class="font-mono font-bold {{ $item['text'] }}">Bs {{ number_format($item['valor'], 2) }}</span>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $item['color'] }} transition-all" style="width: {{ $item['valor'] > 0 ? max($pctBar, 3) : 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Gráfico 2: Donut de Gastos Operativos -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Composición de Gastos</h3>
                            <p class="text-[11px] text-slate-400">Distribución operativa</p>
                        </div>
                        <span class="font-mono text-xs font-bold text-slate-600">Bs {{ number_format($totalGastosOperativos, 2) }}</span>
                    </div>
                    @if($totalGastosDonut > 0)
                        <div class="flex items-center gap-5">
                            <div class="relative w-28 h-28 shrink-0">
                                <svg viewBox="0 0 90 90" class="w-full h-full -rotate-90">
                                    <circle cx="45" cy="45" r="34" fill="none" stroke="#f1f5f9" stroke-width="11"/>
                                    @foreach($gastosDesglose as $seg)
                                        @php
                                            $dash = ($seg['valor'] / $totalGastosDonut) * $circGastos;
                                        @endphp
                                        <circle cx="45" cy="45" r="34" fill="none"
                                            stroke="{{ $seg['hex'] }}"
                                            stroke-width="11"
                                            stroke-dasharray="{{ number_format($dash, 3, '.', '') }} {{ number_format($circGastos, 3, '.', '') }}"
                                            stroke-dashoffset="-{{ number_format($offsetGastos, 3, '.', '') }}"/>
                                        @php $offsetGastos += $dash; @endphp
                                    @endforeach
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                    <span class="text-[9px] font-bold uppercase text-slate-400">Gastos</span>
                                    <span class="text-xs font-extrabold text-finora-navy">{{ $gastosDesglose->count() }} rubros</span>
                                </div>
                            </div>
                            <div class="flex-1 space-y-1.5">
                                @foreach($gastosDesglose as $seg)
                                    @php $pctSeg = round(($seg['valor'] / $totalGastosDonut) * 100, 1); @endphp
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['hex'] }}"></span>
                                            {{ $seg['label'] }}
                                        </span>
                                        <span class="font-mono font-bold text-slate-700">{{ $pctSeg }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="h-28 flex items-center justify-center text-xs text-slate-400">
                            Sin gastos operativos registrados en este periodo.
                        </div>
                    @endif
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-8 sm:p-12 max-w-4xl mx-auto printable-card">
                <!-- Encabezado Oficial -->
                <div class="border-b border-slate-200 pb-6 mb-8 text-center">
                    <div class="flex items-center justify-center gap-2 mb-0.5">
                        <span class="text-xs font-extrabold uppercase tracking-widest text-slate-700">{{ $empresaConfig['razon_social'] ?? config('finora.empresa_nombre') }}</span>
                        <span class="inline-flex items-center px-2 py-0.2 rounded-full text-[9px] font-extrabold {{ ($empresaConfig['es_unipersonal'] ?? true) ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ($empresaConfig['es_unipersonal'] ?? true) ? 'Unipersonal' : 'S.R.L.' }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-500">NIT: <span class="finora-nit-display font-mono font-semibold">{{ $empresaConfig['nit'] ?? config('finora.empresa_nit', '1234567890') }}</span> • {{ $empresaConfig['ciudad'] ?? config('finora.empresa_ciudad') }}</div>
                    <h2 class="text-2xl font-heading font-extrabold text-finora-navy mt-1">
                        ESTADO DE RESULTADOS
                    </h2>
                    <div class="text-xs font-semibold text-slate-500 mt-0.5">
                        Por el periodo comprendido entre el {{ \Carbon\Carbon::parse($fechaDesde)->format('d/m/Y') }} y el {{ \Carbon\Carbon::parse($fechaHasta)->format('d/m/Y') }}
                    </div>
                    <div class="text-[11px] text-slate-400 italic mt-1">(Expresado en Bolivianos)</div>
                </div>

                <!-- Partidas del Estado de Resultados -->
                <div class="space-y-4 text-xs font-sans">
                    <!-- Ingresos Operativos -->
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4 space-y-2">
                        <div class="flex justify-between items-center font-extrabold text-finora-navy">
                            <span>(+) INGRESOS OPERATIVOS</span>
                            <span class="font-mono">Bs {{ number_format($totalIngresosOperativos, 2) }}</span>
                        </div>
                        <div class="pl-3 space-y-1.5 text-slate-600 border-l-2 border-finora-cyan/40">
                            <div class="flex justify-between items-center">
                                <span>Ventas de Mercaderías (87% neto factura)</span>
                                <span class="font-mono text-slate-800">{{ number_format($ventasNetas, 2) }}</span>
                            </div>
                            @if($otrosIngresos > 0)
                                <div class="flex justify-between items-center">
                                    <span>Otros Ingresos / Ajustes</span>
                                    <span class="font-mono text-slate-800">{{ number_format($otrosIngresos, 2) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Costo de Ventas -->
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4 space-y-2">
                        <div class="flex justify-between items-center font-extrabold text-finora-navy">
                            <span>(-) COSTO DE VENTAS (CPP)</span>
                            <span class="font-mono text-rose-600">(Bs {{ number_format($costoVentas, 2) }})</span>
                        </div>
                        <div class="pl-3 text-slate-600 flex justify-between items-center border-l-2 border-rose-200">
                            <span>Costo de mercaderías vendidas</span>
                            <span class="font-mono text-slate-800">{{ number_format($costoVentas, 2) }}</span>
                        </div>
                    </div>

                    <!-- Utilidad Bruta -->
                    <div class="bg-finora-cyan/10 border border-finora-cyan/25 px-4 py-3 rounded-2xl flex justify-between items-center font-extrabold text-finora-navy">
                        <span class="uppercase tracking-wider">(=) Utilidad Bruta en Ventas</span>
                        <span class="font-mono text-sm">Bs {{ number_format($utilidadBruta, 2) }}</span>
                    </div>

                    <!-- Gastos Operativos -->
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4 space-y-2">
                        <div class="flex justify-between items-center font-extrabold text-finora-navy">
                            <span>(-) GASTOS OPERATIVOS</span>
                            <span class="font-mono text-rose-600">(Bs {{ number_format($totalGastosOperativos, 2) }})</span>
                        </div>
                        <div class="pl-3 space-y-1.5 text-slate-600 border-l-2 border-amber-200">
                            <div class="flex justify-between items-center">
                                <span>Impuesto a las Transacciones (IT 3%)</span>
                                <span class="font-mono text-slate-800">{{ number_format($itGasto, 2) }}</span>
                            </div>
                            @if($sueldosGasto > 0)
                                <div class="flex justify-between items-center">
                                    <span>Sueldos y Salarios</span>
                                    <span class="font-mono text-slate-800">{{ number_format($sueldosGasto, 2) }}</span>
                                </div>
                            @endif
                            @if($serviciosGasto > 0)
                                <div class="flex justify-between items-center">
                                    <span>Servicios Básicos</span>
                                    <span class="font-mono text-slate-800">{{ number_format($serviciosGasto, 2) }}</span>
                                </div>
                            @endif
                            @if($alquileresGasto > 0)
                                <div class="flex justify-between items-center">
                                    <span>Alquileres Pagados</span>
                                    <span class="font-mono text-slate-800">{{ number_format($alquileresGasto, 2) }}</span>
                                </div>
                            @endif
                            @if($mermasGasto > 0)
                                <div class="flex justify-between items-center">
                                    <span>Mermas y Ajustes de Inventario</span>
                                    <span class="font-mono text-slate-800">{{ number_format($mermasGasto, 2) }}</span>
                                </div>
                            @endif
                            @if($otrosGastos > 0)
                                <div class="flex justify-between items-center">
                                    <span>Otros Gastos Operativos</span>
                                    <span class="font-mono text-slate-800">{{ number_format($otrosGastos, 2) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Utilidad Antes de Impuestos -->
                    <div class="px-4 py-3 rounded-2xl border border-slate-200 bg-white flex justify-between items-center font-bold text-slate-800">
                        <span>(=) Utilidad Neta Antes de Impuestos</span>
                        <span class="font-mono text-sm {{ $utilidadNetaAntesImpuestos >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                            Bs {{ number_format($utilidadNetaAntesImpuestos, 2) }}
                        </span>
                    </div>

                    <!-- Provisión IUE (25%) según Ley 843 -->
                    @if($utilidadNetaAntesImpuestos > 0)
                        <div class="flex justify-between items-center text-slate-600 px-4 py-1">
                            <span>(-) Provisión IUE (25% Ley 843)</span>
                            <span class="font-mono text-rose-600">(Bs {{ number_format($iueCalculado, 2) }})</span>
                        </div>

                        <!-- Utilidad Líquida -->
                        <div class="bg-emerald-50/90 px-5 py-4 rounded-2xl border border-emerald-200 flex justify-between items-center font-extrabold text-emerald-900">
                            <span class="uppercase tracking-wider">(=) Utilidad Líquida de la Gestión</span>
                            <span class="font-mono text-base">Bs {{ number_format($utilidadLiquidaGestion, 2) }}</span>
                        </div>
                    @else
                        <div class="bg-rose-50/90 px-5 py-4 rounded-2xl border border-rose-200 flex justify-between items-center font-extrabold text-rose-900">
                            <span class="uppercase tracking-wider">(=) Pérdida Neta del Ejercicio</span>
                            <span class="font-mono text-base">Bs {{ number_format($utilidadNetaAntesImpuestos, 2) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Firmas Oficiales (Asesor Contable y Propietaria) -->
                <div class="pt-8 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-8 text-center mt-12">
                    <!-- 1. Firma Profesional Contable -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <img src="{{ $empresaConfig['contador_firma_url'] }}" alt="Firma Asesor Contable" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs"/>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-contador-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['contador_nombre'] }}"
                                placeholder="Nombre del Contador"
                                title="Clic para editar el nombre del Contador"
                            />
                            <input 
                                type="text" 
                                class="input-firma-contador-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['contador_cargo'] }}"
                                placeholder="Cargo y Matrícula"
                                title="Clic para editar el cargo o matrícula"
                            />
                        </div>
                    </div>

                    <!-- 2. Firma Propietaria / Consultora Natura -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <img src="{{ $empresaConfig['propietario_firma_url'] }}" alt="Firma Titular" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs"/>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-propietaria-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['propietario_nombre'] }}"
                                placeholder="Nombre de la Propietaria"
                                title="Clic para editar el nombre de la Propietaria"
                            />
                            <input 
                                type="text" 
                                class="input-firma-propietaria-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['propietario_cargo'] }}"
                                placeholder="Cargo del titular"
                                title="Clic para editar el cargo"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. BALANCE GENERAL -->
        <div id="seccionBalance" class="space-y-6 hidden">
            @php
                $activosDonut = collect([
                    ['label' => 'Disponible', 'valor' => max(0, (float) $disponible), 'hex' => '#00c1de'],
                    ['label' => 'Exigible', 'valor' => max(0, (float) $exigible), 'hex' => '#0e1b2e'],
                    ['label' => 'Inventario', 'valor' => max(0, (float) $realizable), 'hex' => '#10b981'],
                    ['label' => 'Anticipados', 'valor' => max(0, (float) $anticipados), 'hex' => '#f59e0b'],
                    ['label' => 'No Corriente', 'valor' => max(0, (float) $totalActivoNoCorriente), 'hex' => '#6366f1'],
                ])->filter(fn($a) => $a['valor'] > 0)->values();
                $totalActivosDonut = $activosDonut->sum('valor');
                $circActivos = 213.628;
                $offsetActivos = 0;

                $pasivoPatTotal = max(0.01, (float) $totalPasivos + max(0, (float) $totalPatrimonio));
                $pctPasivo = min(100, round((max(0, (float) $totalPasivos) / $pasivoPatTotal) * 100, 1));
                $pctPatrimonio = round(100 - $pctPasivo, 1);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 max-w-4xl mx-auto print:hidden">
                <!-- Gráfico 1: Composición del Activo -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Estructura del Activo</h3>
                            <p class="text-[11px] text-slate-400">Distribución de bienes y derechos</p>
                        </div>
                        <span class="font-mono text-xs font-bold text-finora-navy">Bs {{ number_format($totalActivos, 2) }}</span>
                    </div>
                    @if($totalActivosDonut > 0)
                        <div class="flex items-center gap-5">
                            <div class="relative w-28 h-28 shrink-0">
                                <svg viewBox="0 0 90 90" class="w-full h-full -rotate-90">
                                    <circle cx="45" cy="45" r="34" fill="none" stroke="#f1f5f9" stroke-width="11"/>
                                    @foreach($activosDonut as $seg)
                                        @php $dash = ($seg['valor'] / $totalActivosDonut) * $circActivos; @endphp
                                        <circle cx="45" cy="45" r="34" fill="none"
                                            stroke="{{ $seg['hex'] }}"
                                            stroke-width="11"
                                            stroke-dasharray="{{ number_format($dash, 3, '.', '') }} {{ number_format($circActivos, 3, '.', '') }}"
                                            stroke-dashoffset="-{{ number_format($offsetActivos, 3, '.', '') }}"/>
                                        @php $offsetActivos += $dash; @endphp
                                    @endforeach
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                    <span class="text-[9px] font-bold uppercase text-slate-400">Activo</span>
                                    <span class="text-xs font-extrabold text-finora-navy">100%</span>
                                </div>
                            </div>
                            <div class="flex-1 space-y-1.5">
                                @foreach($activosDonut as $seg)
                                    @php $pctSeg = round(($seg['valor'] / $totalActivosDonut) * 100, 1); @endphp
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['hex'] }}"></span>
                                            {{ $seg['label'] }}
                                        </span>
                                        <span class="font-mono font-bold text-slate-700">{{ $pctSeg }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="h-28 flex items-center justify-center text-xs text-slate-400">
                            Sin activos registrados hasta la fecha.
                        </div>
                    @endif
                </div>

                <!-- Gráfico 2: Financiamiento (Pasivo vs Patrimonio) y Liquidez -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Financiamiento</h3>
                                <p class="text-[11px] text-slate-400">Pasivo vs Patrimonio Neto</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $ecuacionCuadrada ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $ecuacionCuadrada ? 'Cuadrado' : 'Descuadrado' }}
                            </span>
                        </div>

                        <div class="h-4 w-full rounded-full bg-slate-100 overflow-hidden flex mb-3">
                            <div class="h-full bg-rose-400 transition-all" style="width: {{ $pctPasivo }}%" title="Pasivo: {{ $pctPasivo }}%"></div>
                            <div class="h-full bg-emerald-500 transition-all" style="width: {{ $pctPatrimonio }}%" title="Patrimonio: {{ $pctPatrimonio }}%"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-[11px] mb-4">
                            <div class="p-2.5 rounded-2xl bg-rose-50/60 border border-rose-100">
                                <span class="text-rose-700 font-bold block">Pasivo ({{ $pctPasivo }}%)</span>
                                <span class="font-mono font-extrabold text-slate-800">Bs {{ number_format($totalPasivos, 2) }}</span>
                            </div>
                            <div class="p-2.5 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                                <span class="text-emerald-700 font-bold block">Patrimonio ({{ $pctPatrimonio }}%)</span>
                                <span class="font-mono font-extrabold text-slate-800">Bs {{ number_format($totalPatrimonio, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2.5 border-t border-slate-100 text-[11px]">
                        <span class="text-slate-500 font-medium">Liquidez Corriente</span>
                        <span class="font-mono font-extrabold text-finora-navy">
                            {{ $totalPasivoCorriente > 0 ? number_format($totalActivoCorriente / $totalPasivoCorriente, 2) . 'x' : 'Sin deuda CP' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-8 sm:p-12 max-w-4xl mx-auto printable-card">
                <!-- Encabezado Oficial -->
                <div class="border-b border-slate-200 pb-6 mb-8 text-center">
                    <div class="flex items-center justify-center gap-2 mb-0.5">
                        <span class="text-xs font-extrabold uppercase tracking-widest text-slate-700">{{ $empresaConfig['razon_social'] ?? config('finora.empresa_nombre') }}</span>
                        <span class="inline-flex items-center px-2 py-0.2 rounded-full text-[9px] font-extrabold {{ ($empresaConfig['es_unipersonal'] ?? true) ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ($empresaConfig['es_unipersonal'] ?? true) ? 'Unipersonal' : 'S.R.L.' }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-500">NIT: <span class="finora-nit-display font-mono font-semibold">{{ $empresaConfig['nit'] ?? config('finora.empresa_nit', '1234567890') }}</span> • {{ $empresaConfig['ciudad'] ?? config('finora.empresa_ciudad') }}</div>
                    <h2 class="text-2xl font-heading font-extrabold text-finora-navy mt-1">
                        BALANCE GENERAL
                    </h2>
                    <div class="text-xs font-semibold text-slate-500 mt-0.5">
                        Al {{ \Carbon\Carbon::parse($fechaHasta)->translatedFormat('d \d\e F \d\e Y') }}
                    </div>
                    <div class="text-[11px] text-slate-400 italic mt-1">(Expresado en Bolivianos)</div>
                </div>

                <!-- Certificación de Ecuación Patrimonial -->
                <div class="mb-6 p-3 rounded-2xl border {{ $ecuacionCuadrada ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' }} flex items-center justify-between text-xs font-bold">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-base">{{ $ecuacionCuadrada ? 'verified' : 'error' }}</span>
                        <span>Ecuación Fundamental: ACTIVO = PASIVO + PATRIMONIO</span>
                    </div>
                    <div class="font-mono">
                        {{ $ecuacionCuadrada ? 'CUADRADO EXACTO' : 'DIFERENCIA DETECTADA' }}
                    </div>
                </div>

                <!-- Estructura de 2 Columnas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 text-xs">
                    <!-- ACTIVO -->
                    <div>
                        <div class="border-b-2 border-finora-blue pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-finora-blue uppercase tracking-wide">1. ACTIVO</span>
                            <span class="text-xs font-bold text-slate-400">Bs</span>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Activo Corriente</div>
                            <div class="pl-3 space-y-1.5 text-slate-600">
                                <div class="flex justify-between items-center">
                                    <span>Disponible (Caja / Bancos M/N)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($disponible, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Exigible (CxC Clientes + Crédito Fiscal IVA)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($exigible, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Realizable (Inventario al CPP)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($realizable, 2) }}</span>
                                </div>
                                @if($anticipados > 0)
                                    <div class="flex justify-between items-center">
                                        <span>Pagos Anticipados</span>
                                        <span class="font-mono text-slate-900">{{ number_format($anticipados, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex justify-between items-center font-bold text-slate-800 pt-1 border-t border-slate-100">
                                <span>Total Activo Corriente</span>
                                <span class="font-mono">Bs {{ number_format($totalActivoCorriente, 2) }}</span>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Activo No Corriente</div>
                            <div class="pl-3 space-y-1.5 text-slate-600">
                                <div class="flex justify-between items-center">
                                    <span>Bienes de Uso (Activos Fijos)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($bienesUso, 2) }}</span>
                                </div>
                                @if($deprecAcum > 0)
                                    <div class="flex justify-between items-center">
                                        <span>(-) Depreciación Acumulada</span>
                                        <span class="font-mono text-rose-600">({{ number_format($deprecAcum, 2) }})</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex justify-between items-center font-bold text-slate-800 pt-1 border-t border-slate-100">
                                <span>Total Activo No Corriente</span>
                                <span class="font-mono">Bs {{ number_format($totalActivoNoCorriente, 2) }}</span>
                            </div>
                        </div>

                        <div class="bg-blue-50/70 p-3.5 rounded-xl flex justify-between items-center font-extrabold text-finora-blue text-xs">
                            <span class="uppercase tracking-wider">TOTAL ACTIVO</span>
                            <span class="font-mono text-sm">Bs {{ number_format($totalActivos, 2) }}</span>
                        </div>
                    </div>

                    <!-- PASIVO Y PATRIMONIO -->
                    <div>
                        <!-- Pasivo -->
                        <div class="border-b-2 border-rose-500 pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-rose-600 uppercase tracking-wide">2. PASIVO</span>
                            <span class="text-xs font-bold text-slate-400">Bs</span>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Pasivo Corriente</div>
                            <div class="pl-3 space-y-1.5 text-slate-600">
                                <div class="flex justify-between items-center">
                                    <span>Cuentas por Pagar Comerciales (Proveedores)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($cxpProveedores, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Obligaciones Fiscales (Débito Fiscal IVA + IT)</span>
                                    <span class="font-mono text-slate-900">{{ number_format($fiscales, 2) }}</span>
                                </div>
                                @if($laborales > 0)
                                    <div class="flex justify-between items-center">
                                        <span>Obligaciones Laborales</span>
                                        <span class="font-mono text-slate-900">{{ number_format($laborales, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex justify-between items-center font-bold text-slate-800 pt-1 border-t border-slate-100">
                                <span>Total Pasivo Corriente</span>
                                <span class="font-mono">Bs {{ number_format($totalPasivoCorriente, 2) }}</span>
                            </div>
                        </div>

                        @if($totalPasivoNoCorriente > 0)
                            <div class="space-y-3 mb-6">
                                <div class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Pasivo No Corriente</div>
                                <div class="pl-3 text-slate-600 flex justify-between items-center">
                                    <span>Préstamos Bancarios LP</span>
                                    <span class="font-mono">{{ number_format($prestamosLp, 2) }}</span>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-between items-center font-bold text-slate-800 pb-4 mb-4 border-b border-slate-200">
                            <span>TOTAL PASIVO</span>
                            <span class="font-mono">Bs {{ number_format($totalPasivos, 2) }}</span>
                        </div>

                        <!-- Patrimonio -->
                        <div class="border-b-2 border-emerald-500 pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-emerald-600 uppercase tracking-wide">3. PATRIMONIO</span>
                            <span class="text-xs font-bold text-slate-400">Bs</span>
                        </div>

                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between items-center text-slate-600">
                                <span>{{ $empresaConfig['nombre_cuenta_capital'] ?? 'Capital Social' }}</span>
                                <span class="font-mono text-slate-900">{{ number_format($capitalSocial, 2) }}</span>
                            </div>
                            @if($reservas > 0)
                                <div class="flex justify-between items-center text-slate-600">
                                    <span>Reserva Legal</span>
                                    <span class="font-mono text-slate-900">{{ number_format($reservas, 2) }}</span>
                                </div>
                            @endif
                            @if($resultadosAcum != 0)
                                <div class="flex justify-between items-center text-slate-600">
                                    <span>Resultados Acumulados</span>
                                    <span class="font-mono text-slate-900">{{ number_format($resultadosAcum, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center text-emerald-800 font-bold bg-emerald-50/60 p-2 rounded-lg">
                                <span>Resultado del Ejercicio Actual</span>
                                <span class="font-mono">Bs {{ number_format($resultadoDelEjercicio, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center font-bold text-slate-800 pt-1 border-t border-slate-100">
                                <span>Total Patrimonio</span>
                                <span class="font-mono">Bs {{ number_format($totalPatrimonio, 2) }}</span>
                            </div>
                        </div>

                        <div class="bg-emerald-50/70 p-3.5 rounded-xl flex justify-between items-center font-extrabold text-emerald-900 text-xs">
                            <span class="uppercase tracking-wider">TOTAL PASIVO Y PATRIMONIO</span>
                            <span class="font-mono text-sm">Bs {{ number_format($totalPasivoYPatrimonio, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Firmas Oficiales (Asesor Contable y Propietaria) -->
                <div class="pt-8 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-8 text-center mt-12">
                    <!-- 1. Firma Profesional Contable -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <img src="{{ $empresaConfig['contador_firma_url'] }}" alt="Firma Asesor Contable" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs"/>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-contador-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['contador_nombre'] }}"
                                placeholder="Nombre del Contador"
                                title="Clic para editar el nombre del Contador"
                            />
                            <input 
                                type="text" 
                                class="input-firma-contador-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['contador_cargo'] }}"
                                placeholder="Cargo y Matrícula"
                                title="Clic para editar el cargo o matrícula"
                            />
                        </div>
                    </div>

                    <!-- 2. Firma Propietaria / Consultora Natura -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <img src="{{ $empresaConfig['propietario_firma_url'] }}" alt="Firma Titular" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs"/>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-propietaria-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['propietario_nombre'] }}"
                                placeholder="Nombre de la Propietaria"
                                title="Clic para editar el nombre de la Propietaria"
                            />
                            <input 
                                type="text" 
                                class="input-firma-propietaria-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['propietario_cargo'] }}"
                                placeholder="Cargo del titular"
                                title="Clic para editar el cargo"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    @include('partials.panel-footer')

    <script>
        function mostrarPestana(tipo) {
            const secResultados = document.getElementById('seccionResultados');
            const secBalance = document.getElementById('seccionBalance');
            const btnResultados = document.getElementById('tabBtnResultados');
            const btnBalance = document.getElementById('tabBtnBalance');

            if (tipo === 'resultados') {
                secResultados.classList.remove('hidden');
                secBalance.classList.add('hidden');
                btnResultados.className = 'px-4 py-2 rounded-full text-xs font-extrabold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm transition-all cursor-pointer';
                btnBalance.className = 'px-4 py-2 rounded-full text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:text-finora-navy hover:bg-slate-50 transition-all cursor-pointer';
            } else {
                secResultados.classList.add('hidden');
                secBalance.classList.remove('hidden');
                btnBalance.className = 'px-4 py-2 rounded-full text-xs font-extrabold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm transition-all cursor-pointer';
                btnResultados.className = 'px-4 py-2 rounded-full text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:text-finora-navy hover:bg-slate-50 transition-all cursor-pointer';
            }
        }

        function initFirmasOficiales() {
            const firmas = [
                { selector: '.input-firma-contador-nombre', storage: 'finora_firma_contador_nombre' },
                { selector: '.input-firma-contador-cargo', storage: 'finora_firma_contador_cargo' },
                { selector: '.input-firma-propietaria-nombre', storage: 'finora_firma_propietaria_nombre' },
                { selector: '.input-firma-propietaria-cargo', storage: 'finora_firma_propietaria_cargo' },
            ];

            firmas.forEach(f => {
                const saved = localStorage.getItem(f.storage);
                document.querySelectorAll(f.selector).forEach(el => {
                    if (saved) el.value = saved;
                    el.addEventListener('input', function() {
                        localStorage.setItem(f.storage, this.value);
                        document.querySelectorAll(f.selector).forEach(other => {
                            if (other !== this) other.value = this.value;
                        });
                    });
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedNit = localStorage.getItem('finora_empresa_nit');
            if (savedNit) {
                document.querySelectorAll('.finora-nit-display').forEach(el => el.textContent = savedNit);
            }
            initFirmasOficiales();
        });
    </script>
</body>
</html>
