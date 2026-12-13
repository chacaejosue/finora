<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Usuarios</title>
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
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Gestión de Usuarios</span>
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

        @if ($errors->has('error'))
            <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 flex items-center justify-between text-red-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <span>{{ $errors->first('error') }}</span>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-finora-navy">Gestión de Usuarios</h1>
                <p class="text-xs sm:text-sm text-finora-subtle font-medium mt-1">
                    Administra los usuarios del sistema, sus credenciales y asignación de roles.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @include('partials.view-mode-toggle', ['storageKey' => 'finora-usuarios-vista', 'gridId' => 'usuariosGridView', 'listId' => 'usuariosListView'])
                <a href="{{ route('panel.usuarios.create') }}" class="finora-gradient-btn px-5 py-2.5 rounded-full text-white font-heading font-semibold text-xs shadow-finora-btn inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">manage_accounts</span>
                    Nuevo Usuario
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('panel.usuarios.index') }}" class="finora-filter-bar bg-white p-4 rounded-2xl border border-slate-200/80 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label for="search" class="block text-xs font-bold text-finora-navy mb-1">Buscar por nombre o email</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ej. Carlos o admin@finora.com" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
            </div>
            <div>
                <label for="rol" class="block text-xs font-bold text-finora-navy mb-1">Rol</label>
                <select id="rol" name="rol" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    <option value="">Todos los roles</option>
                    <option value="CONSULTOR" {{ request('rol') === 'CONSULTOR' ? 'selected' : '' }}>CONSULTOR</option>
                    <option value="COLABORADOR" {{ request('rol') === 'COLABORADOR' ? 'selected' : '' }}>COLABORADOR</option>
                    <option value="CLIENTE" {{ request('rol') === 'CLIENTE' ? 'selected' : '' }}>CLIENTE</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-finora-navy text-white text-xs font-semibold rounded-xl hover:bg-finora-dark transition-colors inline-flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-sm">filter_list</span>
                    Filtrar
                </button>
            </div>
        </form>

        @if ($usuarios->isEmpty())
            <div class="bg-white border border-slate-100 rounded-3xl p-12 text-center shadow-soft">
                <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">no_accounts</span>
                <p class="text-sm font-bold text-[#0e1b2e]">No se encontraron usuarios registrados</p>
            </div>
        @else
            <!-- Vista Cuadrícula -->
            <div id="usuariosGridView" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                @foreach ($usuarios as $usr)
                    <article class="bg-white rounded-3xl border border-slate-100 p-5 shadow-soft hover:shadow-md transition-all flex flex-col justify-between gap-4 {{ ! $usr->activo ? 'opacity-75' : '' }}">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-[#008da2] font-heading font-extrabold text-xs flex items-center justify-center shrink-0 border border-cyan-100">
                                        {{ mb_strtoupper(mb_substr($usr->persona->nombre, 0, 1) . mb_substr($usr->persona->apellido, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="font-heading font-extrabold text-sm text-[#0e1b2e] truncate">
                                            {{ $usr->persona->nombre }} {{ $usr->persona->apellido }}
                                            @if (auth()->id() === $usr->id)
                                                <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-full ml-1">Tú</span>
                                            @endif
                                        </h2>
                                        <span class="inline-flex mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-100">
                                            {{ $usr->rol }}
                                        </span>
                                    </div>
                                </div>

                                @if (auth()->id() !== $usr->id)
                                    <button type="button"
                                            onclick="abrirModalEstadoUsuario(this)"
                                            data-action="{{ route('panel.usuarios.toggle', $usr) }}"
                                            data-activo="{{ $usr->activo ? '1' : '0' }}"
                                            data-nombre="{{ $usr->persona->nombre }} {{ $usr->persona->apellido }}"
                                            data-rol="{{ $usr->rol }}"
                                            class="shrink-0 cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors {{ $usr->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 border-rose-200 text-rose-700 hover:bg-rose-100' }}"
                                            title="{{ $usr->activo ? 'Desactivar usuario' : 'Activar usuario' }}">
                                        {{ $usr->activo ? 'Activo' : 'Inactivo' }}
                                    </button>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border bg-emerald-50 border-emerald-200 text-emerald-700 shrink-0">
                                        Activo
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-500 truncate">{{ $usr->persona->email }}</p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-[11px] text-slate-400">
                                {{ $usr->ultimo_acceso ? 'Acceso: ' . $usr->ultimo_acceso->format('d/m/Y') : 'Sin accesos' }}
                            </span>
                            <a href="{{ route('panel.usuarios.edit', $usr) }}" class="p-1.5 text-slate-400 hover:text-[#008da2] hover:bg-cyan-50 rounded-full transition-colors" title="Editar usuario">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Vista Lista -->
            <div id="usuariosListView" class="hidden finora-data-card bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAFC] border-b border-slate-200 text-finora-subtle uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-4">Usuario / Persona</th>
                                <th class="py-3.5 px-4">Email / Login</th>
                                <th class="py-3.5 px-4">Rol Asignado</th>
                                <th class="py-3.5 px-4">Último Acceso</th>
                                <th class="py-3.5 px-4 text-center">Estado</th>
                                <th class="py-3.5 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-finora-navy">
                            @foreach ($usuarios as $usr)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-4 font-bold text-sm text-finora-navy">
                                        {{ $usr->persona->nombre }} {{ $usr->persona->apellido }}
                                        @if (auth()->id() === $usr->id)
                                            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full ml-1">(Tú)</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $usr->persona->email }}</td>
                                    <td class="py-3 px-4 font-bold">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-100">{{ $usr->rol }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">{{ $usr->ultimo_acceso ? $usr->ultimo_acceso->format('d/m/Y H:i') : 'Sin registros' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        @if (auth()->id() !== $usr->id)
                                            <button type="button"
                                                    onclick="abrirModalEstadoUsuario(this)"
                                                    data-action="{{ route('panel.usuarios.toggle', $usr) }}"
                                                    data-activo="{{ $usr->activo ? '1' : '0' }}"
                                                    data-nombre="{{ $usr->persona->nombre }} {{ $usr->persona->apellido }}"
                                                    data-rol="{{ $usr->rol }}"
                                                    class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold border transition-colors {{ $usr->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-800 hover:bg-emerald-100' : 'bg-red-50 border-red-200 text-red-700 hover:bg-red-100' }}"
                                                    title="{{ $usr->activo ? 'Desactivar usuario' : 'Activar usuario' }}">
                                                {{ $usr->activo ? 'Activo' : 'Inactivo' }}
                                            </button>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border bg-emerald-50 border-emerald-200 text-emerald-800">Activo</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('panel.usuarios.edit', $usr) }}" class="p-1.5 text-slate-600 hover:text-finora-blue hover:bg-blue-50 rounded-lg transition-colors inline-flex items-center" title="Editar usuario">
                                            <span class="material-symbols-outlined text-base">edit</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($usuarios->hasPages())
                <div class="mt-6">
                    {{ $usuarios->links() }}
                </div>
            @endif
        @endif
    </main>

    @include('partials.panel-footer')

    <!-- Modal Confirmar Activar / Desactivar Usuario -->
    <div id="modalEstadoUsuario" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="estadoUsuarioTitulo">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3.5">
                <div id="estadoUsuarioIconWrap" class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">manage_accounts</span>
                </div>
                <div class="space-y-1 flex-1 min-w-0">
                    <h3 id="estadoUsuarioTitulo" class="font-heading text-base font-extrabold text-[#0e1b2e]">¿Desactivar usuario?</h3>
                    <p id="estadoUsuarioMensaje" class="text-xs text-slate-500 leading-relaxed"></p>
                </div>
                <button type="button" onclick="cerrarModalEstadoUsuario()" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" aria-label="Cerrar">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="formEstadoUsuario" method="POST" class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                @csrf
                @method('PATCH')
                <button type="button" onclick="cerrarModalEstadoUsuario()" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button id="estadoUsuarioSubmit" type="submit" class="px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700">
                    Sí, desactivar
                </button>
            </form>
        </div>
    </div>

    <script>
        function abrirModalEstadoUsuario(btn) {
            const modal = document.getElementById('modalEstadoUsuario');
            const card = modal?.querySelector('.modal-card');
            const form = document.getElementById('formEstadoUsuario');
            const titulo = document.getElementById('estadoUsuarioTitulo');
            const msg = document.getElementById('estadoUsuarioMensaje');
            const iconWrap = document.getElementById('estadoUsuarioIconWrap');
            const submitBtn = document.getElementById('estadoUsuarioSubmit');
            if (!modal || !card || !form || !msg) return;

            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            const estaActivo = btn.dataset.activo !== '0';
            const nombre = btn.dataset.nombre || 'este usuario';
            const rol = btn.dataset.rol ? ` (${btn.dataset.rol})` : '';
            form.action = btn.dataset.action;

            if (estaActivo) {
                if (titulo) titulo.textContent = '¿Desactivar usuario?';
                msg.textContent = `Vas a desactivar a "${nombre}"${rol}. No podrá iniciar sesión hasta que lo reactives, pero se conservará su historial.`;
                if (iconWrap) iconWrap.className = 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
                if (submitBtn) {
                    submitBtn.textContent = 'Sí, desactivar';
                    submitBtn.className = 'px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700';
                }
            } else {
                if (titulo) titulo.textContent = '¿Activar usuario?';
                msg.textContent = `Vas a reactivar a "${nombre}"${rol}. Podrá volver a iniciar sesión con sus credenciales.`;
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

        function cerrarModalEstadoUsuario() {
            const modal = document.getElementById('modalEstadoUsuario');
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 240);
        }

        document.getElementById('modalEstadoUsuario')?.addEventListener('click', (e) => {
            if (e.target.id === 'modalEstadoUsuario') cerrarModalEstadoUsuario();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarModalEstadoUsuario();
        });
    </script>
</body>
</html>
