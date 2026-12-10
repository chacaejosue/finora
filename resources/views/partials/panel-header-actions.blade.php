@php
    $navUser = auth()->user();
    $navNombre = $navUser?->persona?->nombre ?? 'Usuario';
    $navApellido = $navUser?->persona?->apellido ?? '';
    $navIniciales = mb_strtoupper(mb_substr($navNombre, 0, 1) . mb_substr($navApellido, 0, 1)) ?: 'FN';
    $navEsConsultor = $navUser && $navUser->rol === 'CONSULTOR';
    $esConfigEmpresa = request()->routeIs('contabilidad.configuracion-empresa*');
@endphp

<div class="flex items-center gap-2 shrink-0">
    <a href="{{ route('landing') }}" target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold text-slate-600 hover:text-[#00c1de] bg-slate-50 hover:bg-cyan-50/60 border border-slate-200/70 transition-colors"
       title="Abrir tienda en otra pestaña">
        <span class="material-symbols-outlined text-[16px] text-[#00c1de]">storefront</span>
        <span class="hidden sm:inline">Ver Tienda</span>
        <span class="material-symbols-outlined text-[12px] text-slate-400">open_in_new</span>
    </a>

    @if ($navUser)
        <!-- Perfil desplegable al tocar el avatar -->
        <div class="relative shrink-0" id="userProfileDropdownContainer">
            <button id="userProfileBtn" type="button"
                    class="w-9 h-9 shrink-0 aspect-square rounded-full bg-cyan-50 hover:bg-cyan-100 border border-cyan-200/80 flex items-center justify-center text-[#00a3bd] font-heading font-extrabold text-xs leading-none transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#00c1de]"
                    title="Perfil de usuario" aria-expanded="false" aria-haspopup="true">
                {{ $navIniciales }}
            </button>

            <!-- Menú emergente de usuario -->
            <div id="userProfileDropdown" class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl border border-slate-100 py-2 z-50 transform origin-top-right transition-all">
                <div class="px-4 py-3 border-b border-slate-100">
                    <p class="text-xs font-bold text-slate-900 leading-tight">
                        {{ $navNombre }} {{ $navApellido }}
                    </p>
                    @if ($navUser->email)
                        <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $navUser->email }}</p>
                    @endif
                    <div class="mt-2">
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-cyan-50 text-[#00a3bd] border border-cyan-100">
                            {{ $navUser->rol }}
                        </span>
                    </div>
                </div>

                @if ($navEsConsultor)
                    <div class="px-2 pt-2">
                        <a href="{{ route('contabilidad.configuracion-empresa') }}"
                           class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold {{ $esConfigEmpresa ? 'bg-cyan-50 text-[#008da2]' : 'text-slate-700 hover:bg-cyan-50 hover:text-[#008da2]' }} transition-colors">
                            <span class="material-symbols-outlined text-[16px]">tune</span>
                            <span>Configuración</span>
                        </a>
                    </div>
                @endif

                <div class="px-2 pt-1">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer text-left">
                            <span class="material-symbols-outlined text-[16px]">logout</span>
                            <span>Cerrar sesión</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
