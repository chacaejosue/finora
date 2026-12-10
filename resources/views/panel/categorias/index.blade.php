<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Categorías</title>

    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.productos.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Categorías de Catálogo</span>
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
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 text-sm font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Encabezado Minimalista (mismo estilo que Productos) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Categorías</h1>
                    <span class="text-xs font-bold text-slate-500 bg-white px-2.5 py-0.5 rounded-full border border-slate-200/70">{{ $categorias->total() }}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Organiza las líneas y secciones del catálogo comercial.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-categorias-vista', 'gridId' => 'categoriasGridView', 'listId' => 'categoriasListView'])
                <a href="{{ route('panel.categorias.create') }}"
                   class="btn-bounce inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white font-bold text-xs shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Nueva Categoría</span>
                </a>
            </div>
        </div>

        @if ($categorias->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">category</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No hay categorías registradas</p>
                <p class="text-xs text-slate-400 mt-1">Crea tu primera categoría para empezar a organizar el catálogo.</p>
            </div>
        @else
            <!-- Vista Cuadrícula -->
            <div id="categoriasGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach ($categorias as $cat)
                            <article class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft hover:shadow-md transition-all flex flex-col justify-between gap-4 {{ ! $cat->activo ? 'opacity-75' : '' }}">
                                <div class="space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="w-9 h-9 rounded-2xl bg-cyan-50 text-[#00a3bd] flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">category</span>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cat->activo ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                            {{ $cat->activo ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="font-heading font-extrabold text-sm text-[#0e1b2e]">{{ $cat->nombre }}</h3>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $cat->descripcion ?: 'Sin descripción' }}</p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold text-slate-500">
                                        {{ $cat->productos_count }} {{ $cat->productos_count === 1 ? 'producto' : 'productos' }}
                                    </span>
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('panel.categorias.edit', $cat) }}"
                                           class="p-1.5 text-slate-400 hover:text-[#00a3bd] hover:bg-cyan-50 rounded-full transition-colors"
                                           title="Editar categoría">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        @if ($cat->productos_count === 0)
                                            <button type="button" onclick="abrirModalConfirmarCategoria(this)"
                                                    data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                    data-nombre="{{ $cat->nombre }}"
                                                    data-tipo="eliminar"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-full transition-colors cursor-pointer"
                                                    title="Eliminar categoría">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        @elseif ($cat->activo)
                                            <button type="button" onclick="abrirModalConfirmarCategoria(this)"
                                                    data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                    data-nombre="{{ $cat->nombre }}"
                                                    data-tipo="desactivar"
                                                    class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-full transition-colors cursor-pointer"
                                                    title="Desactivar categoría">
                                                <span class="material-symbols-outlined text-[18px]">power_settings_new</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Vista Lista -->
                    <div id="categoriasListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50/80 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-bold">
                                    <tr>
                                        <th class="py-3 px-4">Nombre</th>
                                        <th class="py-3 px-4">Descripción</th>
                                        <th class="py-3 px-4 text-center">Productos</th>
                                        <th class="py-3 px-4 text-center">Estado</th>
                                        <th class="py-3 px-4 text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-[#0e1b2e]">
                                    @foreach ($categorias as $cat)
                                        <tr class="hover:bg-slate-50/70 transition-colors">
                                            <td class="py-3 px-4 font-bold text-[#0e1b2e]">{{ $cat->nombre }}</td>
                                            <td class="py-3 px-4 text-slate-600">{{ $cat->descripcion ?: '-' }}</td>
                                            <td class="py-3 px-4 text-center font-bold">{{ $cat->productos_count }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cat->activo ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                                                    {{ $cat->activo ? 'Activa' : 'Inactiva' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                                <a href="{{ route('panel.categorias.edit', $cat) }}"
                                                   class="p-1 text-slate-400 hover:text-finora-blue rounded inline-flex items-center" title="Editar categoría">
                                                    <span class="material-symbols-outlined text-base">edit</span>
                                                </a>
                                                @if ($cat->productos_count === 0)
                                                    <button type="button" onclick="abrirModalConfirmarCategoria(this)"
                                                            data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                            data-nombre="{{ $cat->nombre }}"
                                                            data-tipo="eliminar"
                                                            class="p-1 text-slate-400 hover:text-red-600 rounded cursor-pointer transition-colors" title="Eliminar categoría">
                                                        <span class="material-symbols-outlined text-base">delete</span>
                                                    </button>
                                                @elseif ($cat->activo)
                                                    <button type="button" onclick="abrirModalConfirmarCategoria(this)"
                                                            data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                            data-nombre="{{ $cat->nombre }}"
                                                            data-tipo="desactivar"
                                                            class="p-1 text-slate-400 hover:text-amber-600 rounded cursor-pointer transition-colors" title="Desactivar categoría">
                                                        <span class="material-symbols-outlined text-base">power_settings_new</span>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if ($categorias->hasPages())
                        <div class="mt-6">
                            {{ $categorias->links() }}
                        </div>
                    @endif
        @endif

    <!-- Modal Confirmar Eliminar / Desactivar Categoría (Fade In / Fade Out) -->
    <div id="modalConfirmarCategoria" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3.5">
                <div id="confirmCatIconWrap" class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <span id="confirmCatIcon" class="material-symbols-outlined text-[22px]">delete</span>
                </div>
                <div class="space-y-1 flex-1">
                    <h3 id="confirmCatTitulo" class="font-heading text-base font-extrabold text-finora-navy">¿Eliminar categoría?</h3>
                    <p id="confirmCatMensaje" class="text-xs text-slate-500 leading-relaxed"></p>
                </div>
                <button type="button" onclick="cerrarModalSuave('modalConfirmarCategoria')" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formConfirmarCategoria" method="POST" class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                @csrf
                @method('DELETE')
                <button type="button" onclick="cerrarModalSuave('modalConfirmarCategoria')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button id="confirmCatSubmitBtn" type="submit" class="px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-red-600 hover:bg-red-700">
                    Sí, eliminar
                </button>
            </form>
        </div>
    </div>

    <script>
        function abrirModalSuave(modalId) {
            const modal = document.getElementById(modalId);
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

        function cerrarModalSuave(modalId) {
            const modal = document.getElementById(modalId);
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 200);
        }

        function abrirModalConfirmarCategoria(btn) {
            const esEliminar = btn.dataset.tipo === 'eliminar';
            const nombre = btn.dataset.nombre || '';
            document.getElementById('formConfirmarCategoria').action = btn.dataset.action;

            const iconWrap = document.getElementById('confirmCatIconWrap');
            const icon = document.getElementById('confirmCatIcon');
            const titulo = document.getElementById('confirmCatTitulo');
            const mensaje = document.getElementById('confirmCatMensaje');
            const submitBtn = document.getElementById('confirmCatSubmitBtn');

            if (esEliminar) {
                iconWrap.className = 'w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0';
                icon.textContent = 'delete';
                titulo.textContent = `Eliminar "${nombre}"`;
                mensaje.textContent = 'Esta categoría no tiene productos asociados y se eliminará permanentemente del sistema.';
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-red-600 hover:bg-red-700';
                submitBtn.textContent = 'Sí, eliminar';
            } else {
                iconWrap.className = 'w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0';
                icon.textContent = 'power_settings_new';
                titulo.textContent = `Desactivar "${nombre}"`;
                mensaje.textContent = 'Esta categoría tiene productos asociados, por lo que se desactivará para ocultarla del catálogo público sin perder el historial.';
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-amber-500 hover:bg-amber-600';
                submitBtn.textContent = 'Sí, desactivar';
            }

            abrirModalSuave('modalConfirmarCategoria');
        }

        if (!window._finoraCatEscBound) {
            window._finoraCatEscBound = true;
            document.getElementById('modalConfirmarCategoria')?.addEventListener('click', (e) => {
                if (e.target.id === 'modalConfirmarCategoria') cerrarModalSuave('modalConfirmarCategoria');
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const el = document.getElementById('modalConfirmarCategoria');
                    if (el && !el.classList.contains('hidden')) cerrarModalSuave('modalConfirmarCategoria');
                }
            });
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
