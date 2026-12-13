<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Compras</title>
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
                <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Gestión de Compras</span>
                    </div>
                </a>
            </div>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if (session('exito'))
            <div role="alert" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-finora-navy">Compras y Reabastecimiento</h1>
                <p class="text-xs sm:text-sm text-finora-subtle font-medium mt-1">
                    Registra órdenes de compra a proveedores y efectúa el ingreso de productos al inventario.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-compras-vista', 'gridId' => 'comprasGridView', 'listId' => 'comprasListView'])
                <a href="{{ route('panel.compras.create') }}" class="finora-gradient-btn px-5 py-2.5 rounded-full text-white font-heading font-semibold text-xs shadow-finora-btn inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                    Nueva Compra
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('panel.compras.index') }}" class="finora-filter-bar bg-white p-4 rounded-2xl border border-slate-200/80 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label for="proveedor_id" class="block text-xs font-bold text-finora-navy mb-1">Proveedor</label>
                <select id="proveedor_id" name="proveedor_id" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    <option value="">Todos los proveedores</option>
                    @foreach ($proveedores as $prov)
                        <option value="{{ $prov->id }}" {{ request('proveedor_id') == $prov->id ? 'selected' : '' }}>{{ $prov->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="estado" class="block text-xs font-bold text-finora-navy mb-1">Estado</label>
                <select id="estado" name="estado" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    <option value="">Todos los estados</option>
                    <option value="BORRADOR" {{ request('estado') === 'BORRADOR' ? 'selected' : '' }}>BORRADOR</option>
                    <option value="SOLICITADA" {{ request('estado') === 'SOLICITADA' ? 'selected' : '' }}>SOLICITADA</option>
                    <option value="EN_CAMINO" {{ request('estado') === 'EN_CAMINO' ? 'selected' : '' }}>EN_CAMINO</option>
                    <option value="RECIBIDA" {{ request('estado') === 'RECIBIDA' ? 'selected' : '' }}>RECIBIDA</option>
                    <option value="CANCELADA" {{ request('estado') === 'CANCELADA' ? 'selected' : '' }}>CANCELADA</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-finora-navy text-white text-xs font-semibold rounded-xl hover:bg-finora-dark transition-colors inline-flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-sm">filter_list</span>
                    Filtrar
                </button>
            </div>
        </form>

        @if ($compras->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">remove_shopping_cart</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No se encontraron compras registradas</p>
            </div>
        @else
            <!-- Vista Cuadrícula -->
            <div id="comprasGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                @foreach ($compras as $cmp)
                    @php
                        $porPagar = $cmp->estaPendientePago();
                        $badgeStyle = match($cmp->estado) {
                            'RECIBIDA' => $porPagar ? 'bg-amber-100 border-amber-300 text-amber-900' : 'bg-emerald-100 border-emerald-300 text-emerald-800',
                            'EN_CAMINO' => 'bg-cyan-100 border-cyan-300 text-[#007c91]',
                            'SOLICITADA' => 'bg-finora-royal-light border-finora-royal-border text-finora-royal-dark',
                            'CANCELADA' => 'bg-rose-100 border-rose-300 text-rose-800',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                        $cardAccent = match($cmp->estado) {
                            'RECIBIDA' => $porPagar ? 'border-amber-200/80 bg-amber-50/20' : 'border-emerald-200/80 bg-emerald-50/15',
                            'EN_CAMINO' => 'border-cyan-200/80 bg-cyan-50/15',
                            'SOLICITADA' => 'border-finora-royal-border/80 bg-white',
                            'CANCELADA' => 'border-rose-200/80 bg-rose-50/15 opacity-75',
                            default => 'border-slate-200/80 bg-white',
                        };
                        $pagoVencido = $porPagar && $cmp->fecha_vencimiento_pago && $cmp->fecha_vencimiento_pago->isPast();
                    @endphp
                    <article class="rounded-3xl border {{ $cardAccent }} p-5 shadow-soft hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('panel.compras.show', $cmp) }}" class="font-mono text-xs font-extrabold text-[#008da2] hover:underline">
                                    #{{ $cmp->id }}
                                </a>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeStyle }} whitespace-nowrap">
                                    {{ $porPagar ? ($pagoVencido ? 'Pago vencido' : 'Por pagar') : \App\Support\EstadoLabel::format($cmp->estado) }}
                                </span>
                            </div>
                            <div>
                                <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e]">{{ $cmp->proveedor->nombre }}</h2>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    @if ($porPagar && $cmp->fecha_vencimiento_pago)
                                        <span class="font-semibold {{ $pagoVencido ? 'text-rose-600' : 'text-amber-700' }}">Vence: {{ $cmp->fecha_vencimiento_pago->format('d/m/Y') }}</span>
                                    @else
                                        Solicitud: {{ $cmp->fecha_solicitud ? $cmp->fecha_solicitud->format('d/m/Y') : '-' }}
                                        &middot;
                                        Recepción: {{ $cmp->fecha_recepcion ? $cmp->fecha_recepcion->format('d/m/Y') : 'Pendiente' }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="font-heading font-black text-base text-[#0e1b2e]">@money($cmp->total)</span>
                            <a href="{{ route('panel.compras.show', $cmp) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#008da2] hover:underline">
                                <span>Ver orden</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Vista Lista -->
            <div id="comprasListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-4"># Orden</th>
                                <th class="py-3.5 px-4">Proveedor</th>
                                <th class="py-3.5 px-4">Fecha Solicitud</th>
                                <th class="py-3.5 px-4">Fecha Recepción</th>
                                <th class="py-3.5 px-4 text-center">Estado</th>
                                <th class="py-3.5 px-4 text-right">Total</th>
                                <th class="py-3.5 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @foreach ($compras as $cmp)
                                @php
                                    $porPagar = $cmp->estaPendientePago();
                                    $pagoVencido = $porPagar && $cmp->fecha_vencimiento_pago && $cmp->fecha_vencimiento_pago->isPast();
                                    $badgeStyle = match($cmp->estado) {
                                        'RECIBIDA' => $porPagar ? 'bg-amber-100 border-amber-300 text-amber-900' : 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                        'EN_CAMINO' => 'bg-cyan-50 border-cyan-200 text-cyan-800',
                                        'SOLICITADA' => 'bg-finora-royal-light border-finora-royal-border text-finora-royal-dark',
                                        'CANCELADA' => 'bg-red-50 border-red-200 text-red-700',
                                        default => 'bg-slate-100 border-slate-200 text-slate-600',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-4 font-bold text-sm text-finora-navy">
                                        <a href="{{ route('panel.compras.show', $cmp) }}" class="hover:text-finora-blue">#{{ $cmp->id }}</a>
                                    </td>
                                    <td class="py-3 px-4 font-bold">{{ $cmp->proveedor->nombre }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $cmp->fecha_solicitud ? $cmp->fecha_solicitud->format('d/m/Y H:i') : '-' }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $cmp->fecha_recepcion ? $cmp->fecha_recepcion->format('d/m/Y H:i') : 'Pendiente' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeStyle }} whitespace-nowrap">{{ $porPagar ? ($pagoVencido ? 'Pago vencido' : 'Por pagar') : \App\Support\EstadoLabel::format($cmp->estado) }}</span>
                                        @if ($porPagar && $cmp->fecha_vencimiento_pago)
                                            <span class="block text-[10px] font-semibold mt-0.5 {{ $pagoVencido ? 'text-rose-600' : 'text-amber-700' }}">Vence {{ $cmp->fecha_vencimiento_pago->format('d/m/Y') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-finora-navy">@money($cmp->total)</td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('panel.compras.show', $cmp) }}" class="p-1.5 text-slate-600 hover:text-finora-blue hover:bg-blue-50 rounded-lg transition-colors inline-flex items-center" title="Ver detalle">
                                            <span class="material-symbols-outlined text-base">visibility</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($compras->hasPages())
                <div class="mt-6">
                    {{ $compras->links() }}
                </div>
            @endif
        @endif
    </main>

    @include('partials.panel-footer')
</body>
</html>
