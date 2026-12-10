<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Contabilidad</title>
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
            <a class="inline-flex items-center gap-3 group" href="{{ route('panel.index') }}">
                <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-lg font-extrabold tracking-tight text-finora-navy leading-tight">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-0.5 tracking-wide">Contabilidad</span>
                </div>
            </a>
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @if (session('exito'))
            <div role="alert" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 text-sm font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Encabezado Minimalista -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Resumen Contable</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Situación patrimonial, impuestos y últimos movimientos del diario.
                </p>
            </div>
            <a href="{{ route('contabilidad.asientos.crear') }}"
               class="btn-bounce inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white font-bold text-xs shadow-sm transition-all shrink-0 self-start sm:self-auto">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Nuevo Asiento</span>
            </a>
        </div>

        <!-- KPIs Principales Minimalistas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-slate-500">Total Activo</span>
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 text-[#00a3bd] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                    </div>
                </div>
                <div class="text-2xl font-heading font-black text-[#0e1b2e]">Bs {{ number_format($totalActivo, 2) }}</div>
                <p class="text-[11px] text-slate-400 mt-1">Disponible, exigible y almacén</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-slate-500">Total Pasivo</span>
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">credit_card</span>
                    </div>
                </div>
                <div class="text-2xl font-heading font-black text-[#0e1b2e]">Bs {{ number_format($totalPasivo, 2) }}</div>
                <p class="text-[11px] text-slate-400 mt-1">Proveedores e impuestos</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-slate-500">Patrimonio Neto</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">savings</span>
                    </div>
                </div>
                <div class="text-2xl font-heading font-black text-[#0e1b2e]">Bs {{ number_format($patrimonioNeto, 2) }}</div>
                <p class="text-[11px] text-slate-400 mt-1">Capital + resultado</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-slate-500">Resultado Neto</span>
                    <div class="w-9 h-9 rounded-xl {{ $resultadoGestion >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">{{ $resultadoGestion >= 0 ? 'trending_up' : 'trending_down' }}</span>
                    </div>
                </div>
                <div class="text-2xl font-heading font-black {{ $resultadoGestion >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">Bs {{ number_format($resultadoGestion, 2) }}</div>
                <p class="text-[11px] text-slate-400 mt-1">{{ $resultadoGestion >= 0 ? 'Utilidad del ejercicio' : 'Pérdida del ejercicio' }}</p>
            </div>
        </div>

        <!-- Fila de Indicadores Tributarios Ley 843 (Bolivia) -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-100 shadow-soft mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 text-[#00a3bd] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-heading font-extrabold text-[#0e1b2e]">Monitor Fiscal y Tributario</h2>
                        <p class="text-[11px] text-slate-400">IVA (13%) e Impuesto a las Transacciones (3%)</p>
                    </div>
                </div>
                <span class="text-[11px] font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-100 self-start sm:self-auto">
                    Periodo {{ $mes }}/{{ $anio }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-100">
                    <div class="text-xs text-[#008da2] font-bold mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">add_circle</span>
                        <span>Crédito Fiscal IVA (13%)</span>
                    </div>
                    <div class="text-xl font-black font-heading text-[#0e1b2e]">
                        Bs {{ number_format($saldoCreditoFiscal, 2) }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">A favor en compras</p>
                </div>

                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-100">
                    <div class="text-xs text-rose-600 font-bold mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">remove_circle</span>
                        <span>Débito Fiscal IVA (13%)</span>
                    </div>
                    <div class="text-xl font-black font-heading text-[#0e1b2e]">
                        Bs {{ number_format($saldoDebitoFiscalMes, 2) }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Generado en ventas del mes</p>
                </div>

                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-100">
                    <div class="text-xs text-amber-600 font-bold mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">calculate</span>
                        <span>IT por Pagar (3%)</span>
                    </div>
                    <div class="text-xl font-black font-heading text-[#0e1b2e]">
                        Bs {{ number_format($saldoItMes, 2) }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Impuesto a las Transacciones</p>
                </div>
            </div>
        </div>

        <!-- Tabla de Últimos Asientos del Libro Diario -->
        <div class="finora-data-card bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-finora-blue">history</span>
                    <h2 class="font-heading font-extrabold text-sm text-finora-navy">Últimos Movimientos del Libro Diario</h2>
                </div>
                <a href="{{ route('contabilidad.libro-diario') }}" class="text-xs font-bold text-finora-blue hover:underline">
                    Ver todos los asientos ({{ $totalAsientos }}) →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4">Comprobante</th>
                            <th class="py-3 px-4">Tipo</th>
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Glosa</th>
                            <th class="py-3 px-4">Origen</th>
                            <th class="py-3 px-4 text-right">Total (Bs)</th>
                            <th class="py-3 px-4 text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($ultimosAsientos as $asiento)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-finora-navy">
                                    {{ $asiento->numero }}
                                </td>
                                <td class="py-3 px-4">
                                    @php
                                        $codigo = $asiento->tipo_comprobante->codigo ?? 'GEN';
                                        $badgeColor = match($codigo) {
                                            'ING' => 'bg-emerald-100 text-emerald-800',
                                            'EGR' => 'bg-rose-100 text-rose-800',
                                            'TRS' => 'bg-blue-100 text-blue-800',
                                            'APE' => 'bg-purple-100 text-purple-800',
                                            default => 'bg-slate-100 text-slate-800'
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $badgeColor }}">
                                        {{ $asiento->tipo_comprobante->nombre ?? $codigo }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    {{ \Carbon\Carbon::parse($asiento->fecha)->format('d/m/Y') }}
                                </td>
                                <td class="py-3 px-4 text-slate-700 max-w-xs truncate" title="{{ $asiento->glosa }}">
                                    {{ $asiento->glosa }}
                                </td>
                                <td class="py-3 px-4">
                                    @if($asiento->contabilizable_type)
                                        @php
                                            $clase = class_basename($asiento->contabilizable_type);
                                        @endphp
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                            <span class="material-symbols-outlined text-[11px]">bolt</span>
                                            {{ $clase }} #{{ $asiento->contabilizable_id }}
                                        </span>
                                    @else
                                        <span class="text-[10px] font-semibold text-slate-400">Manual</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-slate-800">
                                    Bs {{ number_format($asiento->total_debe, 2) }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($asiento->estado === 'APROBADO')
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                            <span class="material-symbols-outlined text-xs">verified</span> Cuadrado
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                            <span class="material-symbols-outlined text-xs">cancel</span> Anulado
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    No hay asientos registrados aún en el sistema.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    @include('partials.panel-footer')
</body>
</html>
