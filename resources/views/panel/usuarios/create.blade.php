<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Crear Usuario</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Crear Usuario</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Nuevo Usuario</h1>
                <p class="text-xs text-slate-500 mt-0.5">Crea credenciales de acceso y asigna un rol en el sistema.</p>
            </div>
            <a href="{{ route('panel.usuarios.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-soft">

            <form action="{{ route('panel.usuarios.store') }}" method="POST" autocomplete="off" class="space-y-5">
                @csrf

                @if(isset($clientesSinAcceso) && $clientesSinAcceso->isNotEmpty())
                    <div class="rounded-2xl bg-cyan-50/60 border border-cyan-100 p-4">
                        <label for="cliente_existente_id" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Cliente sin cuenta <span class="font-normal text-slate-500">(opcional)</span></label>
                        <select id="cliente_existente_id" name="cliente_existente_id"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:ring-2 focus:ring-[#008da2] outline-none">
                            <option value="">Seleccionar cliente...</option>
                            @foreach($clientesSinAcceso as $cli)
                                <option value="{{ $cli->id }}"
                                        data-nombre="{{ $cli->nombre }}"
                                        data-apellido="{{ $cli->apellido }}"
                                        data-email="{{ $cli->email }}"
                                        data-telefono="{{ $cli->telefono }}"
                                        data-genero="{{ $cli->genero }}"
                                        @selected(old('cliente_existente_id') == $cli->id)>
                                    {{ $cli->nombre }} {{ $cli->apellido }}{{ $cli->telefono ? ' · ' . $cli->telefono : '' }}{{ $cli->email ? ' (' . $cli->email . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_existente_id') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre" class="block text-xs font-bold text-finora-navy mb-1">Nombre <span class="text-rose-500">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                        @error('nombre') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="apellido" class="block text-xs font-bold text-finora-navy mb-1">Apellido</label>
                        <input type="text" id="apellido" name="apellido" value="{{ old('apellido') }}" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                        @error('apellido') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold text-finora-navy mb-1">Correo Electrónico (Login) <span class="text-rose-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="off" readonly onfocus="this.removeAttribute('readonly')" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                        @error('email') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="telefono" class="block text-xs font-bold text-finora-navy mb-1">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                        @error('telefono') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="rol" class="block text-xs font-bold text-finora-navy mb-1">Rol de Usuario <span class="text-rose-500">*</span></label>
                        <select id="rol" name="rol" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                            <option value="CONSULTOR" {{ old('rol') === 'CONSULTOR' ? 'selected' : '' }}>CONSULTOR (Administración Total)</option>
                            <option value="COLABORADOR" {{ old('rol') === 'COLABORADOR' ? 'selected' : '' }}>COLABORADOR (Gestión Operativa)</option>
                            <option value="CLIENTE" {{ old('rol') === 'CLIENTE' ? 'selected' : '' }}>CLIENTE (Acceso Cliente)</option>
                        </select>
                        @error('rol') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="genero" class="block text-xs font-bold text-finora-navy mb-1">Género / Trato</label>
                        <select id="genero" name="genero" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                            <option value="MASCULINO" {{ old('genero') === 'MASCULINO' ? 'selected' : '' }}>Masculino (Bienvenido)</option>
                            <option value="FEMENINO" {{ old('genero') === 'FEMENINO' ? 'selected' : '' }}>Femenino (Bienvenida)</option>
                            <option value="OTRO" {{ old('genero') === 'OTRO' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('genero') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-bold text-finora-navy mb-1">Contraseña <span class="text-rose-500">*</span></label>
                        <input type="password" id="password" name="password" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                        @error('password') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('panel.usuarios.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="finora-gradient-btn px-5 py-2 rounded-xl text-white font-heading font-semibold text-xs shadow-finora-btn">
                        Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectCliente = document.getElementById('cliente_existente_id');
            if (!selectCliente) return;

            selectCliente.addEventListener('change', () => {
                const opt = selectCliente.options[selectCliente.selectedIndex];
                if (!selectCliente.value || !opt) return;

                const nombreEl = document.getElementById('nombre');
                const apellidoEl = document.getElementById('apellido');
                const emailEl = document.getElementById('email');
                const telefonoEl = document.getElementById('telefono');
                const generoEl = document.getElementById('genero');
                const rolEl = document.getElementById('rol');

                if (nombreEl) nombreEl.value = opt.dataset.nombre || '';
                if (apellidoEl) apellidoEl.value = opt.dataset.apellido || '';
                if (emailEl && opt.dataset.email) emailEl.value = opt.dataset.email;
                if (telefonoEl) telefonoEl.value = opt.dataset.telefono || '';
                if (generoEl && opt.dataset.genero) generoEl.value = opt.dataset.genero;
                if (rolEl) rolEl.value = 'CLIENTE';
            });
        });
    </script>
</body>
</html>
