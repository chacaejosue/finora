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

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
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
                <button type="button" onclick="abrirModalAjusteInventario()" class="btn-bounce px-4 py-2 bg-[#008da2] hover:bg-[#007c91] text-white rounded-full font-bold text-xs inline-flex items-center gap-1.5 shadow-xs transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-sm">tune</span>
                    Ajustar Stock
                </button>
            </div>
        </div>

        <form method="GET" action="{{ route('panel.inventario.index') }}" class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-100 shadow-soft mb-6 flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
            @if (request()->boolean('stock_critico'))
                <input type="hidden" name="stock_critico" value="1">
            @endif
            <div class="relative flex-1 min-w-0">
                <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       aria-label="Buscar por producto o código"
                       placeholder="Buscar por producto o código..."
                       class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl pl-10 pr-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] focus:border-transparent outline-none transition-all">
            </div>

            <div class="grid grid-cols-2 sm:flex items-center gap-2.5 shrink-0">
                <input type="text" id="ciclo" name="ciclo" value="{{ request('ciclo') }}"
                       aria-label="Ciclo"
                       placeholder="Ciclo (ej. 16)"
                       class="w-full sm:w-28 bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">

                <input type="text" id="lote" name="lote" value="{{ request('lote') }}"
                       aria-label="Lote"
                       placeholder="Lote exacto"
                       class="w-full sm:w-32 bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">

                <select id="vencimiento" name="vencimiento" aria-label="Vencimiento"
                        class="col-span-2 sm:col-span-1 bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    <option value="">Todos los vencimientos</option>
                    <option value="proximos" @selected(request('vencimiento') === 'proximos')>Próximos 90 días</option>
                    <option value="vencidos" @selected(request('vencimiento') === 'vencidos')>Vencidos</option>
                    <option value="sin_fecha" @selected(request('vencimiento') === 'sin_fecha')>Sin fecha</option>
                </select>

                <div class="col-span-2 sm:col-span-1 flex items-center gap-2">
                    <button type="submit" class="w-full sm:w-auto py-2 px-4 bg-[#0e1b2e] text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">tune</span>
                        <span>Filtrar</span>
                    </button>
                    @if (request()->hasAny(['search', 'ciclo', 'lote', 'vencimiento', 'stock_critico']))
                        <a href="{{ route('panel.inventario.index') }}" class="p-2 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 hover:text-[#0e1b2e] transition-colors inline-flex items-center justify-center shrink-0" title="Limpiar filtros">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if (request()->boolean('stock_critico'))
            <div class="animate-fade-in-down mb-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-2.5 text-xs">
                <div class="flex items-center gap-2 text-amber-900 font-semibold">
                    <span class="material-symbols-outlined text-[16px] text-amber-600">warning</span>
                    <span>Mostrando solo productos con <strong>stock crítico (&le; 3 unidades)</strong>.</span>
                </div>
                <a href="{{ route('panel.inventario.index', request()->except('stock_critico')) }}" class="font-bold text-amber-800 hover:text-amber-950 underline whitespace-nowrap">
                    Quitar filtro
                </a>
            </div>
        @endif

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
                                @php
                                    $lotesCard = $prod->lotesInventario;
                                    $lotesCount = $lotesCard->count();
                                @endphp
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs bg-white/90 border-slate-200 text-[#008da2] max-w-[65%] truncate">
                                    @if ($lotesCount === 1)
                                        Lote {{ $lotesCard->first()->codigo_lote }}
                                    @else
                                        {{ $lotesCount }} lotes
                                    @endif
                                </span>
                            </div>

                            <!-- Info del Producto -->
                            <div class="p-4 sm:p-5 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="font-mono font-bold text-slate-400 truncate">{{ $prod->codigo }}</span>
                                    <span class="font-semibold text-[#008da2] truncate">{{ $prod->categoria->nombre }}</span>
                                </div>
                                <h2 class="font-heading font-extrabold text-sm sm:text-base text-[#0e1b2e] leading-snug line-clamp-2">
                                    {{ $prod->nombre }}
                                </h2>
                                @if ($lotesCount > 0)
                                    <div class="flex flex-wrap gap-1 pt-0.5">
                                        @foreach ($lotesCard->take(3) as $lote)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-cyan-50/70 border border-cyan-100 text-[10px] font-semibold text-[#008da2]">
                                                <span class="font-mono font-bold">{{ $lote->codigo_lote }}</span>
                                                <span class="text-slate-500">({{ $lote->cantidad_disponible }})</span>
                                            </span>
                                        @endforeach
                                        @if ($lotesCount > 3)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 text-[10px] font-bold text-slate-500">+{{ $lotesCount - 3 }}</span>
                                        @endif
                                    </div>
                                @endif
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

    <!-- Modal Ajuste Manual de Inventario -->
    <div id="modalAjusteInventario" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="ajusteInvTitulo">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-2xl bg-cyan-50 text-[#008da2] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">tune</span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 id="ajusteInvTitulo" class="font-heading text-base font-extrabold text-[#0e1b2e]">Ajustar Stock</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Registra una entrada o salida manual justificada en el Kárdex.</p>
                </div>
                <button type="button" onclick="cerrarModalAjusteInventario()" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" aria-label="Cerrar">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form action="{{ route('panel.inventario.ajuste') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="ajuste_producto_id" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Producto <span class="text-rose-500">*</span></label>
                    <select id="ajuste_producto_id" name="producto_id" required
                            class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                        <option value="">Seleccionar producto...</option>
                        @foreach ($productosAjuste as $pAjuste)
                            <option value="{{ $pAjuste->id }}" @selected(old('producto_id') == $pAjuste->id)>{{ $pAjuste->nombre }} ({{ $pAjuste->codigo }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="ajuste_tipo" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Tipo <span class="text-rose-500">*</span></label>
                        <select id="ajuste_tipo" name="tipo" required
                                class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                            <option value="AJUSTE_ENTRADA" @selected(old('tipo') === 'AJUSTE_ENTRADA')>Entrada (+)</option>
                            <option value="AJUSTE_SALIDA" @selected(old('tipo') === 'AJUSTE_SALIDA')>Salida (-)</option>
                        </select>
                    </div>
                    <div>
                        <label for="ajuste_cantidad" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Cantidad <span class="text-rose-500">*</span></label>
                        <input type="number" id="ajuste_cantidad" name="cantidad" min="1" value="{{ old('cantidad') }}" required placeholder="1"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-bold text-[#008da2] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    </div>
                </div>

                <div>
                    <label for="ajuste_observacion" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Motivo / observación <span class="text-rose-500">*</span></label>
                    <input type="text" id="ajuste_observacion" name="observacion" maxlength="255" value="{{ old('observacion') }}" required placeholder="Ej. Conteo físico o merma"
                           class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalAjusteInventario()" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-bounce px-5 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer">
                        Registrar Ajuste
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalAjusteInventario() {
            const modal = document.getElementById('modalAjusteInventario');
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function cerrarModalAjusteInventario() {
            const modal = document.getElementById('modalAjusteInventario');
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 240);
        }

        document.getElementById('modalAjusteInventario')?.addEventListener('click', (e) => {
            if (e.target.id === 'modalAjusteInventario') cerrarModalAjusteInventario();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarModalAjusteInventario();
        });
        @if ($errors->has('cantidad') || $errors->has('producto_id') || $errors->has('tipo') || $errors->has('observacion'))
            document.addEventListener('DOMContentLoaded', abrirModalAjusteInventario);
        @endif
    </script>
</body>
</html>
