<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Nuevo Comprobante Contable</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Nuevo Comprobante</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-4xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @if (isset($errors) && $errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 text-sm font-medium">
                <div class="flex items-center gap-2 mb-2 font-bold">
                    <span class="material-symbols-outlined text-rose-600">error</span>
                    <span>No se pudo registrar el asiento:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-finora-navy tracking-tight">Registrar Asiento</h1>
                <p class="text-xs text-slate-500 mt-1">Registra movimientos contables manuales con control de partida doble.</p>
            </div>
            <a href="{{ route('contabilidad.libro-diario') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors self-start sm:self-auto">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Volver
            </a>
        </div>

        <form action="{{ route('contabilidad.asientos.store') }}" method="POST" id="formAsiento" class="bg-white rounded-3xl border border-slate-100 shadow-soft p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Cabecera del Comprobante -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-5">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipo de Comprobante <span class="text-rose-500">*</span></label>
                    <select name="tipo_comprobante_id" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan">
                        @foreach($tiposComprobante as $tc)
                            <option value="{{ $tc->id }}" {{ $tc->codigo === 'TRS' ? 'selected' : '' }}>
                                {{ $tc->codigo }} — {{ $tc->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Fecha Contable <span class="text-rose-500">*</span></label>
                    <input type="date" name="fecha" value="{{ now()->toDateString() }}" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Glosa General <span class="text-rose-500">*</span></label>
                    <input type="text" name="glosa" value="{{ old('glosa') }}" required placeholder="Ej. Pago de servicios básicos del mes" class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-finora-cyan"/>
                </div>
            </div>

            <!-- Detalle de Partidas Dinámicas -->
            <div class="pt-5 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">Partidas (Debe y Haber)</span>
                    <button type="button" onclick="agregarFila()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-finora-cyan/10 text-finora-navy hover:bg-finora-cyan/20 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-sm text-finora-cyan">add_circle</span>
                        <span>Agregar Fila</span>
                    </button>
                </div>

                <div class="border border-slate-200/80 rounded-2xl">
                    <div class="hidden md:grid md:grid-cols-12 gap-2.5 px-3.5 py-2.5 bg-slate-50/80 border-b border-slate-200/80 rounded-t-2xl text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <div class="md:col-span-5">Cuenta Contable</div>
                        <div class="md:col-span-2">Glosa</div>
                        <div class="md:col-span-2 text-right">Debe (Bs)</div>
                        <div class="md:col-span-2 text-right">Haber (Bs)</div>
                        <div class="md:col-span-1 text-center"></div>
                    </div>

                    <div id="filasCuerpo" class="divide-y divide-slate-100 bg-white">
                        <!-- Filas dinámicas generadas en JS -->
                    </div>

                    <div class="grid grid-cols-12 gap-2.5 px-3.5 py-3 bg-slate-50/80 border-t border-slate-200/80 rounded-b-2xl items-center text-xs font-bold">
                        <div class="col-span-12 md:col-span-7 md:text-right uppercase tracking-wider text-[11px] text-slate-500">
                            Sumas Iguales
                        </div>
                        <div class="col-span-5 md:col-span-2 text-right font-mono text-finora-navy">
                            <span class="md:hidden text-[10px] text-slate-400 font-sans mr-1">Debe:</span>Bs <span id="txtTotalDebe">0.00</span>
                        </div>
                        <div class="col-span-5 md:col-span-2 text-right font-mono text-finora-navy">
                            <span class="md:hidden text-[10px] text-slate-400 font-sans mr-1">Haber:</span>Bs <span id="txtTotalHaber">0.00</span>
                        </div>
                        <div class="col-span-2 md:col-span-1"></div>
                    </div>
                </div>

                <!-- Barra de Estado de Cuadre de Partida Doble -->
                <div id="bannerCuadre" class="mt-4 px-4 py-3 rounded-2xl border transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold">
                    <div class="flex items-center gap-2" id="txtMensajeCuadre"></div>
                    <div id="txtDiferencia" class="font-mono shrink-0">
                        Diferencia: Bs 0.00
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('contabilidad.libro-diario') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Cancelar
                </a>
                <button type="submit" id="btnGuardar" disabled class="px-6 py-2.5 rounded-full text-xs font-bold bg-slate-200 text-slate-400 cursor-not-allowed transition-all">
                    Guardar Comprobante
                </button>
            </div>
        </form>

    </main>

    @include('partials.panel-footer')

    <!-- JSON con Cuentas Imputables para el selector buscable -->
    @php
        $cuentasJson = $cuentas->map(fn($c) => ['id' => $c->id, 'codigo' => $c->codigo, 'nombre' => $c->nombre, 'tipo' => $c->tipo])->values();
    @endphp
    <script>
        var cuentasDisponibles = @json($cuentasJson);
        var filaIndex = 0;

        function normTexto(t) {
            return (t || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        function crearFilaHtml(index, preId = '', preDebe = 0, preHaber = 0) {
            const preCuenta = cuentasDisponibles.find(c => c.id == preId);
            const preLabel = preCuenta ? `${preCuenta.codigo} — ${preCuenta.nombre}` : '';

            return `
                <div id="fila_${index}" class="fila-asiento grid grid-cols-12 gap-2.5 p-3 items-center hover:bg-slate-50/60 transition-colors">
                    <div class="col-span-12 md:col-span-5 min-w-0 relative picker-cuenta-wrap">
                        <label class="md:hidden block text-[10px] font-bold text-slate-400 mb-1">Cuenta Contable</label>
                        <input type="hidden" name="detalles[${index}][cuenta_contable_id]" value="${preCuenta ? preCuenta.id : ''}" class="input-cuenta-id" required/>
                        <div class="relative">
                            <span class="material-symbols-outlined text-sm text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                            <input type="text" autocomplete="off" value="${preLabel}" placeholder="Buscar cuenta por código o nombre..."
                                   onfocus="abrirPickerCuenta(this)" oninput="filtrarPickerCuenta(this)"
                                   class="input-cuenta-search w-full min-w-0 text-xs font-medium pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-finora-cyan"/>
                        </div>
                        <div class="dropdown-cuenta hidden absolute z-40 left-0 right-0 mt-1 max-h-52 overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-xl divide-y divide-slate-100"></div>
                    </div>
                    <div class="col-span-12 md:col-span-2 min-w-0">
                        <label class="md:hidden block text-[10px] font-bold text-slate-400 mb-1">Glosa</label>
                        <input type="text" name="detalles[${index}][glosa_detalle]" placeholder="Opcional..." class="w-full min-w-0 text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-finora-cyan"/>
                    </div>
                    <div class="col-span-5 md:col-span-2 min-w-0">
                        <label class="md:hidden block text-[10px] font-bold text-slate-400 mb-1">Debe (Bs)</label>
                        <input type="number" step="0.01" min="0" name="detalles[${index}][debe]" value="${preDebe > 0 ? preDebe : ''}" placeholder="0.00" oninput="actualizarCuadre()" class="input-debe w-full min-w-0 text-xs font-mono text-right px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-finora-cyan"/>
                    </div>
                    <div class="col-span-5 md:col-span-2 min-w-0">
                        <label class="md:hidden block text-[10px] font-bold text-slate-400 mb-1">Haber (Bs)</label>
                        <input type="number" step="0.01" min="0" name="detalles[${index}][haber]" value="${preHaber > 0 ? preHaber : ''}" placeholder="0.00" oninput="actualizarCuadre()" class="input-haber w-full min-w-0 text-xs font-mono text-right px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-finora-cyan"/>
                    </div>
                    <div class="col-span-2 md:col-span-1 flex items-center justify-center pt-4 md:pt-0">
                        <button type="button" onclick="eliminarFila(${index})" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" title="Eliminar fila">
                            <span class="material-symbols-outlined text-base">delete</span>
                        </button>
                    </div>
                </div>
            `;
        }

        function abrirPickerCuenta(inputEl) {
            document.querySelectorAll('.dropdown-cuenta').forEach(d => d.classList.add('hidden'));
            filtrarPickerCuenta(inputEl, true);
        }

        function filtrarPickerCuenta(inputEl, mostrarTodo = false) {
            const wrap = inputEl.closest('.picker-cuenta-wrap');
            const box = wrap.querySelector('.dropdown-cuenta');
            const hidden = wrap.querySelector('.input-cuenta-id');
            if (!mostrarTodo) hidden.value = '';
            const q = mostrarTodo ? '' : normTexto(inputEl.value.trim());
            const matches = cuentasDisponibles.filter(c => !q || normTexto(`${c.codigo} ${c.nombre} ${c.tipo}`).includes(q)).slice(0, 25);

            if (matches.length === 0) {
                box.innerHTML = '<div class="px-3 py-2.5 text-xs text-slate-400">Sin cuentas coincidentes</div>';
            } else {
                box.innerHTML = matches.map(c => `
                    <button type="button" onmousedown="seleccionarCuentaPicker(this, ${c.id}, '${c.codigo} — ${c.nombre.replace(/'/g, "\\'")}')"
                            class="w-full text-left px-3 py-2 hover:bg-cyan-50/70 transition-colors flex items-center justify-between gap-2 text-xs cursor-pointer">
                        <span class="truncate"><strong class="font-mono text-finora-navy">${c.codigo}</strong> — ${c.nombre}</span>
                        <span class="shrink-0 text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">${c.tipo}</span>
                    </button>
                `).join('');
            }
            box.classList.remove('hidden');
        }

        function seleccionarCuentaPicker(btn, id, label) {
            const wrap = btn.closest('.picker-cuenta-wrap');
            wrap.querySelector('.input-cuenta-id').value = id;
            wrap.querySelector('.input-cuenta-search').value = label;
            wrap.querySelector('.dropdown-cuenta').classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.picker-cuenta-wrap')) {
                document.querySelectorAll('.dropdown-cuenta').forEach(d => d.classList.add('hidden'));
            }
        });

        function agregarFila(preId = '', preDebe = 0, preHaber = 0) {
            const cuerpo = document.getElementById('filasCuerpo');
            cuerpo.insertAdjacentHTML('beforeend', crearFilaHtml(filaIndex++, preId, preDebe, preHaber));
            actualizarCuadre();
        }

        function eliminarFila(index) {
            const filas = document.querySelectorAll('#filasCuerpo .fila-asiento');
            if (filas.length <= 2) {
                alert('Un asiento contable requiere al menos 2 partidas para cumplir con la Partida Doble.');
                return;
            }
            const fila = document.getElementById(`fila_${index}`);
            if (fila) fila.remove();
            actualizarCuadre();
        }

        function actualizarCuadre() {
            let totalDebe = 0;
            let totalHaber = 0;

            document.querySelectorAll('.input-debe').forEach(inp => {
                totalDebe += parseFloat(inp.value) || 0;
            });

            document.querySelectorAll('.input-haber').forEach(inp => {
                totalHaber += parseFloat(inp.value) || 0;
            });

            totalDebe = Math.round(totalDebe * 100) / 100;
            totalHaber = Math.round(totalHaber * 100) / 100;

            const diff = Math.round(Math.abs(totalDebe - totalHaber) * 100) / 100;
            const cuadrado = (diff === 0 && totalDebe > 0);

            document.getElementById('txtTotalDebe').innerText = totalDebe.toFixed(2);
            document.getElementById('txtTotalHaber').innerText = totalHaber.toFixed(2);
            document.getElementById('txtDiferencia').innerText = `Diferencia: Bs ${diff.toFixed(2)}`;

            const banner = document.getElementById('bannerCuadre');
            const mensaje = document.getElementById('txtMensajeCuadre');
            const btn = document.getElementById('btnGuardar');

            if (cuadrado) {
                banner.className = 'mt-4 px-4 py-3 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold';
                mensaje.innerHTML = '<span class="material-symbols-outlined text-emerald-600 text-lg">verified</span><span>Partida doble cuadrada correctamente.</span>';
                btn.disabled = false;
                btn.className = 'px-6 py-2.5 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-md hover:shadow-lg transition-all cursor-pointer';
            } else {
                banner.className = 'mt-4 px-4 py-3 rounded-2xl border border-amber-200 bg-amber-50 text-amber-900 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold';
                mensaje.innerHTML = '<span class="material-symbols-outlined text-amber-600 text-lg">warning</span><span>El Debe y el Haber deben coincidir para guardar.</span>';
                btn.disabled = true;
                btn.className = 'px-6 py-2.5 rounded-full text-xs font-bold bg-slate-200 text-slate-400 cursor-not-allowed transition-all';
            }
        }

        // Inicializar con 2 filas básicas al cargar
        document.addEventListener('DOMContentLoaded', () => {
            agregarFila();
            agregarFila();
        });
    </script>
</body>
</html>
