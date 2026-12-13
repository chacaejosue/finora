<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Productos</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>

    <!-- Tipografías de Google -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- Iconos Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Gestión de Productos</span>
                    </div>
                </a>
            </div>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Notificación de éxito -->
        @if (session('exito'))
            <div role="alert" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        <!-- Encabezado Minimalista -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Catálogo de Productos</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Fichas de productos, precios, stock y visibilidad web.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-productos-vista', 'gridId' => 'productosGridView', 'listId' => 'productosListView'])

                <a href="{{ route('panel.productos.create') }}"
                   class="btn-bounce inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-bold text-xs shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Nuevo Producto</span>
                </a>
            </div>
        </div>

        <!-- Barra de Filtros Minimalista -->
        <form method="GET" action="{{ route('panel.productos.index') }}" class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-100 shadow-soft mb-6 flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
            <div class="relative flex-1 min-w-0">
                <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       aria-label="Buscar por código o nombre"
                       placeholder="Buscar por código o nombre..."
                       class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl pl-10 pr-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] focus:border-transparent outline-none transition-all">
            </div>

            <div class="grid grid-cols-2 sm:flex items-center gap-2.5 shrink-0">
                <select id="categoria_id" name="categoria_id" aria-label="Categoría"
                        class="bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}
                        </option>
                    @endforeach
                </select>

                <select id="publicado" name="publicado" aria-label="Catálogo Público"
                        class="bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    <option value="">Todos los estados</option>
                    <option value="1" {{ request('publicado') === '1' ? 'selected' : '' }}>Visible en Web</option>
                    <option value="0" {{ request('publicado') === '0' ? 'selected' : '' }}>Ocultos en Web</option>
                </select>

                <div class="col-span-2 sm:col-span-1 flex items-center gap-2">
                    <button type="submit" class="w-full sm:w-auto py-2 px-4 bg-[#0e1b2e] text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">tune</span>
                        <span>Filtrar</span>
                    </button>
                    @if (request()->hasAny(['search', 'categoria_id', 'linea_id', 'publicado', 'activo']))
                        <a href="{{ route('panel.productos.index') }}" class="p-2 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 hover:text-[#0e1b2e] transition-colors inline-flex items-center justify-center shrink-0" title="Limpiar filtros">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Cuadrícula Moderna de Productos -->
        @if ($productos->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">inventory_2</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No se encontraron productos</p>
                <p class="text-xs text-slate-400 mt-1">Prueba ajustando los filtros o registra un nuevo producto.</p>
            </div>
        @else
            <div id="productosGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach ($productos as $prod)
                    <article data-producto-card="{{ $prod->id }}" class="bg-white rounded-3xl border border-slate-100 shadow-soft hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group {{ ! $prod->activo ? 'opacity-75' : '' }}">
                        <!-- Imagen + Badges flotantes -->
                        <div>
                            <div class="relative aspect-[4/3] bg-slate-50 overflow-hidden border-b border-slate-100">
                                @if ($prod->imagen_url)
                                    <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <span class="material-symbols-outlined text-4xl">image</span>
                                    </div>
                                @endif

                                <!-- Stock -->
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs {{ $prod->stock_disponible > 3 ? 'bg-white/90 border-emerald-200 text-emerald-700' : ($prod->stock_disponible > 0 ? 'bg-white/90 border-amber-200 text-amber-700' : 'bg-white/90 border-slate-200 text-slate-500') }}">
                                    Stock: {{ $prod->stock_disponible }}
                                </span>

                                <!-- Toggle Publicado -->
                                @if(auth()->user()?->rol === 'CONSULTOR')
                                    <form action="{{ route('panel.productos.toggle', $prod) }}" method="POST" class="absolute top-3 right-3 js-producto-toggle" data-producto-id="{{ $prod->id }}" data-campo="publicado">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="campo" value="publicado">
                                        <button type="submit"
                                                title="Cambiar visibilidad en tienda"
                                                class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs transition-colors {{ $prod->publicado ? 'bg-cyan-50/95 border-cyan-200 text-[#008da2] hover:bg-cyan-100' : 'bg-white/90 border-slate-200 text-slate-500 hover:bg-slate-100' }}">
                                            {{ $prod->publicado ? 'Visible en Web' : 'Oculto' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs {{ $prod->publicado ? 'bg-cyan-50/95 border-cyan-200 text-[#008da2]' : 'bg-white/90 border-slate-200 text-slate-500' }}">
                                        {{ $prod->publicado ? 'Visible en Web' : 'Oculto' }}
                                    </span>
                                @endif
                            </div>

                            <!-- Información Principal -->
                            <div class="p-4 sm:p-5 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="font-mono font-bold text-slate-400 truncate">{{ $prod->codigo }}</span>
                                    <span class="font-semibold text-[#008da2] truncate">
                                        {{ $prod->categoria->nombre }}@if($prod->linea) · {{ $prod->linea->nombre }}@endif
                                    </span>
                                </div>

                                <h2 class="font-heading font-extrabold text-sm sm:text-base text-[#0e1b2e] leading-snug line-clamp-2" title="{{ $prod->descripcion }}">
                                    {{ $prod->nombre }}
                                </h2>

                                <p class="text-[11px] text-slate-400 truncate flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px]">storefront</span>
                                    <span>{{ $prod->proveedor->nombre }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Precio + Estado + Acciones -->
                        <div class="px-4 sm:px-5 pb-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="font-heading font-black text-base text-[#0e1b2e]">
                                @money($prod->precio_venta_actual)
                            </span>

                            <div class="flex items-center gap-1">
                                @if(auth()->user()?->rol === 'CONSULTOR')
                                    <form action="{{ route('panel.productos.toggle', $prod) }}" method="POST" class="inline js-producto-toggle" data-producto-id="{{ $prod->id }}" data-campo="activo">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="campo" value="activo">
                                        <button type="submit"
                                                title="Cambiar estado"
                                                class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors {{ $prod->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 border-rose-200 text-rose-700 hover:bg-rose-100' }}">
                                            {{ $prod->activo ? 'Activo' : 'Inactivo' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $prod->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-rose-50 border-rose-200 text-rose-700' }}">
                                        {{ $prod->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                @endif

                                <a href="{{ route('panel.productos.edit', $prod) }}"
                                   class="p-1.5 text-slate-400 hover:text-[#008da2] hover:bg-cyan-50 rounded-full transition-colors"
                                   title="Editar producto">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>

                                @if(auth()->user()?->rol === 'CONSULTOR')
                                    <button type="button"
                                            onclick="abrirModalDesactivarProducto(this)"
                                            data-action="{{ route('panel.productos.toggle', $prod) }}"
                                            data-activo="{{ $prod->activo ? '1' : '0' }}"
                                            data-nombre="{{ $prod->nombre }}"
                                            data-codigo="{{ $prod->codigo }}"
                                            class="p-1.5 rounded-full transition-colors cursor-pointer {{ $prod->activo ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50' }}"
                                            title="{{ $prod->activo ? 'Desactivar producto' : 'Activar producto' }}">
                                        <span class="material-symbols-outlined text-[18px]">power_settings_new</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Vista en Lista Minimalista -->
            <div id="productosListView" class="hidden bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-4">Producto</th>
                                <th class="py-3.5 px-4">Categoría</th>
                                <th class="py-3.5 px-4">Precio</th>
                                <th class="py-3.5 px-4 text-center">Stock</th>
                                <th class="py-3.5 px-4 text-center">Web</th>
                                <th class="py-3.5 px-4 text-center">Estado</th>
                                <th class="py-3.5 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[#0e1b2e]">
                            @foreach ($productos as $prod)
                                <tr data-producto-row="{{ $prod->id }}" class="hover:bg-slate-50/70 transition-colors {{ ! $prod->activo ? 'opacity-70' : '' }}">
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
                                                <div class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                                    <span class="font-mono font-semibold">{{ $prod->codigo }}</span>
                                                    <span>&middot;</span>
                                                    <span class="truncate">{{ $prod->proveedor->nombre }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-[#0e1b2e]">{{ $prod->categoria->nombre }}</div>
                                        @if ($prod->linea)
                                            <div class="text-[10px] text-slate-400">{{ $prod->linea->nombre }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-[#0e1b2e] whitespace-nowrap">
                                        @money($prod->precio_venta_actual)
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold {{ $prod->stock_disponible > 3 ? 'text-emerald-700' : ($prod->stock_disponible > 0 ? 'text-amber-600' : 'text-slate-400') }}">
                                        {{ $prod->stock_disponible }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if(auth()->user()?->rol === 'CONSULTOR')
                                            <form action="{{ route('panel.productos.toggle', $prod) }}" method="POST" class="inline js-producto-toggle" data-producto-id="{{ $prod->id }}" data-campo="publicado">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="campo" value="publicado">
                                                <button type="submit" class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors {{ $prod->publicado ? 'bg-cyan-50 border-cyan-200 text-[#008da2] hover:bg-cyan-100' : 'bg-slate-100 border-slate-200 text-slate-500 hover:bg-slate-200' }}">
                                                    {{ $prod->publicado ? 'Visible en Web' : 'Oculto' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $prod->publicado ? 'bg-cyan-50 border-cyan-200 text-[#008da2]' : 'bg-slate-100 border-slate-200 text-slate-500' }}">
                                                {{ $prod->publicado ? 'Visible en Web' : 'Oculto' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if(auth()->user()?->rol === 'CONSULTOR')
                                            <form action="{{ route('panel.productos.toggle', $prod) }}" method="POST" class="inline js-producto-toggle" data-producto-id="{{ $prod->id }}" data-campo="activo">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="campo" value="activo">
                                                <button type="submit" class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors {{ $prod->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 border-rose-200 text-rose-700 hover:bg-rose-100' }}">
                                                    {{ $prod->activo ? 'Activo' : 'Inactivo' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $prod->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-rose-50 border-rose-200 text-rose-700' }}">
                                                {{ $prod->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('panel.productos.edit', $prod) }}" class="p-1.5 text-slate-400 hover:text-[#008da2] hover:bg-cyan-50 rounded-full transition-colors" title="Editar producto">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                            </a>
                                            @if(auth()->user()?->rol === 'CONSULTOR')
                                                <button type="button"
                                                        onclick="abrirModalDesactivarProducto(this)"
                                                        data-action="{{ route('panel.productos.toggle', $prod) }}"
                                                        data-activo="{{ $prod->activo ? '1' : '0' }}"
                                                        data-nombre="{{ $prod->nombre }}"
                                                        data-codigo="{{ $prod->codigo }}"
                                                        class="p-1.5 rounded-full transition-colors cursor-pointer {{ $prod->activo ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50' }}"
                                                        title="{{ $prod->activo ? 'Desactivar producto' : 'Activar producto' }}">
                                                    <span class="material-symbols-outlined text-[18px]">power_settings_new</span>
                                                </button>
                                            @endif
                                        </div>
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

    <!-- Modal Confirmar Desactivar Producto -->
    <div id="modalDesactivarProducto" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="desactivarProdTitulo">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3.5">
                <div id="desactivarProdIconWrap" class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">power_settings_new</span>
                </div>
                <div class="space-y-1 flex-1 min-w-0">
                    <h3 id="desactivarProdTitulo" class="font-heading text-base font-extrabold text-[#0e1b2e]">¿Desactivar producto?</h3>
                    <p id="desactivarProdMensaje" class="text-xs text-slate-500 leading-relaxed"></p>
                </div>
                <button type="button" onclick="cerrarModalDesactivarProducto()" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" aria-label="Cerrar">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formDesactivarProducto" method="POST" class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                @csrf
                @method('PATCH')
                <input type="hidden" name="campo" value="activo">
                <button type="button" onclick="cerrarModalDesactivarProducto()" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button id="desactivarProdSubmit" type="submit" class="px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700">
                    Sí, desactivar
                </button>
            </form>
        </div>
    </div>

    <script>
        function abrirModalDesactivarProducto(btn) {
            const modal = document.getElementById('modalDesactivarProducto');
            const card = modal?.querySelector('.modal-card');
            const form = document.getElementById('formDesactivarProducto');
            const titulo = document.getElementById('desactivarProdTitulo');
            const msg = document.getElementById('desactivarProdMensaje');
            const iconWrap = document.getElementById('desactivarProdIconWrap');
            const submitBtn = document.getElementById('desactivarProdSubmit');
            if (!modal || !card || !form || !msg) return;

            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            const estaActivo = btn.dataset.activo !== '0';
            const nombre = btn.dataset.nombre || 'este producto';
            const codigo = btn.dataset.codigo ? ` (${btn.dataset.codigo})` : '';
            form.action = btn.dataset.action;

            if (estaActivo) {
                if (titulo) titulo.textContent = '¿Desactivar producto?';
                msg.textContent = `Vas a desactivar "${nombre}"${codigo}. Dejará de mostrarse en el catálogo web y en nuevas ventas, pero se conservará su historial.`;
                if (iconWrap) iconWrap.className = 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
                if (submitBtn) {
                    submitBtn.textContent = 'Sí, desactivar';
                    submitBtn.className = 'px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700';
                }
            } else {
                if (titulo) titulo.textContent = '¿Activar producto?';
                msg.textContent = `Vas a reactivar "${nombre}"${codigo}. Volverá a estar disponible en el sistema para ventas y compras.`;
                if (iconWrap) iconWrap.className = 'w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0';
                if (submitBtn) {
                    submitBtn.textContent = 'Sí, activar';
                    submitBtn.className = 'px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-emerald-600 hover:bg-emerald-700';
                }
            }

            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function cerrarModalDesactivarProducto() {
            const modal = document.getElementById('modalDesactivarProducto');
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;

            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 240);
        }

        document.getElementById('modalDesactivarProducto')?.addEventListener('click', (e) => {
            if (e.target.id === 'modalDesactivarProducto') cerrarModalDesactivarProducto();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarModalDesactivarProducto();
        });

        document.querySelectorAll('.js-producto-toggle').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                if (!btn || btn.disabled) return;

                const productoId = form.dataset.productoId;
                const campo = form.dataset.campo;
                const body = new FormData(form);

                document.querySelectorAll(`.js-producto-toggle[data-producto-id="${productoId}"][data-campo="${campo}"] button`).forEach((b) => {
                    b.disabled = true;
                    b.classList.add('opacity-60');
                });

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body,
                    });

                    if (!res.ok) throw new Error('Error al actualizar estado');
                    const data = await res.json();
                    const activo = Boolean(data.valor);

                    document.querySelectorAll(`.js-producto-toggle[data-producto-id="${productoId}"][data-campo="${campo}"] button`).forEach((b) => {
                        if (campo === 'publicado') {
                            b.textContent = activo ? 'Visible en Web' : 'Oculto';
                            b.className = 'cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md border shadow-2xs transition-colors ' +
                                (activo
                                    ? 'bg-cyan-50/95 border-cyan-200 text-[#008da2] hover:bg-cyan-100'
                                    : 'bg-white/90 border-slate-200 text-slate-500 hover:bg-slate-100');
                        } else {
                            b.textContent = activo ? 'Activo' : 'Inactivo';
                            b.className = 'cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors ' +
                                (activo
                                    ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100'
                                    : 'bg-rose-50 border-rose-200 text-rose-700 hover:bg-rose-100');
                        }
                    });

                    if (campo === 'activo') {
                        document.querySelector(`[data-producto-card="${productoId}"]`)?.classList.toggle('opacity-75', !activo);
                        document.querySelector(`[data-producto-row="${productoId}"]`)?.classList.toggle('opacity-70', !activo);
                    }
                } catch (err) {
                    form.submit();
                } finally {
                    document.querySelectorAll(`.js-producto-toggle[data-producto-id="${productoId}"][data-campo="${campo}"] button`).forEach((b) => {
                        b.disabled = false;
                        b.classList.remove('opacity-60');
                    });
                }
            });
        });
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
