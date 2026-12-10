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
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <a class="inline-flex items-center gap-3 group" href="{{ route('panel.index') }}">
                <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-lg font-extrabold tracking-tight text-finora-navy leading-tight">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-0.5 tracking-wide">Plan de Cuentas</span>
                </div>
            </a>
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Plan de Cuentas',
            'subtitulo' => 'Catálogo contable organizado por rubros y reglas automáticas.',
            'accionBoton' => '<a href="' . route('contabilidad.plan-cuentas.crear') . '" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm hover:shadow-md transition-all"><span class="material-symbols-outlined text-sm">add_circle</span>Nueva Cuenta</a>'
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

        <!-- 1. PLAN DE CUENTAS (ÁRBOL COLAPSABLE) -->
        <div id="seccionPlan" class="space-y-4">
            <div class="finora-data-card bg-white rounded-3xl border border-slate-100 shadow-soft overflow-hidden printable-card">
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 print:hidden">
                    <div class="flex items-center gap-2 flex-1 max-w-md">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined text-base text-slate-400 absolute left-3 top-1/2 -translate-y-1/2">search</span>
                            <input id="buscadorPlan" type="text" oninput="filtrarPlanCuentas()" placeholder="Buscar en todo el plan por código o nombre..." class="w-full rounded-full border border-slate-200 bg-white pl-9 pr-3.5 py-1.5 text-xs text-finora-navy focus:border-finora-cyan outline-none"/>
                        </div>
                        <button type="button" id="btnToggleExpandir" onclick="toggleExpandirTodo()" class="px-3 py-1.5 rounded-full text-[11px] font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer shrink-0">
                            Expandir todo
                        </button>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5" id="filtrosTipoPlan">
                        @foreach(['ACTIVO' => 'Activo', 'PASIVO' => 'Pasivo', 'PATRIMONIO' => 'Patrimonio', 'INGRESO' => 'Ingresos', 'COSTO' => 'Costos', 'GASTO' => 'Gastos', 'TODOS' => 'Ver todo'] as $tipoKey => $tipoLabel)
                            <button type="button" data-tipo="{{ $tipoKey }}" onclick="seleccionarFiltroTipo('{{ $tipoKey }}')" class="filtro-tipo-btn px-3 py-1 rounded-full text-[11px] font-bold transition-colors cursor-pointer {{ $tipoKey === 'ACTIVO' ? 'bg-finora-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                                {{ $tipoLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider border-b border-slate-200">
                                <th class="py-2.5 px-4 w-28">Código</th>
                                <th class="py-2.5 px-4">Nombre de la Cuenta</th>
                                <th class="py-2.5 px-4 w-24 hidden md:table-cell">Nivel</th>
                                <th class="py-2.5 px-4 w-28">Tipo</th>
                                <th class="py-2.5 px-4 w-28 hidden lg:table-cell">Naturaleza</th>
                                <th class="py-2.5 px-4 w-24 text-center hidden sm:table-cell">Imputable</th>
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
                                <tr class="fila-cuenta-plan hover:bg-cyan-50/30 transition-colors {{ $cta->nivel === 1 ? 'border-t border-slate-200' : '' }} {{ ! $cta->activo ? 'opacity-50 bg-slate-50' : '' }}"
                                    data-id="{{ $cta->id }}"
                                    data-padre="{{ $cta->padre_id ?? '' }}"
                                    data-nivel="{{ $cta->nivel }}"
                                    data-hijos="{{ $cta->hijos_count }}"
                                    data-codigo="{{ mb_strtolower($cta->codigo) }}"
                                    data-nombre="{{ mb_strtolower($cta->nombre) }}"
                                    data-tipo="{{ $cta->tipo }}">
                                    <td class="py-2 px-4 font-mono font-bold text-slate-600">
                                        {{ $cta->codigo }}
                                    </td>
                                    <td class="py-2 px-4 {{ $indent }}">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($cta->hijos_count > 0)
                                                <button type="button" onclick="toggleGrupoCuenta({{ $cta->id }})" class="p-0.5 rounded hover:bg-slate-200/70 text-slate-500 cursor-pointer print:hidden" title="Desplegar / contraer">
                                                    <span class="material-symbols-outlined text-base transition-transform chevron-grupo" data-chevron="{{ $cta->id }}">chevron_right</span>
                                                </button>
                                            @endif
                                            <span>{{ $cta->nombre }}</span>
                                            @if(! $cta->activo)
                                                <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-200 text-slate-600 text-[9px] font-bold uppercase">Inactiva</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 text-slate-500 font-medium hidden md:table-cell">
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
                                    <td class="py-2 px-4 hidden lg:table-cell">
                                        <span class="text-[11px] font-semibold {{ $cta->naturaleza === 'DEUDORA' ? 'text-blue-700' : 'text-emerald-700' }}">
                                            {{ $cta->naturaleza }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4 text-center hidden sm:table-cell">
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
                                            @if($cta->nivel < 5)
                                                <a href="{{ route('contabilidad.plan-cuentas.crear', ['padre_id' => $cta->id]) }}"
                                                   class="p-1.5 rounded-lg text-slate-400 hover:text-finora-cyan hover:bg-finora-cyan/10 transition-colors"
                                                   title="Agregar subcuenta">
                                                    <span class="material-symbols-outlined text-sm">add_circle</span>
                                                </a>
                                            @endif
                                            <a href="{{ route('contabilidad.plan-cuentas.editar', $cta) }}"
                                               class="p-1.5 rounded-lg text-slate-500 hover:text-finora-navy hover:bg-slate-100 transition-colors"
                                               title="Editar cuenta">
                                                <span class="material-symbols-outlined text-sm">edit</span>
                                            </a>
                                            <form action="{{ route('contabilidad.plan-cuentas.toggle', $cta) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="p-1.5 rounded-lg {{ $cta->activo ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }} transition-colors cursor-pointer"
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

    <script>
        var filtroTipoActivo = 'ACTIVO';
        var gruposExpandidos = new Set();
        var todoExpandido = false;

        // Por defecto desplegamos niveles 1 y 2 (para que niveles 3 queden visibles y niveles 4-5 colapsados)
        document.querySelectorAll('.fila-cuenta-plan').forEach(tr => {
            const nivel = parseInt(tr.dataset.nivel, 10);
            if (nivel <= 2 && parseInt(tr.dataset.hijos, 10) > 0) {
                gruposExpandidos.add(String(tr.dataset.id));
            }
        });

        function seleccionarFiltroTipo(tipo) {
            filtroTipoActivo = tipo;
            document.querySelectorAll('.filtro-tipo-btn').forEach(btn => {
                const activo = btn.dataset.tipo === tipo;
                btn.className = activo
                    ? 'filtro-tipo-btn px-3 py-1 rounded-full text-[11px] font-bold transition-colors cursor-pointer bg-finora-navy text-white'
                    : 'filtro-tipo-btn px-3 py-1 rounded-full text-[11px] font-bold transition-colors cursor-pointer bg-white border border-slate-200 text-slate-600 hover:bg-slate-100';
            });
            filtrarPlanCuentas();
        }

        function toggleGrupoCuenta(id) {
            const key = String(id);
            if (gruposExpandidos.has(key)) {
                gruposExpandidos.delete(key);
            } else {
                gruposExpandidos.add(key);
            }
            filtrarPlanCuentas();
        }

        function toggleExpandirTodo() {
            todoExpandido = !todoExpandido;
            gruposExpandidos.clear();
            document.querySelectorAll('.fila-cuenta-plan').forEach(tr => {
                const nivel = parseInt(tr.dataset.nivel, 10);
                const tieneHijos = parseInt(tr.dataset.hijos, 10) > 0;
                if (tieneHijos && (todoExpandido || nivel <= 2)) {
                    gruposExpandidos.add(String(tr.dataset.id));
                }
            });
            const btn = document.getElementById('btnToggleExpandir');
            if (btn) btn.textContent = todoExpandido ? 'Contraer' : 'Expandir todo';
            filtrarPlanCuentas();
        }

        function filtrarPlanCuentas() {
            const query = (document.getElementById('buscadorPlan')?.value || '').trim().toLowerCase();
            const mapaPadres = {};
            document.querySelectorAll('.fila-cuenta-plan').forEach(tr => {
                mapaPadres[tr.dataset.id] = tr.dataset.padre;
            });

            function ancestrosAbiertos(id) {
                let p = mapaPadres[id];
                while (p) {
                    if (!gruposExpandidos.has(String(p))) return false;
                    p = mapaPadres[p];
                }
                return true;
            }

            document.querySelectorAll('.fila-cuenta-plan').forEach(tr => {
                const matchTexto = !query || tr.dataset.codigo.includes(query) || tr.dataset.nombre.includes(query);
                const matchTipo = query ? true : (filtroTipoActivo === 'TODOS' || tr.dataset.tipo === filtroTipoActivo);
                const visiblePorArbol = query ? true : ancestrosAbiertos(tr.dataset.id);
                tr.classList.toggle('hidden', !(matchTexto && matchTipo && visiblePorArbol));

                const chevron = tr.querySelector('.chevron-grupo');
                if (chevron) {
                    const abierto = query ? true : gruposExpandidos.has(String(tr.dataset.id));
                    chevron.style.transform = abierto ? 'rotate(90deg)' : 'rotate(0deg)';
                }
            });
        }

        filtrarPlanCuentas();
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
