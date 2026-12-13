<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Movimientos de Inventario</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Movimientos de Inventario</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @if (session('exito'))
            <div role="alert" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-finora-navy">Kárdex de Movimientos</h1>
                <p class="text-xs sm:text-sm text-finora-subtle font-medium mt-1">
                    Auditoría detallada de entradas, salidas y ajustes manuales del almacén.
                </p>
            </div>
            @include('partials.view-mode-toggle', ['storageKey' => 'finora-kardex-vista', 'gridId' => 'kardexGridView', 'listId' => 'kardexListView'])
        </div>

        @if ($movimientos->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">history</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No hay movimientos de inventario registrados</p>
            </div>
        @else
            <!-- Vista Cuadrícula -->
            <div id="kardexGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($movimientos as $mov)
                    <article class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft hover:shadow-md transition-all flex flex-col justify-between gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $mov->cantidad > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ \App\Support\EstadoLabel::format($mov->tipo) }}
                            </span>
                            <span class="text-sm font-black {{ $mov->cantidad > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $mov->cantidad > 0 ? "+{$mov->cantidad}" : $mov->cantidad }}
                            </span>
                        </div>
                        <div>
                            <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">{{ $mov->producto->nombre }}</h2>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $mov->observacion ?? 'Sin observación' }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-50/80 border border-slate-100 px-3 py-2 text-[11px]">
                            <div>
                                <span class="block text-[10px] font-semibold text-slate-400">Costo Unit.</span>
                                <span class="font-mono font-bold text-[#0e1b2e]">Bs {{ number_format((float) $mov->costo_unitario, 2, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[10px] font-semibold text-slate-400">Costo Total</span>
                                <span class="font-mono font-extrabold text-[#008da2]">Bs {{ number_format((float) $mov->costo_total, 2, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span>{{ $mov->registradoPor ? $mov->registradoPor->persona->nombre : 'Sistema' }}</span>
                            <span class="font-mono">{{ $mov->fecha ? $mov->fecha->format('d/m/Y H:i') : '-' }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Vista Lista -->
            <div id="kardexListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-4">Fecha</th>
                                <th class="py-3.5 px-4">Producto</th>
                                <th class="py-3.5 px-4">Tipo de Movimiento</th>
                                <th class="py-3.5 px-4 text-center">Cantidad</th>
                                <th class="py-3.5 px-4 text-right">Costo Unit.</th>
                                <th class="py-3.5 px-4 text-right">Costo Total</th>
                                <th class="py-3.5 px-4">Observación / Origen</th>
                                <th class="py-3.5 px-4">Registrado Por</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @foreach ($movimientos as $mov)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-4 font-mono text-slate-600 font-bold">
                                        {{ $mov->fecha ? $mov->fecha->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-finora-navy">{{ $mov->producto->nombre }}</td>
                                    <td class="py-3 px-4 font-bold">
                                        <span class="px-2 py-0.5 rounded text-[10px] {{ $mov->cantidad > 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                                            {{ \App\Support\EstadoLabel::format($mov->tipo) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-extrabold text-sm {{ $mov->cantidad > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                        {{ $mov->cantidad > 0 ? "+{$mov->cantidad}" : $mov->cantidad }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-semibold text-slate-600 whitespace-nowrap">
                                        Bs {{ number_format((float) $mov->costo_unitario, 2, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-extrabold text-[#008da2] whitespace-nowrap">
                                        Bs {{ number_format((float) $mov->costo_total, 2, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $mov->observacion ?? '-' }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $mov->registradoPor ? $mov->registradoPor->persona->nombre : 'Sistema' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($movimientos->hasPages())
                <div class="mt-2">
                    {{ $movimientos->links() }}
                </div>
            @endif
        @endif
    </main>

</body>
</html>
