<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Control de Inventario</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Control de Inventario</span>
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
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-finora-navy">Existencias de Almacén</h1>
                <p class="text-xs sm:text-sm text-finora-subtle font-medium mt-1">
                    Consulta el stock físico, la cantidad reservada en pedidos y la disponibilidad real para la venta.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-inventario-vista', 'gridId' => 'inventarioGridView', 'listId' => 'inventarioListView'])
                <a href="{{ route('panel.inventario.movimientos') }}" class="px-4 py-2 bg-white border border-slate-200 hover:border-finora-blue rounded-full text-finora-navy font-semibold text-xs inline-flex items-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-sm">history</span>
                    Historial de Movimientos
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('panel.inventario.index') }}" class="finora-filter-bar bg-white p-4 rounded-2xl border border-slate-200/80 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div class="sm:col-span-2 lg:col-span-2">
                <label for="search" class="block text-xs font-bold text-finora-navy mb-1">Buscar por producto o código</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ej. Ekos o NAT-001" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
            </div>
            <div>
                <label for="ciclo" class="block text-xs font-bold text-finora-navy mb-1">Ciclo</label>
                <input type="text" id="ciclo" name="ciclo" value="{{ request('ciclo') }}" placeholder="Ej. 16" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
            </div>
            <div>
                <label for="lote" class="block text-xs font-bold text-finora-navy mb-1">Lote</label>
                <input type="text" id="lote" name="lote" value="{{ request('lote') }}" placeholder="Código de lote" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
            </div>
            <div>
                <label for="vencimiento" class="block text-xs font-bold text-finora-navy mb-1">Vencimiento</label>
                <select id="vencimiento" name="vencimiento" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    <option value="">Todos</option>
                    <option value="proximos" @selected(request('vencimiento') === 'proximos')>Próximos 90 días</option>
                    <option value="vencidos" @selected(request('vencimiento') === 'vencidos')>Vencidos</option>
                    <option value="sin_fecha" @selected(request('vencimiento') === 'sin_fecha')>Sin fecha</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-finora-navy text-white text-xs font-semibold rounded-xl hover:bg-finora-dark transition-colors inline-flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Buscar
                </button>
            </div>
        </form>

        @if ($productos->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">inventory</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No se encontraron productos en el inventario</p>
            </div>
        @else
            <!-- Vista Cuadrícula (con imágenes, mismo estilo que Productos) -->
            <div id="inventarioGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
                @foreach ($productos as $prod)
                    <article class="bg-white rounded-3xl border border-slate-100 shadow-soft hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group">
                        <div>
                            <!-- Imagen + Badges flotantes -->
                            <div class="relative aspect-[4/3] bg-slate-50 overflow-hidden border-b border-slate-100">
                                @if ($prod->imagen_url)
                                    <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <span class="material-symbols-outlined text-4xl">image</span>
                                    </div>
                                @endif

                                <!-- Disponible -->
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full font-extrabold text-[10px] backdrop-blur-md border shadow-2xs {{ $prod->stock_disponible > 3 ? 'bg-white/90 border-emerald-200 text-emerald-700' : ($prod->stock_disponible > 0 ? 'bg-white/90 border-amber-200 text-amber-700' : 'bg-white/90 border-rose-200 text-rose-700') }}">
                                    Disp: {{ $prod->stock_disponible }}
                                </span>

                                <!-- Lotes -->
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs bg-white/90 border-slate-200 text-[#008da2]">
                                    {{ $prod->lotesInventario->count() }} {{ $prod->lotesInventario->count() === 1 ? 'lote' : 'lotes' }}
                                </span>
                            </div>

                            <!-- Info del Producto -->
                            <div class="p-4 sm:p-5 space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="font-mono font-bold text-slate-400 truncate">{{ $prod->codigo }}</span>
                                    <span class="font-semibold text-[#008da2] truncate">{{ $prod->categoria->nombre }}</span>
                                </div>
                                <h2 class="font-heading font-extrabold text-sm sm:text-base text-[#0e1b2e] leading-snug line-clamp-2">
                                    {{ $prod->nombre }}
                                </h2>
                            </div>
                        </div>

                        <!-- Métricas de Stock -->
                        <div class="px-4 sm:px-5 pb-4 pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                            <div class="bg-slate-50/80 rounded-xl py-1.5 px-1">
                                <div class="text-[10px] font-semibold text-slate-400">Físico</div>
                                <div class="text-xs font-extrabold text-[#0e1b2e]">{{ $prod->stock_fisico }}</div>
                            </div>
                            <div class="bg-slate-50/80 rounded-xl py-1.5 px-1">
                                <div class="text-[10px] font-semibold text-slate-400">Reservado</div>
                                <div class="text-xs font-extrabold text-amber-600">{{ $prod->cantidad_reservada }}</div>
                            </div>
                            <div class="bg-slate-50/80 rounded-xl py-1.5 px-1">
                                <div class="text-[10px] font-semibold text-slate-400">Disponible</div>
                                <div class="text-xs font-extrabold {{ $prod->stock_disponible > 0 ? 'text-emerald-700' : 'text-rose-600' }}">{{ $prod->stock_disponible }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Vista Lista -->
            <div id="inventarioListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-4">Producto</th>
                                <th class="py-3.5 px-4">Categoría</th>
                                <th class="py-3.5 px-4 text-center">Stock Físico</th>
                                <th class="py-3.5 px-4 text-center">Reservado</th>
                                <th class="py-3.5 px-4 text-center">Disponible</th>
                                <th class="py-3.5 px-4">Lotes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @foreach ($productos as $prod)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 overflow-hidden shrink-0 border border-slate-100 flex items-center justify-center">
                                                @if ($prod->imagen_url)
                                                    <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="material-symbols-outlined text-slate-300 text-lg">image</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-sm text-[#0e1b2e] truncate">{{ $prod->nombre }}</div>
                                                <div class="font-mono text-[11px] font-semibold text-slate-400">{{ $prod->codigo }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $prod->categoria->nombre }}</td>
                                    <td class="py-3 px-4 text-center font-bold text-slate-700">{{ $prod->stock_fisico }}</td>
                                    <td class="py-3 px-4 text-center font-bold text-amber-600">{{ $prod->cantidad_reservada }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full font-extrabold text-xs {{ $prod->stock_disponible > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                            {{ $prod->stock_disponible }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 min-w-[280px]">
                                        @if ($prod->lotesInventario->isNotEmpty())
                                            <details class="group">
                                                <summary class="cursor-pointer list-none inline-flex items-center gap-1 text-[11px] font-extrabold text-finora-blue">
                                                    <span class="material-symbols-outlined text-sm">inventory_2</span>
                                                    Ver {{ $prod->lotesInventario->count() }} lote(s)
                                                </summary>
                                                <div class="mt-2 space-y-1.5">
                                                    @foreach ($prod->lotesInventario as $lote)
                                                        @php $alertaLote = $lote->alerta_vencimiento; @endphp
                                                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-2 text-[10px]">
                                                            <div class="flex items-center justify-between gap-2 font-bold text-slate-700">
                                                                <span class="truncate" title="{{ $lote->codigo_lote }}">{{ $lote->codigo_lote }}</span>
                                                                <span class="shrink-0 text-emerald-700">{{ $lote->cantidad_disponible }} disp.</span>
                                                            </div>
                                                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0.5 text-slate-500">
                                                                <span>Ciclo: {{ $lote->ciclo_natura ?: 'No informado' }}</span>
                                                                <span>Vence: {{ $lote->etiqueta_vencimiento }}</span>
                                                            </div>
                                                            @if($alertaLote)
                                                                <span class="mt-1 inline-flex rounded-full px-1.5 py-0.5 font-extrabold {{ $alertaLote === 'VENCIDO' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">{{ $alertaLote }}</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @else
                                            <span class="text-[10px] text-slate-400">Sin lotes registrados</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($productos->hasPages())
                <div class="mt-6">
                    {{ $productos->links() }}
                </div>
            @endif
        @endif
    </main>

    @include('partials.panel-footer')
</body>
</html>
