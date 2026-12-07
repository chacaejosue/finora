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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Proveedores Comerciales</span>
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
                <h2 class="font-heading text-lg font-bold text-finora-navy mb-4">Registrar Proveedor</h2>

                <form action="{{ route('panel.proveedores.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nombre" class="block text-xs font-bold text-finora-navy mb-1">Nombre del Proveedor *</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej. Natura Cosméticos" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>

                    <div>
                        <label for="telefono" class="block text-xs font-bold text-finora-navy mb-1">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="+56 9 1234 5678" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-finora-navy mb-1">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="proveedor@email.com" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>

                    <div>
                        <label for="sitio_web" class="block text-xs font-bold text-finora-navy mb-1">Sitio Web</label>
                        <input type="url" id="sitio_web" name="sitio_web" value="{{ old('sitio_web') }}" placeholder="https://..." class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>

                    <button type="submit" class="finora-gradient-btn w-full py-2.5 rounded-xl text-white font-heading font-semibold text-xs shadow-finora-btn cursor-pointer">
                        Guardar Proveedor
                    </button>
                </form>
            </div>

            <!-- Tabla de Proveedores -->
            <div class="finora-data-card lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-4 bg-[#F8FAFC] border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-heading text-sm font-bold text-finora-navy">Proveedores Registrados</h2>
                    <span class="text-xs text-finora-subtle font-medium">{{ $proveedores->total() }} registros</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3 px-4">Nombre</th>
                                <th class="py-3 px-4">Contacto</th>
                                <th class="py-3 px-4 text-center">Productos</th>
                                <th class="py-3 px-4 text-center">Estado</th>
                                <th class="py-3 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @forelse ($proveedores as $prov)
                                <tr>
                                    <td class="py-3 px-4 font-bold text-finora-navy">
                                        {{ $prov->nombre }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        <div>{{ $prov->email ?: '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $prov->telefono ?: '' }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold">
                                        {{ $prov->productos_count }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $prov->activo ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                                            {{ $prov->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick="abrirModalEditarProveedor(this)"
                                            data-action="{{ route('panel.proveedores.update', $prov) }}"
                                            data-nombre="{{ $prov->nombre }}"
                                            data-telefono="{{ $prov->telefono }}"
                                            data-email="{{ $prov->email }}"
                                            data-sitio-web="{{ $prov->sitio_web }}"
                                            data-activo="{{ $prov->activo ? '1' : '0' }}"
                                            class="p-1 text-slate-400 hover:text-finora-blue rounded cursor-pointer transition-colors"
                                            title="Editar proveedor"
                                        >
                                            <span class="material-symbols-outlined text-base">edit</span>
                                        </button>

                                        @if ($prov->productos_count === 0 && $prov->compras_count === 0)
                                            <button
                                                type="button"
                                                onclick="abrirModalConfirmarProveedor(this)"
                                                data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                data-nombre="{{ $prov->nombre }}"
                                                data-tipo="eliminar"
                                                class="p-1 text-slate-400 hover:text-red-600 rounded cursor-pointer transition-colors"
                                                title="Eliminar proveedor"
                                            >
                                                <span class="material-symbols-outlined text-base">delete</span>
                                            </button>
                                        @elseif ($prov->activo)
                                            <button
                                                type="button"
                                                onclick="abrirModalConfirmarProveedor(this)"
                                                data-action="{{ route('panel.proveedores.destroy', $prov) }}"
                                                data-nombre="{{ $prov->nombre }}"
                                                data-tipo="desactivar"
                                                class="p-1 text-slate-400 hover:text-amber-600 rounded cursor-pointer transition-colors"
                                                title="Desactivar proveedor"
                                            >
                                                <span class="material-symbols-outlined text-base">power_settings_new</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-finora-subtle">No hay proveedores registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($proveedores->hasPages())
                    <div class="p-3 border-t border-slate-200">
                        {{ $proveedores->links() }}
                    </div>
                @endif
            </div>
        </div>

    <!-- Modal Editar Proveedor (Fade In / Fade Out) -->
    <div id="modalEditarProveedor" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-2xl bg-cyan-50 text-finora-blue flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                    </div>
                    <h3 class="font-heading text-base font-extrabold text-finora-navy">Editar Proveedor</h3>
                </div>
                <button type="button" onclick="cerrarModalSuave('modalEditarProveedor')" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formEditarProveedor" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_prov_nombre" class="block text-xs font-bold text-finora-navy mb-1">Nombre del Proveedor *</label>
                    <input type="text" id="edit_prov_nombre" name="nombre" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                </div>

                <div>
                    <label for="edit_prov_telefono" class="block text-xs font-bold text-finora-navy mb-1">Teléfono</label>
                    <input type="text" id="edit_prov_telefono" name="telefono" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                </div>

                <div>
                    <label for="edit_prov_email" class="block text-xs font-bold text-finora-navy mb-1">Correo electrónico</label>
                    <input type="email" id="edit_prov_email" name="email" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                </div>

                <div>
                    <label for="edit_prov_sitio_web" class="block text-xs font-bold text-finora-navy mb-1">Sitio Web</label>
                    <input type="url" id="edit_prov_sitio_web" name="sitio_web" placeholder="https://..." class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-finora-navy cursor-pointer">
                    <input type="checkbox" id="edit_prov_activo" name="activo" value="1" class="rounded border-slate-300 text-finora-blue focus:ring-finora-blue">
                    <span>Proveedor activo</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalSuave('modalEditarProveedor')" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="finora-gradient-btn px-5 py-2 rounded-xl text-white font-heading font-semibold text-xs shadow-finora-btn cursor-pointer">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Confirmar Eliminar / Desactivar Proveedor (Fade In / Fade Out) -->
    <div id="modalConfirmarProveedor" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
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

        function abrirModalEditarProveedor(btn) {
            document.getElementById('formEditarProveedor').action = btn.dataset.action;
            document.getElementById('edit_prov_nombre').value = btn.dataset.nombre || '';
            document.getElementById('edit_prov_telefono').value = btn.dataset.telefono || '';
            document.getElementById('edit_prov_email').value = btn.dataset.email || '';
            document.getElementById('edit_prov_sitio_web').value = btn.dataset.sitioWeb || '';
            document.getElementById('edit_prov_activo').checked = btn.dataset.activo === '1';
            abrirModalSuave('modalEditarProveedor');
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
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    ['modalEditarProveedor', 'modalConfirmarProveedor'].forEach((id) => {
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
