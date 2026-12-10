<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Proveedores</title>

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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Proveedores Comerciales</span>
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
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Proveedores</h1>
                    <span class="text-xs font-bold text-slate-500 bg-white px-2.5 py-0.5 rounded-full border border-slate-200/70">{{ $proveedores->total() }}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Administra tus proveedores, contactos y marcas comerciales.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-proveedores-vista', 'gridId' => 'proveedoresGridView', 'listId' => 'proveedoresListView'])
                <a href="{{ route('panel.proveedores.create') }}"
                   class="btn-bounce inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white font-bold text-xs shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Nuevo Proveedor</span>
                </a>
            </div>
        </div>

        @if ($proveedores->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">storefront</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No hay proveedores registrados</p>
                <p class="text-xs text-slate-400 mt-1">Registra tu primer proveedor para asociar productos y compras.</p>
            </div>
        @else
            <!-- Vista Cuadrícula -->
            <div id="proveedoresGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach ($proveedores as $prov)
                            <article class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft hover:shadow-md transition-all flex flex-col justify-between gap-4 {{ ! $prov->activo ? 'opacity-75' : '' }}">
                                <div class="space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="w-9 h-9 rounded-2xl bg-cyan-50 text-[#00a3bd] flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">storefront</span>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $prov->activo ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-rose-50 text-rose-700 border border-rose-200/70' }}">
                                            {{ $prov->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="font-heading font-extrabold text-sm text-[#0e1b2e]">{{ $prov->nombre }}</h3>
                                        <p class="text-xs text-slate-500 mt-1 truncate">{{ $prov->email ?: 'Sin correo' }}</p>
                                        @if ($prov->telefono)
                                            <p class="text-[11px] text-slate-400">{{ $prov->telefono }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold text-slate-500">
                                        {{ $prov->productos_count }} {{ $prov->productos_count === 1 ? 'producto' : 'productos' }}
                                    </span>
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('panel.proveedores.edit', $prov) }}"
                                           class="p-1.5 text-slate-400 hover:text-[#00a3bd] hover:bg-cyan-50 rounded-full transition-colors"
                                           title="Editar proveedor">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                        @if ($prov->productos_count === 0 && $prov->compras_count === 0)
                                            <button type="button" onclick="abrirModalConfirmarProveedor(this)"
                                                    data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                    data-nombre="{{ $prov->nombre }}"
                                                    data-tipo="eliminar"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-full transition-colors cursor-pointer"
                                                    title="Eliminar proveedor">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        @elseif ($prov->activo)
                                            <button type="button" onclick="abrirModalConfirmarProveedor(this)"
                                                    data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                    data-nombre="{{ $prov->nombre }}"
                                                    data-tipo="desactivar"
                                                    class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-full transition-colors cursor-pointer"
                                                    title="Desactivar proveedor">
                                                <span class="material-symbols-outlined text-[18px]">power_settings_new</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Vista Lista -->
                    <div id="proveedoresListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50/80 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-bold">
                                    <tr>
                                        <th class="py-3 px-4">Nombre</th>
                                        <th class="py-3 px-4">Contacto</th>
                                        <th class="py-3 px-4 text-center">Productos</th>
                                        <th class="py-3 px-4 text-center">Estado</th>
                                        <th class="py-3 px-4 text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-[#0e1b2e]">
                                    @foreach ($proveedores as $prov)
                                        <tr class="hover:bg-slate-50/70 transition-colors">
                                            <td class="py-3 px-4 font-bold text-[#0e1b2e]">{{ $prov->nombre }}</td>
                                            <td class="py-3 px-4 text-slate-600">
                                                <div>{{ $prov->email ?: '-' }}</div>
                                                <div class="text-[10px] text-slate-400">{{ $prov->telefono ?: '' }}</div>
                                            </td>
                                            <td class="py-3 px-4 text-center font-bold">{{ $prov->productos_count }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $prov->activo ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                                                    {{ $prov->activo ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                                <a href="{{ route('panel.proveedores.edit', $prov) }}"
                                                   class="p-1 text-slate-400 hover:text-finora-blue rounded inline-flex items-center transition-colors" title="Editar proveedor">
                                                    <span class="material-symbols-outlined text-base">edit</span>
                                                </a>
                                                @if ($prov->productos_count === 0 && $prov->compras_count === 0)
                                                    <button type="button" onclick="abrirModalConfirmarProveedor(this)"
                                                            data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                            data-nombre="{{ $prov->nombre }}"
                                                            data-tipo="eliminar"
                                                            class="p-1 text-slate-400 hover:text-red-600 rounded cursor-pointer transition-colors" title="Eliminar proveedor">
                                                        <span class="material-symbols-outlined text-base">delete</span>
                                                    </button>
                                                @elseif ($prov->activo)
                                                    <button type="button" onclick="abrirModalConfirmarProveedor(this)"
                                                            data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                            data-nombre="{{ $prov->nombre }}"
                                                            data-tipo="desactivar"
                                                            class="p-1 text-slate-400 hover:text-amber-600 rounded cursor-pointer transition-colors" title="Desactivar proveedor">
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

                    @if ($proveedores->hasPages())
                        <div class="mt-6">
                            {{ $proveedores->links() }}
                        </div>
                    @endif
        @endif

    <!-- Modal Confirmar Eliminar / Desactivar Proveedor (Fade In / Fade Out) -->
    <div id="modalConfirmarProveedor" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3.5">
                <div id="confirmProvIconWrap" class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <span id="confirmProvIcon" class="material-symbols-outlined text-[22px]">delete</span>
                </div>
                <div class="space-y-1 flex-1">
                    <h3 id="confirmProvTitulo" class="font-heading text-base font-extrabold text-finora-navy">¿Eliminar proveedor?</h3>
                    <p id="confirmProvMensaje" class="text-xs text-slate-500 leading-relaxed"></p>
                </div>
                <button type="button" onclick="cerrarModalSuave('modalConfirmarProveedor')" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formConfirmarProveedor" method="POST" class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                @csrf
                @method('DELETE')
                <button type="button" onclick="cerrarModalSuave('modalConfirmarProveedor')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button id="confirmProvSubmitBtn" type="submit" class="px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-red-600 hover:bg-red-700">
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

        function abrirModalConfirmarProveedor(btn) {
            const esEliminar = btn.dataset.tipo === 'eliminar';
            const nombre = btn.dataset.nombre || '';
            document.getElementById('formConfirmarProveedor').action = btn.dataset.action;

            const iconWrap = document.getElementById('confirmProvIconWrap');
            const icon = document.getElementById('confirmProvIcon');
            const titulo = document.getElementById('confirmProvTitulo');
            const mensaje = document.getElementById('confirmProvMensaje');
            const submitBtn = document.getElementById('confirmProvSubmitBtn');

            if (esEliminar) {
                iconWrap.className = 'w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0';
                icon.textContent = 'delete';
                titulo.textContent = `Eliminar "${nombre}"`;
                mensaje.textContent = 'Este proveedor no tiene productos ni compras asociados y se eliminará permanentemente del sistema.';
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-red-600 hover:bg-red-700';
                submitBtn.textContent = 'Sí, eliminar';
            } else {
                iconWrap.className = 'w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0';
                icon.textContent = 'power_settings_new';
                titulo.textContent = `Desactivar "${nombre}"`;
                mensaje.textContent = 'Este proveedor tiene productos o compras asociados, por lo que se desactivará sin perder el historial.';
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-amber-500 hover:bg-amber-600';
                submitBtn.textContent = 'Sí, desactivar';
            }

            abrirModalSuave('modalConfirmarProveedor');
        }

        if (!window._finoraProvEscBound) {
            window._finoraProvEscBound = true;
            document.getElementById('modalConfirmarProveedor')?.addEventListener('click', (e) => {
                if (e.target.id === 'modalConfirmarProveedor') cerrarModalSuave('modalConfirmarProveedor');
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const el = document.getElementById('modalConfirmarProveedor');
                    if (el && !el.classList.contains('hidden')) cerrarModalSuave('modalConfirmarProveedor');
                }
            });
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
