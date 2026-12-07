<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Plan de Cuentas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Plan de Cuentas y Plantillas</span>
                    </div>
                </a>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('contabilidad.asientos.crear') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-finora-blue text-white hover:bg-blue-700 shadow-sm transition-all whitespace-nowrap shrink-0">
                    <span class="material-symbols-outlined text-sm">add_circle</span>
                    <span>Asiento</span>
                </a>
            </div>
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Plan de Cuentas y Plantillas de Automatización',
            'subtitulo' => 'Estructura contable formal de cinco niveles y reglas porcentuales dinámicas bajo Ley 843.',
            'accionBoton' => '<div class="flex items-center gap-2"><button type="button" onclick="abrirModalNuevaCuenta()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-finora-blue text-white hover:bg-blue-700 shadow-sm transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">add_circle</span>Nueva Cuenta</button><button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">print</span>Imprimir</button></div>'
        ])

        @if(session('exito'))
            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('exito') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Pestañas -->
        <div class="flex items-center gap-2 mb-6 border-b border-slate-200 pb-2">
            <button type="button" id="btnTabPlan" onclick="switchTab('plan')" class="px-4 py-2 rounded-xl text-xs font-extrabold bg-finora-blue text-white shadow-sm transition-all cursor-pointer">
                1. Plan de Cuentas Oficial ({{ $todasCuentas->count() }} Cuentas)
            </button>
            <button type="button" id="btnTabModelos" onclick="switchTab('modelos')" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-finora-navy hover:bg-slate-100 transition-all cursor-pointer">
                2. Plantillas de Contabilización (Modelos Automáticos)
            </button>
        </div>

        <!-- 1. PLAN DE CUENTAS (TABLA JERÁRQUICA) -->
        <div id="seccionPlan" class="space-y-6">
            <div class="finora-data-card bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden printable-card">
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-finora-navy">Nomenclatura y Catálogo de Cuentas</h3>
                        <p class="text-[11px] text-slate-500">Solo las cuentas de último nivel marcadas como "Imputable" reciben movimientos directos.</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                            {{ $todasCuentas->where('permite_movimiento', true)->count() }} Imputables
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                            {{ $todasCuentas->where('permite_movimiento', false)->count() }} Grupos / Rubros
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider border-b border-slate-200">
                                <th class="py-2.5 px-4 w-32">Código</th>
                                <th class="py-2.5 px-4">Nombre de la Cuenta</th>
                                <th class="py-2.5 px-4 w-28">Nivel</th>
                                <th class="py-2.5 px-4 w-32">Tipo</th>
                                <th class="py-2.5 px-4 w-32">Naturaleza</th>
                                <th class="py-2.5 px-4 w-28 text-center">Imputable</th>
                                <th class="py-2.5 px-4 w-28 text-right print:hidden">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-sans">
                            @foreach($todasCuentas as $cta)
                                @php
                                    $indent = match($cta->nivel) {
                                        1 => 'pl-2 font-extrabold text-slate-900 bg-slate-50/70',
                                        2 => 'pl-6 font-bold text-slate-800',
                                        3 => 'pl-10 font-semibold text-slate-700',
                                        4 => 'pl-14 text-slate-700',
                                        default => 'pl-16 text-slate-600',
                                    };
                                @endphp
                                <tr class="hover:bg-blue-50/40 transition-colors {{ $cta->nivel === 1 ? 'border-t-2 border-slate-200' : '' }} {{ ! $cta->activo ? 'opacity-50 bg-slate-50' : '' }}">
                                    <td class="py-2 px-4 font-mono font-bold text-slate-600">
                                        {{ $cta->codigo }}
                                    </td>
                                    <td class="py-2 px-4 {{ $indent }}">
                                        {{ $cta->nombre }}
                                        @if(! $cta->activo)
                                            <span class="ml-1.5 px-1.5 py-0.5 rounded bg-slate-200 text-slate-600 text-[9px] font-bold uppercase">Inactiva</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 text-slate-500 font-medium">
                                        Nivel {{ $cta->nivel }}
                                    </td>
                                    <td class="py-2 px-4">
                                        @php
                                            $tipoBadge = match($cta->tipo) {
                                                'ACTIVO' => 'bg-blue-100 text-blue-800',
                                                'PASIVO' => 'bg-rose-100 text-rose-800',
                                                'PATRIMONIO' => 'bg-emerald-100 text-emerald-800',
                                                'INGRESO' => 'bg-teal-100 text-teal-800',
                                                'COSTO' => 'bg-purple-100 text-purple-800',
                                                'GASTO' => 'bg-amber-100 text-amber-800',
                                                default => 'bg-slate-100 text-slate-700'
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $tipoBadge }}">
                                            {{ $cta->tipo }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4">
                                        <span class="text-[11px] font-semibold {{ $cta->naturaleza === 'DEUDORA' ? 'text-blue-700' : 'text-emerald-700' }}">
                                            {{ $cta->naturaleza }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4 text-center">
                                        @if($cta->permite_movimiento)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                                <span class="material-symbols-outlined text-xs">check</span> Sí
                                            </span>
                                        @else
                                            <span class="text-[10px] text-slate-300 font-medium">Grupo</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 text-right print:hidden">
                                        <div class="inline-flex items-center gap-1">
                                            <button type="button"
                                                onclick="abrirModalEditarCuenta({{ $cta->id }}, @js($cta->codigo), @js($cta->nombre), {{ $cta->permite_movimiento ? 'true' : 'false' }}, {{ $cta->hijos_count }}, {{ $cta->detalles_asiento_count }})"
                                                class="p-1 rounded-lg text-slate-500 hover:text-finora-blue hover:bg-blue-50 transition-colors cursor-pointer"
                                                title="Editar cuenta">
                                                <span class="material-symbols-outlined text-sm">edit</span>
                                            </button>
                                            <form action="{{ route('contabilidad.plan-cuentas.toggle', $cta) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="p-1 rounded-lg {{ $cta->activo ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }} transition-colors cursor-pointer"
                                                    title="{{ $cta->activo ? 'Desactivar cuenta' : 'Activar cuenta' }}">
                                                    <span class="material-symbols-outlined text-sm">{{ $cta->activo ? 'visibility_off' : 'visibility' }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. MODELOS CONTABLES PARAMETRIZADOS -->
        <div id="seccionModelos" class="space-y-6 hidden">
            <!-- Mapeo dinámico de cuentas del sistema -->
            <form action="{{ route('contabilidad.mapeo-cuentas.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                @csrf
                <div class="p-4 bg-slate-50/80 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-finora-navy">Asignación de Cuentas del Sistema</h3>
                        <p class="text-[11px] text-slate-500">El contador puede reasignar qué cuenta imputable de su plan se utiliza en cada asiento automático.</p>
                    </div>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-finora-blue text-white hover:bg-blue-700 shadow-sm transition-all cursor-pointer shrink-0">
                        <span class="material-symbols-outlined text-sm">save</span>
                        Guardar Asignación
                    </button>
                </div>
                <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($rolesContables as $rol)
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/40">
                            <label for="mapeo_{{ $rol->clave }}" class="block text-xs font-bold text-finora-navy">{{ $rol->nombre }}</label>
                            <p class="text-[10px] text-slate-500 mb-2">{{ $rol->descripcion }}</p>
                            <select id="mapeo_{{ $rol->clave }}" name="mapeos[{{ $rol->clave }}]" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 focus:border-finora-blue focus:ring-2 focus:ring-finora-blue/20 outline-none">
                                @foreach($cuentasImputables as $imp)
                                    <option value="{{ $imp->id }}" @selected($rol->cuenta_contable_id === $imp->id)>
                                        {{ $imp->codigo }} — {{ $imp->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($modelosContables as $modelo)
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between">
                        <div>
                            <!-- Cabecera de la plantilla -->
                            <div class="p-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-extrabold bg-blue-100 text-finora-blue">
                                            {{ $modelo->codigo }}
                                        </span>
                                        <span class="text-[10px] font-bold uppercase text-slate-400">
                                            {{ $modelo->tipoComprobante->nombre ?? 'Comprobante' }}
                                        </span>
                                    </div>
                                    <h3 class="font-heading font-extrabold text-sm text-finora-navy mt-1">
                                        {{ $modelo->nombre }}
                                    </h3>
                                </div>
                                <span class="material-symbols-outlined text-finora-blue">rule</span>
                            </div>

                            <div class="p-4 text-xs text-slate-600 border-b border-slate-100 bg-white">
                                {{ $modelo->descripcion }}
                            </div>

                            <!-- Reglas de partidas porcentuales -->
                            <div class="p-4">
                                <table class="w-full text-xs text-left">
                                    <thead>
                                        <tr class="text-[10px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                            <th class="pb-2">Lado</th>
                                            <th class="pb-2">Cuenta Contable</th>
                                            <th class="pb-2 text-right">Porcentaje</th>
                                            <th class="pb-2 text-right">Base</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-sans">
                                        @foreach($modelo->detalles as $det)
                                            <tr>
                                                <td class="py-2">
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $det->lado === 'DEBE' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                        {{ $det->lado }}
                                                    </span>
                                                </td>
                                                <td class="py-2 text-slate-700">
                                                    <span class="font-mono text-slate-500 font-semibold">{{ $det->cuentaContable->codigo }}</span>
                                                    <div class="text-[11px] font-medium truncate max-w-xs">{{ $det->cuentaContable->nombre }}</div>
                                                </td>
                                                <td class="py-2 text-right font-mono font-bold text-finora-navy">
                                                    {{ number_format($det->porcentaje, 0) }}%
                                                </td>
                                                <td class="py-2 text-right text-[10px] font-mono text-slate-400">
                                                    {{ $det->tipo_monto }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 text-[10px] font-semibold text-slate-500 flex items-center justify-between">
                            <span>Normativa: Ley N.° 843 Bolivia</span>
                            <span class="text-emerald-700 font-bold">Activo en tiempo real</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    <!-- Modal Nueva Cuenta Contable -->
    <div id="modalNuevaCuenta" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 class="font-heading font-extrabold text-base text-finora-navy">Agregar Cuenta Contable</h3>
                    <p class="text-[11px] text-slate-500">Se autonumera según la cuenta padre seleccionada (hasta 5 niveles).</p>
                </div>
                <button type="button" onclick="cerrarModalNuevaCuenta()" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form action="{{ route('contabilidad.plan-cuentas.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div>
                    <label for="nuevoPadreId" class="block text-xs font-bold text-slate-700 mb-1">Cuenta Padre (Niveles 1 al 4)</label>
                    <select id="nuevoPadreId" name="padre_id" required onchange="sugerirCodigoDesdePadre(this.value)" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none">
                        <option value="">Selecciona una cuenta padre...</option>
                        @foreach($cuentasPadre as $padre)
                            <option value="{{ $padre->id }}">{{ $padre->codigo }} — {{ $padre->nombre }} (Nivel {{ $padre->nivel }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="nuevoCodigo" class="block text-xs font-bold text-slate-700 mb-1">Código Sugerido</label>
                        <input id="nuevoCodigo" type="text" name="codigo" placeholder="Se calcula automáticamente" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold text-finora-navy focus:border-finora-blue outline-none"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nivel / Tipo Heredado</label>
                        <div id="infoHeredada" class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs text-slate-500">Selecciona padre</div>
                    </div>
                </div>
                <div>
                    <label for="nuevoNombre" class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Cuenta</label>
                    <input id="nuevoNombre" type="text" name="nombre" required placeholder="Ej. Caja Chica Sucursal Camiri" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input id="nuevoImputable" type="checkbox" name="permite_movimiento" value="1" checked class="rounded border-slate-300 text-finora-blue"/>
                    <span>Cuenta imputable (recibe movimientos directos)</span>
                </label>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalNuevaCuenta()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancelar</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-finora-blue text-white hover:bg-blue-700 cursor-pointer">Guardar Cuenta</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar Cuenta Contable -->
    <div id="modalEditarCuenta" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <h3 class="font-heading font-extrabold text-base text-finora-navy">Editar Cuenta <span id="editCodigoLabel" class="font-mono text-finora-blue"></span></h3>
                <button type="button" onclick="cerrarModalEditarCuenta()" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form id="formEditarCuenta" method="POST" class="p-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="editNombre" class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Cuenta</label>
                    <input id="editNombre" type="text" name="nombre" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                </div>
                <label id="wrapEditImputable" class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input id="editImputable" type="checkbox" name="permite_movimiento" value="1" class="rounded border-slate-300 text-finora-blue"/>
                    <span>Cuenta imputable (permite movimientos)</span>
                </label>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalEditarCuenta()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Cancelar</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-finora-blue text-white hover:bg-blue-700 cursor-pointer">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalNuevaCuenta() {
            const modal = document.getElementById('modalNuevaCuenta');
            if (modal.parentElement !== document.body) document.body.appendChild(modal);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function cerrarModalNuevaCuenta() {
            const modal = document.getElementById('modalNuevaCuenta');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        async function sugerirCodigoDesdePadre(padreId) {
            if (!padreId) return;
            const res = await fetch(`{{ url('/contabilidad/plan-cuentas/sugerir-codigo') }}/${padreId}`);
            if (!res.ok) return;
            const data = await res.json();
            document.getElementById('nuevoCodigo').value = data.codigo;
            document.getElementById('infoHeredada').textContent = `Nivel ${data.nivel} • ${data.tipo} (${data.naturaleza})`;
            document.getElementById('nuevoImputable').checked = data.nivel === 5;
        }
        function abrirModalEditarCuenta(id, codigo, nombre, imputable, hijosCount, asientosCount) {
            document.getElementById('editCodigoLabel').textContent = codigo;
            document.getElementById('editNombre').value = nombre;
            document.getElementById('editImputable').checked = imputable;
            document.getElementById('editImputable').disabled = (hijosCount > 0 || asientosCount > 0);
            document.getElementById('formEditarCuenta').action = `{{ url('/contabilidad/plan-cuentas') }}/${id}`;
            const modal = document.getElementById('modalEditarCuenta');
            if (modal.parentElement !== document.body) document.body.appendChild(modal);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function cerrarModalEditarCuenta() {
            const modal = document.getElementById('modalEditarCuenta');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function switchTab(tab) {
            const secPlan = document.getElementById('seccionPlan');
            const secModelos = document.getElementById('seccionModelos');
            const btnPlan = document.getElementById('btnTabPlan');
            const btnModelos = document.getElementById('btnTabModelos');

            if (tab === 'plan') {
                secPlan.classList.remove('hidden');
                secModelos.classList.add('hidden');
                btnPlan.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-finora-blue text-white shadow-sm transition-all cursor-pointer';
                btnModelos.className = 'px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-finora-navy hover:bg-slate-100 transition-all cursor-pointer';
            } else {
                secPlan.classList.add('hidden');
                secModelos.classList.remove('hidden');
                btnModelos.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-finora-blue text-white shadow-sm transition-all cursor-pointer';
                btnPlan.className = 'px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-finora-navy hover:bg-slate-100 transition-all cursor-pointer';
            }
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
