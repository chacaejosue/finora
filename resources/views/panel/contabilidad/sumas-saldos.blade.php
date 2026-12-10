<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Balance de Sumas y Saldos</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Sumas y Saldos</span>
                    </div>
                </a>
            </div>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Sumas y Saldos',
            'subtitulo' => 'Verificación de partida doble en 6 columnas por cuenta y periodo.',
            'accionBoton' => '<button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">print</span>Imprimir</button>'
        ])

        <!-- Barra de Filtros y Estado de Cuadre -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 print:hidden">
            <div class="md:col-span-2 bg-white p-4 rounded-3xl border border-slate-100 shadow-soft">
                <form method="GET" action="{{ route('contabilidad.sumas-saldos') }}" class="flex flex-wrap items-end gap-3">
                    <div class="flex-1 min-w-[140px]">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Fecha Desde</label>
                        <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                    </div>
                    <div class="flex-1 min-w-[140px]">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Fecha Hasta</label>
                        <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-xs hover:shadow-sm transition-all cursor-pointer">
                        Filtrar Periodo
                    </button>
                    @if(request()->hasAny(['fecha_desde', 'fecha_hasta']))
                        <a href="{{ route('contabilidad.sumas-saldos') }}" class="px-3.5 py-2 rounded-full text-xs font-bold text-slate-500 hover:bg-slate-100 transition-colors flex items-center">
                            Restablecer
                        </a>
                    @endif
                </form>
            </div>

            <!-- Tarjeta de Certificación de Cuadre -->
            <div class="p-4 rounded-3xl border {{ $cuadranSumas && $cuadranSaldos ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900' }} flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl {{ $cuadranSumas && $cuadranSaldos ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">{{ $cuadranSumas && $cuadranSaldos ? 'verified' : 'error' }}</span>
                </div>
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-wide">
                        {{ $cuadranSumas && $cuadranSaldos ? 'Partida Doble Certificada' : 'Diferencia en Sumas o Saldos' }}
                    </div>
                    <div class="text-[11px] mt-0.5 opacity-80">
                        {{ $cuadranSumas && $cuadranSaldos ? 'Sumas y saldos coinciden al centavo.' : 'Existe una diferencia contable a verificar.' }}
                    </div>
                </div>
            </div>
        </div>

        @if(count($filas) > 0)
            @php
                $coloresTipo = [
                    'ACTIVO' => ['label' => 'Activo', 'hex' => '#00c1de'],
                    'PASIVO' => ['label' => 'Pasivo', 'hex' => '#f43f5e'],
                    'PATRIMONIO' => ['label' => 'Patrimonio', 'hex' => '#10b981'],
                    'INGRESO' => ['label' => 'Ingresos', 'hex' => '#14b8a6'],
                    'COSTO' => ['label' => 'Costos', 'hex' => '#8b5cf6'],
                    'GASTO' => ['label' => 'Gastos', 'hex' => '#f59e0b'],
                ];
                $saldosPorTipo = collect($filas)
                    ->groupBy(fn($f) => $f['cuenta']->tipo)
                    ->map(function ($grupo, $tipo) use ($coloresTipo) {
                        $monto = $grupo->sum(fn($f) => max((float) $f['saldo_deudor'], (float) $f['saldo_acreedor']));
                        return [
                            'tipo' => $tipo,
                            'label' => $coloresTipo[$tipo]['label'] ?? $tipo,
                            'hex' => $coloresTipo[$tipo]['hex'] ?? '#94a3b8',
                            'valor' => $monto,
                        ];
                    })
                    ->filter(fn($t) => $t['valor'] > 0)
                    ->values();
                $totalSaldosTipo = $saldosPorTipo->sum('valor');
                $circTipo = 213.628;
                $offsetTipo = 0;

                $topCuentas = collect($filas)
                    ->sortByDesc(fn($f) => (float) $f['debe'] + (float) $f['haber'])
                    ->take(5)
                    ->values();
                $maxMovCuenta = max(1, (float) ($topCuentas->map(fn($f) => (float) $f['debe'] + (float) $f['haber'])->max() ?? 1));
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6 print:hidden">
                <!-- Gráfico 1: Saldos por Naturaleza Contable -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Saldos por Naturaleza</h3>
                            <p class="text-[11px] text-slate-400">Distribución de saldos por grupo</p>
                        </div>
                        <span class="text-[11px] font-bold text-slate-500">{{ count($filas) }} cuentas</span>
                    </div>
                    @if($totalSaldosTipo > 0)
                        <div class="flex items-center gap-5">
                            <div class="relative w-28 h-28 shrink-0">
                                <svg viewBox="0 0 90 90" class="w-full h-full -rotate-90">
                                    <circle cx="45" cy="45" r="34" fill="none" stroke="#f1f5f9" stroke-width="11"/>
                                    @foreach($saldosPorTipo as $seg)
                                        @php $dash = ($seg['valor'] / $totalSaldosTipo) * $circTipo; @endphp
                                        <circle cx="45" cy="45" r="34" fill="none"
                                            stroke="{{ $seg['hex'] }}"
                                            stroke-width="11"
                                            stroke-dasharray="{{ number_format($dash, 3, '.', '') }} {{ number_format($circTipo, 3, '.', '') }}"
                                            stroke-dashoffset="-{{ number_format($offsetTipo, 3, '.', '') }}"/>
                                        @php $offsetTipo += $dash; @endphp
                                    @endforeach
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                    <span class="text-[9px] font-bold uppercase text-slate-400">Grupos</span>
                                    <span class="text-xs font-extrabold text-finora-navy">{{ $saldosPorTipo->count() }}</span>
                                </div>
                            </div>
                            <div class="flex-1 space-y-1.5">
                                @foreach($saldosPorTipo as $seg)
                                    @php $pct = round(($seg['valor'] / $totalSaldosTipo) * 100, 1); @endphp
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['hex'] }}"></span>
                                            {{ $seg['label'] }}
                                        </span>
                                        <span class="font-mono font-bold text-slate-700">{{ $pct }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="h-28 flex items-center justify-center text-xs text-slate-400">
                            Sin saldos pendientes en este periodo.
                        </div>
                    @endif
                </div>

                <!-- Gráfico 2: Top 5 Cuentas con Mayor Movimiento -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Cuentas Más Activas</h3>
                            <p class="text-[11px] text-slate-400">Top 5 por volumen de Debe + Haber</p>
                        </div>
                        <span class="text-[11px] font-bold text-finora-cyan">Bs</span>
                    </div>
                    <div class="space-y-2.5">
                        @foreach($topCuentas as $tc)
                            @php
                                $movTotal = (float) $tc['debe'] + (float) $tc['haber'];
                                $pctDebe = round(((float) $tc['debe'] / $maxMovCuenta) * 100, 1);
                                $pctHaber = round(((float) $tc['haber'] / $maxMovCuenta) * 100, 1);
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1 gap-2">
                                    <span class="font-semibold text-slate-700 truncate">{{ $tc['cuenta']->codigo }} — {{ $tc['cuenta']->nombre }}</span>
                                    <span class="font-mono font-bold text-finora-navy shrink-0">Bs {{ number_format($movTotal, 2) }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden flex">
                                    <div class="h-full bg-finora-cyan" style="width: {{ $pctDebe }}%" title="Debe: Bs {{ number_format($tc['debe'], 2) }}"></div>
                                    <div class="h-full bg-emerald-400" style="width: {{ $pctHaber }}%" title="Haber: Bs {{ number_format($tc['haber'], 2) }}"></div>
                                </div>
                            </div>
                        @endforeach
                        <div class="flex items-center gap-4 pt-1 text-[10px] font-semibold text-slate-500">
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-finora-cyan"></span>Debe</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>Haber</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabla de 6 Columnas de Sumas y Saldos -->
        <div class="finora-data-card bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden printable-card">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 text-[10px] font-extrabold uppercase tracking-wider border-b border-slate-200 text-center">
                            <th class="py-2.5 px-3 text-left" rowspan="2">Código</th>
                            <th class="py-2.5 px-4 text-left" rowspan="2">Cuenta Contable</th>
                            <th class="py-2 px-4 border-l border-slate-200 bg-blue-50/60 text-finora-blue" colspan="2">SUMAS DEL MAYOR (Bs)</th>
                            <th class="py-2 px-4 border-l border-slate-200 bg-emerald-50/60 text-emerald-800" colspan="2">SALDOS COMPUTADOS (Bs)</th>
                        </tr>
                        <tr class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <th class="py-2 px-4 text-right border-l border-slate-200 w-32">Debe</th>
                            <th class="py-2 px-4 text-right w-32">Haber</th>
                            <th class="py-2 px-4 text-right border-l border-slate-200 w-32">Deudor</th>
                            <th class="py-2 px-4 text-right w-32">Acreedor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @forelse($filas as $fila)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-2.5 px-3 font-mono font-bold text-slate-500">
                                    {{ $fila['cuenta']->codigo }}
                                </td>
                                <td class="py-2.5 px-4 font-semibold text-finora-navy">
                                    <a href="{{ route('contabilidad.libro-mayor', ['cuenta_id' => $fila['cuenta']->id]) }}" class="hover:underline text-finora-blue">
                                        {{ $fila['cuenta']->nombre }}
                                    </a>
                                    <span class="text-[10px] text-slate-400 font-normal ml-1">({{ $fila['cuenta']->tipo }})</span>
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono border-l border-slate-100 {{ $fila['debe'] > 0 ? 'text-slate-900 font-medium' : 'text-slate-300' }}">
                                    {{ $fila['debe'] > 0 ? number_format($fila['debe'], 2) : '-' }}
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono {{ $fila['haber'] > 0 ? 'text-slate-900 font-medium' : 'text-slate-300' }}">
                                    {{ $fila['haber'] > 0 ? number_format($fila['haber'], 2) : '-' }}
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono border-l border-slate-100 {{ $fila['saldo_deudor'] > 0 ? 'font-bold text-finora-blue' : 'text-slate-300' }}">
                                    {{ $fila['saldo_deudor'] > 0 ? number_format($fila['saldo_deudor'], 2) : '-' }}
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono {{ $fila['saldo_acreedor'] > 0 ? 'font-bold text-emerald-700' : 'text-slate-300' }}">
                                    {{ $fila['saldo_acreedor'] > 0 ? number_format($fila['saldo_acreedor'], 2) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    No hay cuentas con movimientos contables en el periodo seleccionado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 border-t-2 border-slate-300 font-mono font-extrabold text-xs">
                            <td colspan="2" class="py-3 px-4 text-right font-sans uppercase tracking-wider text-[11px] text-slate-700">
                                Sumas Iguales y Cuadre:
                            </td>
                            <td class="py-3 px-4 text-right text-finora-navy border-l border-slate-200">
                                Bs {{ number_format($totalSumasDebe, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right text-finora-navy">
                                Bs {{ number_format($totalSumasHaber, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right text-finora-blue border-l border-slate-200">
                                Bs {{ number_format($totalSaldosDeudor, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right text-emerald-800">
                                Bs {{ number_format($totalSaldosAcreedor, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </main>

    @include('partials.panel-footer')
</body>
</html>
