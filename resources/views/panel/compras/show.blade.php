<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Compra #{{ $compra->id }}</title>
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
                <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Ficha de Compra</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @if (session('exito'))
            <div role="alert" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 text-sm font-medium space-y-1">
                @foreach ($errors->all() as $msg)
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-600 shrink-0">error</span>
                        <span>{{ $msg }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @php
            $esCredito = $compra->forma_pago === 'CREDITO';
            $pasosCompra = [
                ['key' => 'BORRADOR', 'label' => 'Borrador', 'icon' => 'edit_note'],
                ['key' => 'SOLICITADA', 'label' => 'Pedido hecho', 'icon' => 'shopping_bag'],
                ['key' => 'EN_CAMINO', 'label' => 'En camino', 'icon' => 'local_shipping'],
                ['key' => 'RECIBIDA', 'label' => 'Recibida', 'icon' => 'inventory_2'],
            ];
            if ($esCredito) {
                $pasosCompra[] = ['key' => 'PAGADA', 'label' => 'Pagada', 'icon' => 'paid'];
            }
            $indiceActual = match($compra->estado) {
                'BORRADOR' => 0,
                'SOLICITADA' => 1,
                'EN_CAMINO' => 2,
                'RECIBIDA' => $esCredito && $compra->pagada_en ? 4 : 3,
                default => -1,
            };
        @endphp

        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="font-heading text-2xl font-extrabold text-finora-navy">
                            Orden de Compra #{{ $compra->id }}
                        </h1>
                        @php
                            $badgeStyle = match($compra->estado) {
                                'RECIBIDA' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                'EN_CAMINO' => 'bg-cyan-50 border-cyan-200 text-cyan-800',
                                'SOLICITADA' => 'bg-blue-50 border-blue-200 text-blue-800',
                                'CANCELADA' => 'bg-red-50 border-red-200 text-red-700',
                                default => 'bg-slate-100 border-slate-200 text-slate-600',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeStyle }}">
                            {{ \App\Support\EstadoLabel::format($compra->estado) }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $esCredito ? 'bg-finora-royal-light border-finora-royal-border text-finora-royal-dark' : 'bg-cyan-50 border-cyan-200 text-[#008da2]' }}">
                            {{ $esCredito ? 'Crédito Proveedor (21 días)' : 'Al Contado (' . ($compra->metodo_pago ?: 'Efectivo') . ')' }}
                        </span>
                        @if ($compra->estaPendientePago())
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border bg-amber-50 border-amber-200 text-amber-800">
                                Pendiente de pago{{ $compra->fecha_vencimiento_pago ? ' · vence ' . $compra->fecha_vencimiento_pago->format('d/m/Y') : '' }}
                            </span>
                        @elseif ($esCredito && $compra->pagada_en)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border bg-emerald-50 border-emerald-200 text-emerald-800">
                                Pagada el {{ $compra->pagada_en->format('d/m/Y') }}{{ $compra->metodo_pago_cancelacion ? ' (' . $compra->metodo_pago_cancelacion . ')' : '' }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-finora-subtle mt-1">
                        Proveedor: <strong class="text-finora-navy">{{ $compra->proveedor->nombre }}</strong> &bull; Solicitada el {{ $compra->fecha_solicitud ? $compra->fecha_solicitud->format('d/m/Y H:i') : '-' }}
                    </p>
                </div>

                @if ($compra->estado === 'BORRADOR')
                    <div class="flex flex-col items-start md:items-end gap-2">
                        <form action="{{ route('panel.compras.estado', $compra) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="SOLICITADA">
                            <button type="submit" class="px-5 py-2.5 bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold rounded-full transition-colors inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <span class="material-symbols-outlined text-sm">shopping_bag</span>
                                Ya hice el pedido
                            </button>
                        </form>
                        <div class="flex items-center gap-3 text-[11px] font-semibold">
                            <button type="button" id="btnOpenRecepcionModal" class="text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer">
                                ¿Ya llegó? Confirmar recepción
                            </button>
                            <span class="text-slate-300">·</span>
                            <button type="button" id="btnOpenCancelarModal" class="text-slate-400 hover:text-rose-600 cursor-pointer">
                                Cancelar orden
                            </button>
                        </div>
                    </div>
                @elseif ($compra->estado === 'SOLICITADA')
                    <div class="flex flex-col items-start md:items-end gap-2">
                        <form action="{{ route('panel.compras.estado', $compra) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="EN_CAMINO">
                            <button type="submit" class="px-5 py-2.5 bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold rounded-full transition-colors inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <span class="material-symbols-outlined text-sm">local_shipping</span>
                                Marcar en camino
                            </button>
                        </form>
                        <div class="flex items-center gap-3 text-[11px] font-semibold">
                            <button type="button" id="btnOpenRecepcionModal" class="text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer">
                                ¿Ya llegó? Confirmar recepción
                            </button>
                            <span class="text-slate-300">·</span>
                            <button type="button" id="btnOpenCancelarModal" class="text-slate-400 hover:text-rose-600 cursor-pointer">
                                Cancelar orden
                            </button>
                        </div>
                    </div>
                @elseif ($compra->estado === 'EN_CAMINO')
                    <div class="flex flex-col items-start md:items-end gap-2">
                        <button type="button" id="btnOpenRecepcionModal" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full transition-colors inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <span class="material-symbols-outlined text-sm">inventory_2</span>
                            Confirmar recepción
                        </button>
                        <button type="button" id="btnOpenCancelarModal" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 cursor-pointer">
                            Cancelar orden
                        </button>
                    </div>
                @elseif ($compra->estaPendientePago())
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btnOpenPagarProveedorModal" class="px-5 py-2.5 bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold rounded-full transition-colors inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <span class="material-symbols-outlined text-sm">payments</span>
                            Registrar pago
                        </button>
                    </div>
                @endif
            </div>

            @if ($compra->estado !== 'CANCELADA')
                <div class="pt-4 border-t border-slate-100 overflow-x-auto">
                    <ol class="flex items-center justify-between gap-2 min-w-[460px]">
                        @foreach ($pasosCompra as $i => $paso)
                            @php
                                $completado = $i < $indiceActual || ($compra->estado === 'RECIBIDA' && !$compra->estaPendientePago() && $i === $indiceActual);
                                $activo = $i === $indiceActual && !$completado;
                            @endphp
                            <li class="flex-1 flex items-center gap-2 {{ $loop->last ? 'flex-none' : '' }}">
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-[15px] transition-colors {{ $completado ? 'bg-emerald-500 text-white' : ($activo ? 'bg-finora-royal text-white ring-4 ring-finora-royal-light' : 'bg-slate-100 text-slate-400') }}">
                                        <span class="material-symbols-outlined text-[15px]">{{ $completado ? 'check' : $paso['icon'] }}</span>
                                    </span>
                                    <span class="text-xs font-bold whitespace-nowrap {{ $activo ? 'text-finora-royal-deep' : ($completado ? 'text-emerald-700' : 'text-slate-400') }}">
                                        {{ $paso['label'] }}
                                    </span>
                                    @if ($activo)
                                        <span class="rounded-full bg-finora-royal px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-white">Ahora</span>
                                    @endif
                                </div>
                                @if (! $loop->last)
                                    <span class="h-0.5 flex-1 rounded-full {{ $i < $indiceActual ? 'bg-emerald-400' : 'bg-slate-200' }}"></span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-soft space-y-4">
            <h3 class="font-heading font-bold text-sm text-finora-navy">Productos Solicitados</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs divide-y divide-slate-100">
                    <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase">
                        <tr>
                            <th class="py-2.5 px-3">Código</th>
                            <th class="py-2.5 px-3">Producto</th>
                            <th class="py-2.5 px-3 text-center">Cantidad</th>
                            <th class="py-2.5 px-3 text-right">Costo Unitario</th>
                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($compra->detalles as $det)
                            <tr>
                                <td class="py-2.5 px-3 font-mono text-slate-600 font-bold">{{ $det->producto->codigo }}</td>
                                <td class="py-2.5 px-3 font-bold text-finora-navy">{{ $det->producto->nombre }}</td>
                                <td class="py-2.5 px-3 text-center font-bold">{{ $det->cantidad }}</td>
                                <td class="py-2.5 px-3 text-right text-slate-600">@money($det->costo_unitario)</td>
                                <td class="py-2.5 px-3 text-right font-bold text-finora-navy">@money($det->subtotal)</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t border-slate-200 font-bold text-sm text-finora-navy">
                        <tr>
                            <td colspan="4" class="py-3 px-3 text-right">Total Orden:</td>
                            <td class="py-3 px-3 text-right text-finora-blue">@money($compra->total)</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($compra->observaciones)
                <div class="pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold text-finora-subtle block">Observaciones:</span>
                    <p class="text-xs text-slate-700 mt-0.5">{{ $compra->observaciones }}</p>
                </div>
            @elseif ($compra->estaPendientePago())
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="btnOpenPagarProveedorModal" class="px-4 py-2 bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold rounded-full transition-colors inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                        <span class="material-symbols-outlined text-sm">payments</span>
                        Registrar Pago
                    </button>
                </div>
            @endif
        </div>

    @if (in_array($compra->estado, ['BORRADOR', 'SOLICITADA', 'EN_CAMINO']))
        <!-- Modal Recepción con Resumen de Ingreso a Inventario -->
        <div id="modalConfirmarRecepcion" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">inventory</span>
                        </div>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-slate-900">Confirmar Ingreso a Inventario</h3>
                            <p class="text-xs text-slate-400">Recepción de Orden #{{ $compra->id }} - {{ $compra->proveedor->nombre }}</p>
                        </div>
                    </div>
                    <button type="button" class="btnCloseModal text-slate-400 hover:text-slate-600 p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <div class="bg-slate-50 rounded-2xl p-4 space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Proveedor:</span>
                        <strong class="text-slate-800">{{ $compra->proveedor->nombre }}</strong>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Forma de Pago / Financiamiento:</span>
                        <span class="font-bold text-slate-700">
                            {{ $compra->forma_pago === 'CREDITO' ? 'Crédito Proveedor (Factura a Plazo)' : 'Al Contado (' . ($compra->metodo_pago ?: 'Efectivo') . ')' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-200/80">
                        <span class="font-bold text-slate-700">Total Factura:</span>
                        <span class="font-heading font-black text-slate-900 text-sm">Bs {{ number_format($compra->total, 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('panel.compras.estado', $compra) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="RECIBIDA">

                    <div class="space-y-2 text-xs">
                    <span class="font-bold text-slate-700 uppercase tracking-wider text-[11px] block">Productos que ingresarán al almacén</span>
                    <div class="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                        @foreach ($compra->detalles as $det)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="truncate mr-2">
                                        <span class="font-bold text-slate-800 block truncate">{{ $det->producto->nombre }}</span>
                                        <span class="text-[10px] text-slate-400">Costo Unit.: Bs {{ number_format($det->costo_unitario, 2) }} · Cantidad: {{ $det->cantidad }}</span>
                                    </div>
                                    <span class="material-symbols-outlined text-emerald-600 shrink-0">inventory_2</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Ciclo recibido</label>
                                        <input type="text" name="recepcion[{{ $det->id }}][ciclo_natura]" value="{{ $det->ciclo_natura }}" placeholder="Ej. 16" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-finora-blue"/>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Lote del proveedor <span class="font-normal text-slate-400">(opcional)</span></label>
                                        <input type="text" name="recepcion[{{ $det->id }}][codigo_lote]" placeholder="Si no existe, se genera uno interno" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-finora-blue"/>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Vencimiento <span class="font-normal text-slate-400">(opcional)</span></label>
                                        <input type="date" name="recepcion[{{ $det->id }}][fecha_vencimiento]" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-finora-blue"/>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Cantidad recibida</label>
                                        <input type="number" name="recepcion[{{ $det->id }}][cantidad]" value="{{ $det->cantidad }}" min="1" max="{{ $det->cantidad }}" required class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-bold outline-none focus:border-finora-blue"/>
                                    </div>
                                </div>
                                <input type="text" name="recepcion[{{ $det->id }}][observaciones]" placeholder="Observaciones del lote (opcional)" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-finora-blue"/>
                            </div>
                        @endforeach
                    </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" class="btnCloseModal px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors cursor-pointer inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span>Sí, Confirmar Recepción</span>
                        </button>
                    </div>
                </form>
                </div>
            </div>
        </div>

        <!-- Modal Cancelar Compra -->
        <div id="modalCancelarCompra" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                <div class="flex items-center gap-3 text-red-600">
                    <div class="w-10 h-10 rounded-2xl bg-red-50 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">cancel</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-slate-900">¿Cancelar Orden de Compra?</h3>
                        <p class="text-xs text-slate-400">Esta orden pasará a estado CANCELADA y no ingresará al inventario.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" class="btnCloseModal px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Volver
                    </button>
                    <form action="{{ route('panel.compras.estado', $compra) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="CANCELADA">
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-colors cursor-pointer">
                            Sí, Cancelar Orden
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const btnOpenRecepcion = document.getElementById('btnOpenRecepcionModal');
                const modalRecepcion = document.getElementById('modalConfirmarRecepcion');
                const btnOpenCancelar = document.getElementById('btnOpenCancelarModal');
                const modalCancelar = document.getElementById('modalCancelarCompra');

                const openModal = (modal) => {
                    if (!modal) return;
                    if (window.finoraOpenModal) {
                        window.finoraOpenModal(modal);
                    } else {
                        if (modal.parentElement !== document.body) document.body.appendChild(modal);
                        modal.classList.remove('hidden', 'opacity-0');
                    }
                };
                const closeModal = (modal) => {
                    if (!modal) return;
                    if (window.finoraCloseModal) {
                        window.finoraCloseModal(modal);
                    } else {
                        modal.classList.add('hidden');
                    }
                };

                if (btnOpenRecepcion && modalRecepcion) {
                    btnOpenRecepcion.addEventListener('click', () => openModal(modalRecepcion));
                }
                if (btnOpenCancelar && modalCancelar) {
                    btnOpenCancelar.addEventListener('click', () => openModal(modalCancelar));
                }

                [modalRecepcion, modalCancelar].filter(Boolean).forEach((modal) => {
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal(modal);
                    });
                    modal.querySelectorAll('.btnCloseModal').forEach((btn) => {
                        btn.addEventListener('click', () => closeModal(modal));
                    });
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        closeModal(modalRecepcion);
                        closeModal(modalCancelar);
                    }
                });
            })();
        </script>
    @endif
    @if ($compra->estaPendientePago())
        <!-- Modal Registrar Pago a Proveedor -->
        <div id="modalPagarProveedor" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0" role="dialog" aria-modal="true" aria-labelledby="modalPagarProveedorTitulo">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-cyan-50 text-[#008da2] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">payments</span>
                        </div>
                        <div>
                            <h3 id="modalPagarProveedorTitulo" class="font-heading font-extrabold text-base text-slate-900">Registrar pago a proveedor</h3>
                            <p class="text-xs text-slate-400">Compra #{{ $compra->id }} · {{ $compra->proveedor->nombre }}</p>
                        </div>
                    </div>
                    <button type="button" class="btnCloseModal text-slate-400 hover:text-slate-600 p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <div class="bg-slate-50 rounded-2xl p-4 space-y-1.5 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total a pagar:</span>
                        <strong class="font-heading font-black text-slate-900 text-sm">@money($compra->total)</strong>
                    </div>
                    @if ($compra->fecha_vencimiento_pago)
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Vencimiento:</span>
                            <span class="font-bold text-slate-700">{{ $compra->fecha_vencimiento_pago->format('d/m/Y') }}</span>
                        </div>
                    @endif
                </div>

                <form action="{{ route('panel.compras.pagar', $compra) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="metodo_pago_proveedor" class="block text-xs font-bold text-slate-700 mb-1.5">Origen del pago</label>
                        <select id="metodo_pago_proveedor" name="metodo_pago" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-800 outline-none focus:border-[#008da2]">
                            <option value="EFECTIVO">Efectivo (Caja Moneda Nacional)</option>
                            <option value="QR">QR (Bancos Moneda Nacional)</option>
                            <option value="TRANSFERENCIA">Transferencia bancaria (Bancos)</option>
                        </select>
                    </div>
                    <p class="text-[11px] text-slate-500">Se registrará el egreso en Caja diaria y el asiento contable automático cancelando Cuentas por Pagar Proveedores.</p>
                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="button" class="btnCloseModal px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold rounded-xl shadow-sm transition-colors cursor-pointer">
                            Confirmar pago
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            (function () {
                const btnOpen = document.getElementById('btnOpenPagarProveedorModal');
                const modal = document.getElementById('modalPagarProveedor');
                if (!btnOpen || !modal) return;

                const openModal = () => {
                    if (window.finoraOpenModal) {
                        window.finoraOpenModal(modal);
                    } else {
                        if (modal.parentElement !== document.body) document.body.appendChild(modal);
                        modal.classList.remove('hidden', 'opacity-0');
                    }
                };
                const closeModal = () => {
                    if (window.finoraCloseModal) {
                        window.finoraCloseModal(modal);
                    } else {
                        modal.classList.add('hidden');
                    }
                };

                btnOpen.addEventListener('click', openModal);
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                modal.querySelectorAll('.btnCloseModal').forEach((btn) => {
                    btn.addEventListener('click', closeModal);
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') closeModal();
                });
            })();
        </script>
    @endif
    </main>
</body>
</html>
