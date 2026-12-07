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
<body class="h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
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

            <div class="flex items-center gap-3">
                <a href="{{ route('panel.productos.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:text-finora-navy hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    <span>Productos</span>
                </a>
            </div>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Formulario de Alta -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm h-fit">
                <h2 class="font-heading text-lg font-bold text-finora-navy mb-4">Registrar Categoría</h2>

                <form action="{{ route('panel.categorias.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nombre" class="block text-xs font-bold text-finora-navy mb-1">Nombre de la Categoría *</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej. Perfumería" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>

                    <div>
                        <label for="descripcion" class="block text-xs font-bold text-finora-navy mb-1">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3" placeholder="Descripción opcional..." class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">{{ old('descripcion') }}</textarea>
                    </div>

                    <button type="submit" class="finora-gradient-btn w-full py-2.5 rounded-xl text-white font-heading font-semibold text-xs shadow-finora-btn cursor-pointer">
                        Guardar Categoría
                    </button>
                </form>
            </div>

            <!-- Tabla de Categorías -->
            <div class="finora-data-card lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-4 bg-[#F8FAFC] border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-heading text-sm font-bold text-finora-navy">Categorías Registradas</h2>
                    <span class="text-xs text-finora-subtle font-medium">{{ $categorias->total() }} registros</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3 px-4">Nombre</th>
                                <th class="py-3 px-4">Descripción</th>
                                <th class="py-3 px-4 text-center">Productos</th>
                                <th class="py-3 px-4 text-center">Estado</th>
                                <th class="py-3 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @forelse ($categorias as $cat)
                                <tr>
                                    <td class="py-3 px-4 font-bold text-finora-navy">
                                        {{ $cat->nombre }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        {{ $cat->descripcion ?: '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold">
                                        {{ $cat->productos_count }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cat->activo ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                                            {{ $cat->activo ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick="abrirModalEditarCategoria(this)"
                                            data-action="{{ route('panel.categorias.update', $cat) }}"
                                            data-nombre="{{ $cat->nombre }}"
                                            data-descripcion="{{ $cat->descripcion }}"
                                            data-activo="{{ $cat->activo ? '1' : '0' }}"
                                            class="p-1 text-slate-400 hover:text-finora-blue rounded cursor-pointer"
                                            title="Editar categoría"
                                        >
                                            <span class="material-symbols-outlined text-base">edit</span>
                                        </button>

                                        @if ($cat->productos_count === 0)
                                            <button
                                                type="button"
                                                onclick="abrirModalConfirmarCategoria(this)"
                                                data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                data-nombre="{{ $cat->nombre }}"
                                                data-tipo="eliminar"
                                                class="p-1 text-slate-400 hover:text-red-600 rounded cursor-pointer transition-colors"
                                                title="Eliminar categoría"
                                            >
                                                <span class="material-symbols-outlined text-base">delete</span>
                                            </button>
                                        @elseif ($cat->activo)
                                            <button
                                                type="button"
                                                onclick="abrirModalConfirmarCategoria(this)"
                                                data-action="{{ route('panel.categorias.destroy', $cat) }}"
                                                data-nombre="{{ $cat->nombre }}"
                                                data-tipo="desactivar"
                                                class="p-1 text-slate-400 hover:text-amber-600 rounded cursor-pointer transition-colors"
                                                title="Desactivar categoría"
                                            >
                                                <span class="material-symbols-outlined text-base">power_settings_new</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-finora-subtle">No hay categorías registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categorias->hasPages())
                    <div class="p-3 border-t border-slate-200">
                        {{ $categorias->links() }}
                    </div>
                @endif
            </div>
        </div>

    <!-- Modal Editar Categoría (Fade In / Fade Out) -->
    <div id="modalEditarCategoria" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-2xl bg-cyan-50 text-finora-blue flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                    </div>
                    <h3 class="font-heading text-base font-extrabold text-finora-navy">Editar Categoría</h3>
                </div>
                <button type="button" onclick="cerrarModalSuave('modalEditarCategoria')" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formEditarCategoria" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_nombre" class="block text-xs font-bold text-finora-navy mb-1">Nombre de la Categoría *</label>
                    <input type="text" id="edit_nombre" name="nombre" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                </div>

                <div>
                    <label for="edit_descripcion" class="block text-xs font-bold text-finora-navy mb-1">Descripción</label>
                    <textarea id="edit_descripcion" name="descripcion" rows="3" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none"></textarea>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-finora-navy cursor-pointer">
                    <input type="checkbox" id="edit_activo" name="activo" value="1" class="rounded border-slate-300 text-finora-blue focus:ring-finora-blue">
                    <span>Categoría activa (visible en catálogo)</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalSuave('modalEditarCategoria')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="finora-gradient-btn px-5 py-2 rounded-xl text-white font-heading font-semibold text-xs shadow-finora-btn cursor-pointer">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Confirmar Eliminar / Desactivar Categoría (Fade In / Fade Out) -->
    <div id="modalConfirmarCategoria" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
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

        function abrirModalEditarCategoria(btn) {
            document.getElementById('formEditarCategoria').action = btn.dataset.action;
            document.getElementById('edit_nombre').value = btn.dataset.nombre || '';
            document.getElementById('edit_descripcion').value = btn.dataset.descripcion || '';
            document.getElementById('edit_activo').checked = btn.dataset.activo === '1';
            abrirModalSuave('modalEditarCategoria');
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
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    ['modalEditarCategoria', 'modalConfirmarCategoria'].forEach((id) => {
                        const el = document.getElementById(id);
                        if (el && !el.classList.contains('hidden')) cerrarModalSuave(id);
                    });
                }
            });
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
