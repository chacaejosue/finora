<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Nueva Cuenta Contable</title>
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

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-finora-navy tracking-tight">Nueva Cuenta</h1>
                <p class="text-xs text-slate-500 mt-1">Crea una o varias cuentas contables con numeración automática.</p>
            </div>
            <a href="{{ route('contabilidad.plan-cuentas') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors self-start sm:self-auto">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Volver
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('contabilidad.plan-cuentas.store') }}" method="POST" class="bg-white rounded-3xl border border-slate-100 shadow-soft p-6 sm:p-8 space-y-5">
            @csrf

            <!-- Selector Buscable de Cuenta Padre -->
            <div class="relative">
                <label for="buscarPadreInput" class="block text-xs font-bold text-slate-700 mb-1.5">Cuenta Padre <span class="text-rose-500">*</span></label>
                <input type="hidden" id="nuevoPadreId" name="padre_id" value="{{ old('padre_id', $padreSeleccionado) }}" required/>
                <div class="relative">
                    <span class="material-symbols-outlined text-base text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
                    <input id="buscarPadreInput" type="text" autocomplete="off"
                           placeholder="Buscar grupo padre por código o nombre (ej. 1.1.1, Disponible, Gastos)..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white pl-10 pr-4 py-2.5 text-xs font-medium text-finora-navy focus:border-finora-cyan outline-none"/>
                </div>
                <div id="dropdownPadres" class="hidden absolute z-30 left-0 right-0 mt-1.5 max-h-60 overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-xl divide-y divide-slate-100"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nuevoCodigo" class="block text-xs font-bold text-slate-700 mb-1.5">Código</label>
                    <input id="nuevoCodigo" type="text" name="codigo" value="{{ old('codigo') }}" placeholder="Se asigna automáticamente"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-xs font-mono font-bold text-finora-navy focus:border-finora-cyan outline-none"/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nivel y Tipo Heredado</label>
                    <div id="infoHeredada" class="rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-500">
                        Selecciona una cuenta padre
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="nuevoNombre" class="block text-xs font-bold text-slate-700">Nombre de la Cuenta <span class="text-rose-500">*</span></label>
                    <button type="button" onclick="agregarCampoNombreExtra()" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#008da2] hover:underline cursor-pointer">
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>Agregar otra (lote)</span>
                    </button>
                </div>
                <input id="nuevoNombre" type="text" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej. Caja Chica Sucursal"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-xs font-medium text-finora-navy focus:border-finora-cyan outline-none"/>
                <div id="contenedorNombresExtra" class="space-y-2 mt-2"></div>
            </div>

            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input id="nuevoImputable" type="checkbox" name="permite_movimiento" value="1" checked class="rounded border-slate-300 text-finora-cyan"/>
                <span>Cuenta imputable (recibe movimientos directos en asientos)</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('contabilidad.plan-cuentas') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm hover:shadow-md transition-all cursor-pointer">
                    Guardar Cuenta
                </button>
            </div>
        </form>

        <!-- Paquetes rápidos por rubro (minimalista, en una sola fila) -->
        <section class="bg-white rounded-3xl border border-slate-100 shadow-soft p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                <div>
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Paquetes Rápidos por Rubro</h2>
                    <p class="text-[11px] text-slate-400">Agrega grupos de cuentas listos en 1 clic (sin duplicar existentes).</p>
                </div>
            </div>
            <form action="{{ route('contabilidad.plan-cuentas.paquete') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @csrf
                <select name="paquete" class="flex-1 rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-semibold text-finora-navy focus:border-finora-cyan outline-none">
                    <option value="comercio">Comercio y Retail (Caja Chica, Tránsito, Empaque, Publicidad)</option>
                    <option value="bancos">Bancos y Pagos QR (Unión, Ganadero, Mercantil, QR por Cobrar)</option>
                    <option value="servicios">Servicios y Consultoría (Asesorías, Honorarios, Software, Viáticos)</option>
                    <option value="nomina">Nómina y Cargas Sociales (CNS 10%, Gestora/AFP, Aguinaldos)</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-full text-xs font-bold bg-finora-navy text-white hover:bg-slate-800 transition-colors cursor-pointer shrink-0">
                    Aplicar Paquete
                </button>
            </form>
        </section>
    </main>

    @include('partials.panel-footer')

    @php
        $padresJson = $cuentasPadre->map(fn($p) => [
            'id' => $p->id,
            'codigo' => $p->codigo,
            'nombre' => $p->nombre,
            'nivel' => $p->nivel,
            'tipo' => $p->tipo,
        ])->values();
    @endphp
    <script>
        var padresDisponibles = @json($padresJson);

        function normTexto(txt) {
            return (txt || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        async function sugerirCodigoDesdePadre(padreId) {
            if (!padreId) return;
            const res = await fetch(`{{ url('/contabilidad/plan-cuentas/sugerir-codigo') }}/${padreId}`);
            if (!res.ok) return;
            const data = await res.json();
            document.getElementById('nuevoCodigo').value = data.codigo;
            document.getElementById('infoHeredada').textContent = `Nivel ${data.nivel} · ${data.tipo} (${data.naturaleza})`;
            document.getElementById('nuevoImputable').checked = data.nivel >= 4;
        }

        function renderDropdownPadres(filtro = '') {
            const box = document.getElementById('dropdownPadres');
            const q = normTexto(filtro.trim());
            const items = padresDisponibles.filter(p => !q || normTexto(`${p.codigo} ${p.nombre} ${p.tipo}`).includes(q)).slice(0, 25);

            if (items.length === 0) {
                box.innerHTML = '<div class="px-4 py-3 text-xs text-slate-400">Sin coincidencias</div>';
            } else {
                box.innerHTML = items.map(p => `
                    <button type="button" onclick="seleccionarPadre(${p.id})" class="w-full text-left px-3.5 py-2.5 hover:bg-cyan-50/70 transition-colors flex items-center justify-between gap-2 text-xs cursor-pointer">
                        <span class="truncate"><strong class="font-mono text-finora-navy">${p.codigo}</strong> — ${p.nombre}</span>
                        <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">N${p.nivel} · ${p.tipo}</span>
                    </button>
                `).join('');
            }
            box.classList.remove('hidden');
        }

        function seleccionarPadre(id) {
            const p = padresDisponibles.find(item => item.id == id);
            if (!p) return;
            document.getElementById('nuevoPadreId').value = p.id;
            document.getElementById('buscarPadreInput').value = `${p.codigo} — ${p.nombre}`;
            document.getElementById('dropdownPadres').classList.add('hidden');
            sugerirCodigoDesdePadre(p.id);
        }

        function agregarCampoNombreExtra() {
            const wrap = document.getElementById('contenedorNombresExtra');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2';
            row.innerHTML = `
                <input type="text" name="nombres_extra[]" placeholder="Otra cuenta bajo el mismo grupo..." class="flex-1 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2 text-xs font-medium text-finora-navy focus:border-finora-cyan outline-none"/>
                <button type="button" onclick="this.parentElement.remove()" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" title="Quitar">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            `;
            wrap.appendChild(row);
        }

        (function initCuentaCreate() {
            const input = document.getElementById('buscarPadreInput');
            const box = document.getElementById('dropdownPadres');
            if (!input || !box) return;

            input.addEventListener('focus', () => renderDropdownPadres(''));
            input.addEventListener('input', () => renderDropdownPadres(input.value));
            document.addEventListener('click', (e) => {
                if (!input.contains(e.target) && !box.contains(e.target)) {
                    box.classList.add('hidden');
                }
            });

            const preId = document.getElementById('nuevoPadreId').value;
            if (preId) seleccionarPadre(preId);
        })();
    </script>
</body>
</html>
