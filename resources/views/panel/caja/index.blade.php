<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Caja</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased flex flex-col min-h-screen">
    @php $esConsultor = auth()->check() && auth()->user()->rol === 'CONSULTOR'; @endphp

    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain"/>
                <div class="flex flex-col">
                    <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-1">Control y Arqueo de Caja</span>
                </div>
            </a>
        
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">Apertura y Cierre de Caja</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Control diario de efectivo, ingresos y arqueo de caja.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold {{ $sesionActiva ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} shrink-0">
                <span class="material-symbols-outlined text-sm">{{ $sesionActiva ? 'lock_open' : 'lock' }}</span>
                {{ $sesionActiva ? 'Caja ABIERTA #' . $sesionActiva->id : 'Caja CERRADA' }}
            </span>
        </div>

        @if(session('exito'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('exito') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800">{{ $errors->first() }}</div>
        @endif

        @if(! $sesionActiva)
            <section class="bg-white rounded-3xl border border-slate-200/90 p-6 max-w-xl shadow-xs">
                <h2 class="font-heading font-extrabold text-base text-finora-navy mb-2">Abrir Nueva Sesión de Caja</h2>
                @if($esConsultor)
                    <form id="formAbrirCaja" action="{{ route('panel.caja.abrir') }}" method="POST" class="space-y-4 mt-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Monto Inicial / Fondo de Apertura (Bs)</label>
                            <input type="number" step="0.01" min="0" name="monto_apertura" value="0.00" required onwheel="this.blur()" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm font-mono font-bold text-finora-navy focus:border-finora-blue outline-none"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Observación de Apertura</label>
                            <input type="text" name="observacion_apertura" placeholder="Ej. Fondo inicial de caja turno mañana" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700 focus:border-finora-blue outline-none"/>
                        </div>
                        <button type="button" onclick="confirmarAperturaCaja()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer">
                            <span class="material-symbols-outlined text-sm">lock_open</span>
                            Abrir Caja
                        </button>
                    </form>
                @else
                    <p class="text-xs text-slate-500 mt-2">No hay una sesión de caja abierta. Solicita al Consultor que realice la apertura de caja.</p>
                @endif
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <div class="text-[11px] font-bold text-slate-400 uppercase">Fondo Apertura</div>
                    <div class="text-xl font-extrabold font-mono text-finora-navy mt-1">Bs {{ number_format($sesionActiva->monto_apertura, 2) }}</div>
                    <div class="text-[10px] text-slate-500 mt-1">
                        Abierta por <strong class="text-slate-700">{{ $sesionActiva->usuarioApertura?->nombre ?? 'Sistema' }}</strong> · {{ $sesionActiva->fecha_apertura?->format('d/m H:i') }}
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <div class="text-[11px] font-bold text-emerald-600 uppercase">Ingresos Efectivo</div>
                    <div class="text-xl font-extrabold font-mono text-emerald-700 mt-1">+ Bs {{ number_format($resumenActiva['ingresos_efectivo'], 2) }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                    <div class="text-[11px] font-bold text-rose-600 uppercase">Egresos Efectivo</div>
                    <div class="text-xl font-extrabold font-mono text-rose-700 mt-1">- Bs {{ number_format($resumenActiva['egresos_efectivo'], 2) }}</div>
                </div>
                <div class="bg-cyan-50/70 rounded-2xl border border-cyan-200 p-4">
                    <div class="text-[11px] font-bold text-cyan-800 uppercase">Esperado en Efectivo</div>
                    <div class="text-xl font-extrabold font-mono text-finora-navy mt-1">Bs {{ number_format($resumenActiva['esperado_efectivo'], 2) }}</div>
                    <div class="text-[10px] text-slate-500 mt-0.5">Bancos/QR: Bs {{ number_format($resumenActiva['ingresos_bancos'], 2) }}</div>
                </div>
            </div>

            @if($esConsultor)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <form action="{{ route('panel.caja.movimiento') }}" method="POST" class="bg-white rounded-3xl border border-slate-200 p-5 space-y-3">
                        @csrf
                        <h3 class="font-heading font-extrabold text-sm text-finora-navy">Registrar Movimiento Manual</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <select name="tipo" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold">
                                <option value="INGRESO">Ingreso</option>
                                <option value="EGRESO">Egreso</option>
                            </select>
                            <select name="metodo" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold">
                                <option value="EFECTIVO">EFECTIVO</option>
                                <option value="QR">QR</option>
                                <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                            </select>
                            <input type="number" step="0.01" min="0.01" name="monto" required onwheel="this.blur()" placeholder="Monto Bs" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold"/>
                        </div>
                        <div class="flex gap-2">
                            <input type="text" name="concepto" required placeholder="Concepto (ej. Pago de movilidad o reposición de sencillo)" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs"/>
                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#008da2] text-white hover:bg-[#007c91] cursor-pointer">Registrar</button>
                        </div>
                    </form>

                    <form id="formCerrarCaja" action="{{ route('panel.caja.cerrar', $sesionActiva) }}" method="POST" data-esperado="{{ number_format($resumenActiva['esperado_efectivo'], 2, '.', '') }}" class="bg-white rounded-3xl border border-rose-200/80 p-5 space-y-3">
                        @csrf
                        <h3 class="font-heading font-extrabold text-sm text-rose-800">Cierre y Arqueo de Caja (Solo Consultor)</h3>
                        <p class="text-[11px] text-slate-500">Ingresa el efectivo físico contado. Si hay diferencia respecto a Bs {{ number_format($resumenActiva['esperado_efectivo'], 2) }}, se generará el asiento contable de ajuste.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Efectivo Real Contado (Bs)</label>
                                <input type="number" step="0.01" min="0" name="monto_real_efectivo" value="{{ $resumenActiva['esperado_efectivo'] }}" required onwheel="this.blur()" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold"/>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Observación de Cierre</label>
                                <input type="text" name="observacion_cierre" placeholder="Ej. Arqueo conforme" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs"/>
                            </div>
                        </div>
                        <button type="button" onclick="confirmarCierreCaja()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold bg-rose-600 text-white hover:bg-rose-700 cursor-pointer">
                            <span class="material-symbols-outlined text-sm">lock</span>
                            Confirmar y Cerrar Caja
                        </button>
                    </form>
                </div>
            @endif

            <section class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="p-4 border-b border-slate-100 bg-slate-50/70">
                    <h3 class="font-heading font-extrabold text-sm text-finora-navy">Movimientos de la Sesión Activa</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-100 text-[10px] uppercase font-bold text-slate-600">
                            <tr>
                                <th class="py-2.5 px-4">Fecha</th>
                                <th class="py-2.5 px-4">Tipo</th>
                                <th class="py-2.5 px-4">Origen</th>
                                <th class="py-2.5 px-4">Método</th>
                                <th class="py-2.5 px-4">Concepto</th>
                                <th class="py-2.5 px-4">Registrado por</th>
                                <th class="py-2.5 px-4 text-right">Monto (Bs)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($sesionActiva->movimientos as $mov)
                                <tr>
                                    <td class="py-2 px-4 text-slate-500">{{ $mov->fecha->format('d/m/Y H:i') }}</td>
                                    <td class="py-2 px-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $mov->tipo === 'INGRESO' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ \App\Support\EstadoLabel::format($mov->tipo) }}</span>
                                    </td>
                                    <td class="py-2 px-4 text-xs font-medium text-slate-700">{{ \App\Support\EstadoLabel::format($mov->origen) }}</td>
                                    <td class="py-2 px-4 font-semibold">{{ \App\Support\EstadoLabel::format($mov->metodo) }}</td>
                                    <td class="py-2 px-4">{{ $mov->concepto }}</td>
                                    <td class="py-2 px-4 text-slate-600">{{ $mov->usuario?->nombre ?? 'Sistema' }}</td>
                                    <td class="py-2 px-4 text-right font-mono font-bold {{ $mov->tipo === 'INGRESO' ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $mov->tipo === 'INGRESO' ? '+' : '-' }} {{ number_format($mov->monto, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-6 text-center text-slate-400">Aún no hay movimientos registrados en esta sesión.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-4 border-b border-slate-100 bg-slate-50/70">
                <h3 class="font-heading font-extrabold text-sm text-finora-navy">Historial de Cierres de Caja</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 text-[10px] uppercase font-bold text-slate-600">
                        <tr>
                            <th class="py-2.5 px-4">#</th>
                            <th class="py-2.5 px-4">Apertura</th>
                            <th class="py-2.5 px-4">Cierre</th>
                            <th class="py-2.5 px-4 text-right">Esperado</th>
                            <th class="py-2.5 px-4 text-right">Real</th>
                            <th class="py-2.5 px-4 text-right">Diferencia</th>
                            <th class="py-2.5 px-4">Comprobante</th>
                            <th class="py-2.5 px-4 text-center">Obs.</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($historialSesiones as $hist)
                            @php
                                $tieneObs = filled($hist->observacion_apertura) || filled($hist->observacion_cierre);
                            @endphp
                            <tr>
                                <td class="py-2 px-4 font-mono font-bold">#{{ $hist->id }}</td>
                                <td class="py-2 px-4">{{ $hist->fecha_apertura?->format('d/m/Y H:i') }} ({{ $hist->usuarioApertura?->nombre }})</td>
                                <td class="py-2 px-4">{{ $hist->fecha_cierre?->format('d/m/Y H:i') }} ({{ $hist->usuarioCierre?->nombre }})</td>
                                <td class="py-2 px-4 text-right font-mono">Bs {{ number_format($hist->monto_esperado_efectivo, 2) }}</td>
                                <td class="py-2 px-4 text-right font-mono font-bold">Bs {{ number_format($hist->monto_real_efectivo, 2) }}</td>
                                <td class="py-2 px-4 text-right font-mono font-bold {{ (float) $hist->diferencia < 0 ? 'text-rose-600' : ((float) $hist->diferencia > 0 ? 'text-emerald-600' : 'text-slate-600') }}">
                                    Bs {{ number_format($hist->diferencia, 2) }}
                                </td>
                                <td class="py-2 px-4 font-mono text-[11px] text-finora-blue">{{ $hist->asientoCierre?->numero ?? 'Cuadrado' }}</td>
                                <td class="py-2 px-4 text-center">
                                    @if($tieneObs)
                                        <button type="button"
                                            onclick="verObservacionesCaja(this)"
                                            data-id="{{ $hist->id }}"
                                            data-apertura="{{ $hist->observacion_apertura ?? '' }}"
                                            data-cierre="{{ $hist->observacion_cierre ?? '' }}"
                                            data-apertura-info="{{ $hist->fecha_apertura?->format('d/m/Y H:i') }} · {{ $hist->usuarioApertura?->nombre ?? 'Sistema' }}"
                                            data-cierre-info="{{ $hist->fecha_cierre?->format('d/m/Y H:i') }} · {{ $hist->usuarioCierre?->nombre ?? 'Sistema' }}"
                                            title="Ver observaciones"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-700 hover:bg-cyan-50 hover:text-[#008da2] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px]">sticky_note_2</span>
                                            <span>Ver</span>
                                        </button>
                                    @else
                                        <span class="text-slate-300 text-[11px]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-6 text-center text-slate-400">Sin cierres históricos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    @include('partials.panel-footer')

    <!-- Modal Confirmar Apertura / Cierre de Caja -->
    <div id="modalConfirmarCaja" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3.5">
                <div id="confirmCajaIconWrap" class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <span id="confirmCajaIcon" class="material-symbols-outlined text-[22px]">lock_open</span>
                </div>
                <div class="space-y-1 flex-1">
                    <h3 id="confirmCajaTitulo" class="font-heading text-base font-extrabold text-finora-navy">¿Confirmar operación?</h3>
                    <p id="confirmCajaMensaje" class="text-xs text-slate-500 leading-relaxed"></p>
                </div>
                <button type="button" onclick="cerrarModalCaja()" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <div id="confirmCajaResumen" class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-1.5 text-xs"></div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" onclick="cerrarModalCaja()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button id="confirmCajaSubmitBtn" type="button" class="px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-emerald-600 hover:bg-emerald-700">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Ver Observaciones de Sesión de Caja -->
    <div id="modalObservacionesCaja" data-finora-modal-portal class="hidden fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-200">
        <div class="modal-card bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 transform scale-95 opacity-0 transition-all duration-200">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-2xl bg-cyan-50 text-[#008da2] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">sticky_note_2</span>
                </div>
                <div class="flex-1">
                    <h3 id="obsCajaTitulo" class="font-heading text-base font-extrabold text-finora-navy">Observaciones de Caja</h3>
                    <p class="text-[11px] text-slate-500">Notas registradas al abrir y cerrar la sesión.</p>
                </div>
                <button type="button" onclick="cerrarModalObsCaja()" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="rounded-2xl bg-emerald-50/60 border border-emerald-200/70 p-3.5 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase text-emerald-700">Apertura</span>
                        <span id="obsAperturaInfo" class="text-[10px] text-slate-500"></span>
                    </div>
                    <p id="obsAperturaTexto" class="text-slate-700 leading-relaxed"></p>
                </div>
                <div class="rounded-2xl bg-rose-50/60 border border-rose-200/70 p-3.5 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase text-rose-700">Cierre / Arqueo</span>
                        <span id="obsCierreInfo" class="text-[10px] text-slate-500"></span>
                    </div>
                    <p id="obsCierreTexto" class="text-slate-700 leading-relaxed"></p>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="cerrarModalObsCaja()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors cursor-pointer">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let pendingForm = null;

            function fmtBs(val) {
                return 'Bs ' + Number(val || 0).toFixed(2);
            }

            function abrirModalCaja() {
                const modal = document.getElementById('modalConfirmarCaja');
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

            window.cerrarModalCaja = function () {
                const modal = document.getElementById('modalConfirmarCaja');
                const card = modal?.querySelector('.modal-card');
                if (!modal || !card) return;
                modal.classList.remove('opacity-100');
                modal.classList.add('opacity-0');
                card.classList.remove('scale-100', 'opacity-100');
                card.classList.add('scale-95', 'opacity-0');
                pendingForm = null;
                setTimeout(() => modal.classList.add('hidden'), 240);
            };

            window.confirmarAperturaCaja = function () {
                const form = document.getElementById('formAbrirCaja');
                if (!form || !form.reportValidity()) return;

                const monto = parseFloat(form.querySelector('[name="monto_apertura"]').value || '0');
                const obs = (form.querySelector('[name="observacion_apertura"]').value || '').trim();

                document.getElementById('confirmCajaIconWrap').className = 'w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0';
                document.getElementById('confirmCajaIcon').textContent = 'lock_open';
                document.getElementById('confirmCajaTitulo').textContent = '¿Abrir nueva sesión de caja?';
                document.getElementById('confirmCajaMensaje').textContent = 'Verifica que el fondo inicial coincida con el efectivo real antes de abrir la caja. Esta acción no genera asiento contable.';
                document.getElementById('confirmCajaResumen').innerHTML =
                    `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Fondo de apertura:</span><span class="font-mono font-extrabold text-finora-navy">${fmtBs(monto)}</span></div>` +
                    (obs ? `<div class="flex justify-between gap-4"><span class="text-slate-500 font-semibold shrink-0">Observación:</span><span class="text-slate-700 text-right">${obs.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}</span></div>` : '');

                const submitBtn = document.getElementById('confirmCajaSubmitBtn');
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-emerald-600 hover:bg-emerald-700';
                submitBtn.textContent = 'Sí, abrir caja';

                pendingForm = form;
                abrirModalCaja();
            };

            window.confirmarCierreCaja = function () {
                const form = document.getElementById('formCerrarCaja');
                if (!form || !form.reportValidity()) return;

                const esperado = parseFloat(form.dataset.esperado || '0');
                const real = parseFloat(form.querySelector('[name="monto_real_efectivo"]').value || '0');
                const diff = Math.round((real - esperado) * 100) / 100;
                const hayDiff = Math.abs(diff) >= 0.01;

                document.getElementById('confirmCajaIconWrap').className = hayDiff
                    ? 'w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0'
                    : 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
                document.getElementById('confirmCajaIcon').textContent = hayDiff ? 'warning' : 'lock';
                document.getElementById('confirmCajaTitulo').textContent = '¿Cerrar caja y registrar arqueo?';
                document.getElementById('confirmCajaMensaje').textContent = hayDiff
                    ? (diff < 0
                        ? `Se detectó un FALTANTE de ${fmtBs(Math.abs(diff))}. Al confirmar se generará automáticamente un asiento contable de ajuste (TRS).`
                        : `Se detectó un SOBRANTE de ${fmtBs(diff)}. Al confirmar se generará automáticamente un asiento contable de ajuste (TRS).`)
                    : 'El arqueo está cuadrado (diferencia Bs 0.00). No se generará ningún asiento contable de ajuste.';

                const diffColor = diff < 0 ? 'text-rose-600' : (diff > 0 ? 'text-emerald-600' : 'text-slate-700');
                document.getElementById('confirmCajaResumen').innerHTML =
                    `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Esperado en efectivo:</span><span class="font-mono font-bold text-slate-700">${fmtBs(esperado)}</span></div>` +
                    `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Real contado:</span><span class="font-mono font-extrabold text-finora-navy">${fmtBs(real)}</span></div>` +
                    `<div class="flex justify-between pt-1.5 border-t border-slate-200"><span class="text-slate-600 font-bold">Diferencia:</span><span class="font-mono font-extrabold ${diffColor}">${diff > 0 ? '+' : ''}${fmtBs(diff)}</span></div>`;

                const submitBtn = document.getElementById('confirmCajaSubmitBtn');
                submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700';
                submitBtn.textContent = hayDiff ? 'Sí, cerrar y contabilizar' : 'Sí, cerrar caja';

                pendingForm = form;
                abrirModalCaja();
            };

            document.getElementById('confirmCajaSubmitBtn')?.addEventListener('click', function () {
                if (pendingForm) {
                    const formToSubmit = pendingForm;
                    pendingForm = null;
                    formToSubmit.submit();
                }
            });

            window.verObservacionesCaja = function (btn) {
                const modal = document.getElementById('modalObservacionesCaja');
                const card = modal?.querySelector('.modal-card');
                if (!modal || !card) return;
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }

                document.getElementById('obsCajaTitulo').textContent = `Observaciones · Caja #${btn.dataset.id}`;
                document.getElementById('obsAperturaInfo').textContent = btn.dataset.aperturaInfo || '';
                document.getElementById('obsCierreInfo').textContent = btn.dataset.cierreInfo || '';

                const txtApertura = (btn.dataset.apertura || '').trim();
                const txtCierre = (btn.dataset.cierre || '').trim();
                document.getElementById('obsAperturaTexto').textContent = txtApertura || 'Sin observación registrada.';
                document.getElementById('obsAperturaTexto').className = txtApertura ? 'text-slate-700 leading-relaxed' : 'text-slate-400 italic';
                document.getElementById('obsCierreTexto').textContent = txtCierre || 'Sin observación registrada.';
                document.getElementById('obsCierreTexto').className = txtCierre ? 'text-slate-700 leading-relaxed' : 'text-slate-400 italic';

                modal.classList.remove('hidden');
                requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    modal.classList.add('opacity-100');
                    card.classList.remove('scale-95', 'opacity-0');
                    card.classList.add('scale-100', 'opacity-100');
                });
            };

            window.cerrarModalObsCaja = function () {
                const modal = document.getElementById('modalObservacionesCaja');
                const card = modal?.querySelector('.modal-card');
                if (!modal || !card) return;
                modal.classList.remove('opacity-100');
                modal.classList.add('opacity-0');
                card.classList.remove('scale-100', 'opacity-100');
                card.classList.add('scale-95', 'opacity-0');
                setTimeout(() => modal.classList.add('hidden'), 240);
            };

            document.getElementById('modalConfirmarCaja')?.addEventListener('click', function (e) {
                if (e.target === this) window.cerrarModalCaja();
            });

            document.getElementById('modalObservacionesCaja')?.addEventListener('click', function (e) {
                if (e.target === this) window.cerrarModalObsCaja();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('modalConfirmarCaja');
                    if (modal && !modal.classList.contains('hidden')) {
                        window.cerrarModalCaja();
                    }
                    const modalObs = document.getElementById('modalObservacionesCaja');
                    if (modalObs && !modalObs.classList.contains('hidden')) {
                        window.cerrarModalObsCaja();
                    }
                }
            });
        })();
    </script>
</body>
</html>
