<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Registrar Venta</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Nueva Venta</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">
                    @if ($pedido)
                        Venta desde Pedido #{{ $pedido->id }}
                    @else
                        Nueva Venta
                    @endif
                </h1>
                <span class="rounded-full border px-3 py-1 text-xs font-bold {{ $pedido ? 'border-purple-200 bg-purple-50 text-purple-800 dark:border-purple-700 dark:bg-purple-950/60 dark:text-purple-200' : 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-700 dark:bg-blue-950/60 dark:text-blue-200' }}">
                    {{ $pedido ? 'Origen: pedido' : 'Origen: venta directa' }}
                </span>
            </div>
            <a href="{{ route('panel.ventas.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-soft">

            <form action="{{ route('panel.ventas.store') }}" method="POST" class="space-y-6">
                @csrf

                @if ($pedido)
                    @php
                        $preferenciaPago = 'CONTADO';
                        if (str_contains(strtoupper($pedido->observaciones ?? ''), 'CREDITO')) {
                            $preferenciaPago = 'CREDITO';
                        }
                    @endphp
                    <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
                    <input type="hidden" name="cliente_id" value="{{ $pedido->cliente_id }}">
                    <div class="bg-cyan-50 dark:bg-cyan-950/50 border border-cyan-200 dark:border-cyan-800 p-4 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-cyan-900 dark:text-cyan-100 shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#008da2] text-white flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                            </div>
                            <div>
                                <span class="font-extrabold text-sm text-finora-navy dark:text-white block">Generando venta desde Pedido #{{ $pedido->id }}</span>
                                <span class="text-slate-600 dark:text-slate-300">Cliente: <strong>{{ $pedido->cliente->persona->nombre }} {{ $pedido->cliente->persona->apellido }}</strong> &bull; {{ $pedido->detalles->sum('cantidad') }} ítems &bull; Total: <strong>Bs {{ number_format($pedido->total, 2, ',', '.') }}</strong></span>
                            </div>
                        </div>
                        <a href="{{ route('panel.pedidos.show', $pedido) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#008da2] hover:underline shrink-0">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            Ver ficha de pedido
                        </a>
                    </div>
                @else
                    <div class="bg-slate-50/80 p-4 rounded-2xl border border-slate-200/70 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-bold text-[#0e1b2e]">Cliente <span class="text-rose-500">*</span></label>
                            <div class="inline-flex rounded-full border border-slate-200 bg-white p-0.5 text-xs font-semibold">
                                <button type="button" id="tab-cliente-existente" class="px-3 py-1 rounded-full bg-[#008da2] text-white transition-all cursor-pointer">Cliente Registrado</button>
                                <button type="button" id="tab-cliente-nuevo" class="px-3 py-1 rounded-full text-slate-500 hover:text-[#0e1b2e] transition-all cursor-pointer">Cliente Nuevo</button>
                            </div>
                        </div>

                        <!-- Selector de cliente existente -->
                        <div id="contenedor-cliente-existente">
                            <select id="cliente_id" name="cliente_id" required class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none">
                                <option value="">Seleccionar cliente...</option>
                                @foreach ($clientes as $cli)
                                    <option value="{{ $cli->id }}"
                                        data-estado="{{ $cli->estado_crediticio }}"
                                        data-deuda="{{ number_format($cli->saldo_deudor, 2) }}"
                                        data-vencidas="{{ $cli->cuotas_vencidas_count }}"
                                        {{ old('cliente_id') == $cli->id ? 'selected' : '' }}>
                                        {{ $cli->persona->nombre }} {{ $cli->persona->apellido }}
                                        @if ($cli->estado_crediticio === 'MOROSO')
                                            [⚠️ MOROSO - {{ $cli->cuotas_vencidas_count }} cuotas vencidas]
                                        @elseif ($cli->estado_crediticio === 'CON_DEUDA')
                                            [Saldo: Bs {{ number_format($cli->saldo_deudor, 2) }}]
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div id="aviso-cliente-credito" class="hidden mt-2 p-3 rounded-xl border text-xs font-semibold flex items-center gap-2"></div>
                            @error('cliente_id') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Campos de cliente nuevo al vuelo -->
                        <div id="contenedor-cliente-nuevo" class="hidden space-y-3 pt-2 border-t border-slate-200/70">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label for="nuevo_cliente_nombre" class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Nombre <span class="text-rose-500">*</span></label>
                                    <input type="text" id="nuevo_cliente_nombre" name="nuevo_cliente_nombre" value="{{ old('nuevo_cliente_nombre') }}" placeholder="Ej. Carla" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none font-semibold">
                                    @error('nuevo_cliente_nombre') <span class="text-rose-600 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="nuevo_cliente_apellido" class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Apellido</label>
                                    <input type="text" id="nuevo_cliente_apellido" name="nuevo_cliente_apellido" value="{{ old('nuevo_cliente_apellido') }}" placeholder="Ej. Mendoza" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none">
                                </div>
                                <div>
                                    <label for="nuevo_cliente_telefono" class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Celular / WhatsApp <span class="text-rose-500">*</span></label>
                                    <input type="text" id="nuevo_cliente_telefono" name="nuevo_cliente_telefono" value="{{ old('nuevo_cliente_telefono') }}" placeholder="Ej. 71234567" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none font-semibold">
                                    @error('nuevo_cliente_telefono') <span class="text-rose-600 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="forma_pago" class="block text-xs font-bold text-finora-navy mb-1">Forma de Pago <span class="text-rose-500">*</span></label>
                        <select id="forma_pago" name="forma_pago" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                            <option value="CONTADO" {{ old('forma_pago', $preferenciaPago ?? 'CONTADO') === 'CONTADO' ? 'selected' : '' }}>CONTADO (Pago inmediato)</option>
                            <option value="CREDITO" {{ old('forma_pago', $preferenciaPago ?? 'CONTADO') === 'CREDITO' ? 'selected' : '' }}>CRÉDITO (Cuenta por cobrar)</option>
                        </select>
                    </div>
                    <div id="cuotas-container" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="numero_cuotas" class="block text-xs font-bold text-finora-navy mb-1">Número de cuotas</label>
                            <select id="numero_cuotas" name="numero_cuotas" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                                @foreach ([1, 2, 3, 4, 6, 12] as $cuotas)
                                    <option value="{{ $cuotas }}" {{ (int) old('numero_cuotas', 1) === $cuotas ? 'selected' : '' }}>{{ $cuotas }} {{ $cuotas === 1 ? 'cuota' : 'cuotas' }}</option>
                                @endforeach
                            </select>
                            @error('numero_cuotas') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="frecuencia_cuotas" class="block text-xs font-bold text-finora-navy mb-1">Frecuencia</label>
                            <select id="frecuencia_cuotas" name="frecuencia_cuotas" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                                <option value="SEMANAL" {{ old('frecuencia_cuotas', 'MENSUAL') === 'SEMANAL' ? 'selected' : '' }}>Semanal (7 días)</option>
                                <option value="QUINCENAL" {{ old('frecuencia_cuotas', 'MENSUAL') === 'QUINCENAL' ? 'selected' : '' }}>Quincenal (15 días)</option>
                                <option value="MENSUAL" {{ old('frecuencia_cuotas', 'MENSUAL') === 'MENSUAL' ? 'selected' : '' }}>Mensual (mismo día)</option>
                            </select>
                            @error('frecuencia_cuotas') <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div id="metodo-pago-container">
                        <label for="metodo_pago" class="block text-xs font-bold text-finora-navy mb-1">Método de pago <span class="text-rose-500">*</span></label>
                        <select id="metodo_pago" name="metodo_pago" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                            <option value="EFECTIVO" {{ old('metodo_pago', 'EFECTIVO') === 'EFECTIVO' ? 'selected' : '' }}>Efectivo</option>
                            <option value="TRANSFERENCIA" {{ old('metodo_pago') === 'TRANSFERENCIA' ? 'selected' : '' }}>Transferencia bancaria</option>
                            <option value="QR" {{ old('metodo_pago') === 'QR' ? 'selected' : '' }}>Pago QR</option>
                            <option value="TARJETA" {{ old('metodo_pago') === 'TARJETA' ? 'selected' : '' }}>Tarjeta</option>
                            <option value="OTRO" {{ old('metodo_pago') === 'OTRO' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                    <div>
                        <label for="descuento" class="block text-xs font-bold text-finora-navy mb-1">Descuento Global (Bs)</label>
                        <input type="number" step="0.01" min="0" id="descuento" name="descuento" value="{{ old('descuento', '0.00') }}" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-finora-navy focus:bg-white focus:ring-2 focus:ring-finora-blue outline-none">
                    </div>
                </div>

                <div class="border-t border-b border-slate-100 py-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading font-bold text-sm text-finora-navy">Detalle de Ítems Vendidos</h3>
                        @if (! $pedido)
                            <button type="button" id="btn-add-item" class="px-3 py-1.5 bg-blue-50 text-finora-blue hover:bg-blue-100 rounded-xl text-xs font-bold inline-flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-sm">add</span>
                                Agregar Producto
                            </button>
                        @endif
                    </div>

                    <div id="items-container" class="space-y-3">
                        @if ($pedido)
                            @foreach ($pedido->detalles as $idx => $det)
                                <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-slate-50 p-3 rounded-xl border border-slate-200">
                                    @php
                                        $reservadoPedido = (int) ($det->cantidad_reservada ?? 0);
                                        $disponibleLibre = (int) $det->producto->stock_disponible;
                                        $disponibleParaVenta = $disponibleLibre + $reservadoPedido;
                                        $cubrePedido = $disponibleParaVenta >= (int) $det->cantidad;
                                    @endphp
                                    <div class="sm:col-span-6">
                                        <input type="hidden" name="detalles[{{ $idx }}][producto_id]" value="{{ $det->producto_id }}">
                                        <span class="block text-xs font-bold text-finora-navy">{{ $det->producto->codigo }} - {{ $det->producto->nombre }}</span>
                                        @if ($reservadoPedido > 0)
                                            <span class="mt-1 inline-flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs font-semibold {{ $cubrePedido ? 'text-finora-royal-dark dark:text-sky-300' : 'text-amber-700 dark:text-amber-300' }}">
                                                <span>Reservado para este pedido: {{ $reservadoPedido }}</span>
                                                <span class="{{ $disponibleLibre > 0 ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-400 dark:text-slate-500' }}">&bull; Libre adicional: {{ $disponibleLibre }}</span>
                                            </span>
                                        @else
                                            <span class="mt-1 block text-xs font-semibold {{ $cubrePedido ? 'text-emerald-700 dark:text-emerald-300' : 'text-red-700 dark:text-red-300' }}">Stock disponible: {{ $disponibleLibre }}</span>
                                        @endif
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="block text-[10px] font-bold text-finora-subtle mb-1">Cantidad</label>
                                        <input type="number" min="1" name="detalles[{{ $idx }}][cantidad]" value="{{ $det->cantidad }}" required class="w-full bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-finora-navy outline-none">
                                    </div>
                                    <div class="sm:col-span-3">
                                         <label class="block text-[10px] font-bold text-finora-subtle mb-1">Precio Unitario (Bs)</label>
                                        <input type="number" step="0.01" min="0" name="detalles[{{ $idx }}][precio_unitario]" value="{{ $det->precio_acordado }}" required class="w-full bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-finora-navy outline-none">
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-start bg-slate-50/70 p-3.5 rounded-2xl border border-slate-200/70">
                                <div class="sm:col-span-6">
                                    <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Producto <span class="text-rose-500">*</span></label>
                                    <select name="detalles[0][producto_id]" required class="product-select w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                                        <option value="">Seleccionar producto...</option>
                                        @foreach ($productos as $prod)
                                            <option value="{{ $prod->id }}" data-precio="{{ $prod->precio_venta_actual }}" data-stock="{{ $prod->stock_disponible }}">{{ $prod->codigo }} - {{ $prod->nombre }} (Bs {{ number_format($prod->precio_venta_actual, 2, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                    <span class="stock-hint hidden mt-1 text-[11px] font-semibold whitespace-nowrap"></span>
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Cantidad <span class="text-rose-500">*</span></label>
                                    <input type="number" min="1" name="detalles[0][cantidad]" value="1" required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Precio Unitario (Bs) <span class="text-rose-500">*</span></label>
                                    <input type="number" step="0.01" min="0" name="detalles[0][precio_unitario]" value="0.00" required class="precio-unitario-input w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0e1b2e] outline-none">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Alerta interactiva de validación (2.9) -->
                <div id="form-validation-alert" class="hidden rounded-xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <span class="material-symbols-outlined text-amber-600 text-sm">warning</span>
                        <span>Por favor completa los siguientes campos obligatorios antes de continuar:</span>
                    </div>
                    <ul id="missing-fields-list" class="list-disc list-inside space-y-0.5 text-amber-800"></ul>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                    <a href="{{ $pedido ? route('panel.pedidos.show', $pedido) : route('panel.ventas.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-bounce px-6 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-heading font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Guardar Venta
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.panel-footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            const alertBox = document.getElementById('form-validation-alert');
            const list = document.getElementById('missing-fields-list');
            const formaPago = document.getElementById('forma_pago');
            const cuotasContainer = document.getElementById('cuotas-container');
            const cuotasInput = document.getElementById('numero_cuotas');
            const metodoPagoContainer = document.getElementById('metodo-pago-container');
            const metodoPago = document.getElementById('metodo_pago');

            function toggleCuotas() {
                const esCredito = formaPago?.value === 'CREDITO';
                cuotasContainer?.classList.toggle('hidden', ! esCredito);
                metodoPagoContainer?.classList.toggle('hidden', esCredito);
                if (cuotasInput) {
                    if (esCredito) {
                        cuotasInput.setAttribute('required', 'required');
                        cuotasInput.required = true;
                    } else {
                        cuotasInput.removeAttribute('required');
                        cuotasInput.required = false;
                    }
                }
                if (metodoPago) {
                    if (!esCredito) {
                        metodoPago.setAttribute('required', 'required');
                        metodoPago.required = true;
                        if (!metodoPago.value) metodoPago.value = 'EFECTIVO';
                    } else {
                        metodoPago.removeAttribute('required');
                        metodoPago.required = false;
                        metodoPago.value = '';
                    }
                }
            }

            formaPago?.addEventListener('change', toggleCuotas);
            toggleCuotas();

            // Auto-asignación de precio unitario (3.1)
            function attachAutoPriceListener(row) {
                 const select = row.querySelector('.product-select');
                 const inputPrecio = row.querySelector('.precio-unitario-input');
                 const stockHint = row.querySelector('.stock-hint');
                 if (select && inputPrecio) {
                     select.addEventListener('change', () => {
                         const opt = select.options[select.selectedIndex];
                         const precio = opt ? opt.dataset.precio : 0;
                        if (precio) {
                             inputPrecio.value = parseFloat(precio).toFixed(2);
                         }
                         if (stockHint) {
                             const stock = Number(opt?.dataset.stock || 0);
                             if (opt && opt.value) {
                                 stockHint.textContent = `Stock disponible: ${stock}`;
                                 stockHint.classList.remove('hidden');
                                 stockHint.classList.add('block');
                             } else {
                                 stockHint.textContent = '';
                                 stockHint.classList.add('hidden');
                                 stockHint.classList.remove('block');
                             }
                             stockHint.classList.toggle('text-emerald-700', stock > 0);
                             stockHint.classList.toggle('text-red-700', stock <= 0);
                         }
                     });
                 }
            }

            const container = document.getElementById('items-container');
            if (container) {
                container.querySelectorAll('.item-row').forEach(row => attachAutoPriceListener(row));
            }

            @if (! $pedido)
                let itemIdx = 1;
                const btnAdd = document.getElementById('btn-add-item');
                 const productsOptions = `@foreach ($productos as $prod)<option value="{{ $prod->id }}" data-precio="{{ $prod->precio_venta_actual }}" data-stock="{{ $prod->stock_disponible }}">{{ $prod->codigo }} - {{ $prod->nombre }} (Bs {{ number_format($prod->precio_venta_actual, 2, ',', '.') }})</option>@endforeach`;

                if (btnAdd) {
                    btnAdd.addEventListener('click', () => {
                        const div = document.createElement('div');
                        div.className = 'item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-start bg-slate-50/70 p-3.5 rounded-2xl border border-slate-200/70 relative';
                        div.innerHTML = `
                            <div class="sm:col-span-5">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Producto <span class="text-rose-500">*</span></label>
                                <select name="detalles[${itemIdx}][producto_id]" required class="product-select w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                                    <option value="">Seleccionar producto...</option>
                                    ${productsOptions}
                                </select>
                                <span class="stock-hint hidden mt-1 text-[11px] font-semibold whitespace-nowrap"></span>
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Cantidad <span class="text-rose-500">*</span></label>
                                <input type="number" min="1" name="detalles[${itemIdx}][cantidad]" value="1" required class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Precio Unitario (Bs) <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.01" min="0" name="detalles[${itemIdx}][precio_unitario]" value="0.00" required class="precio-unitario-input w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0e1b2e] outline-none">
                            </div>
                            <div class="sm:col-span-1 text-right pt-6">
                                <button type="button" class="btn-remove-row text-rose-500 hover:text-rose-700 p-1 cursor-pointer" title="Eliminar fila">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                            </div>
                        `;
                        container.appendChild(div);
                        attachAutoPriceListener(div);
                        itemIdx++;

                        div.querySelector('.btn-remove-row').addEventListener('click', () => {
                            div.remove();
                        });
                    });
                }
            @endif

            // Alternar entre cliente existente y registro rápido de cliente (estilo pestañas)
            const tabExistente = document.getElementById('tab-cliente-existente');
            const tabNuevo = document.getElementById('tab-cliente-nuevo');
            const contClienteExistente = document.getElementById('contenedor-cliente-existente');
            const contClienteNuevo = document.getElementById('contenedor-cliente-nuevo');
            const inputNuevoNombre = document.getElementById('nuevo_cliente_nombre');
            const inputNuevoTelefono = document.getElementById('nuevo_cliente_telefono');

            // Alerta de crédito de cliente
            const selectCliente = document.getElementById('cliente_id');
            const avisoCredito = document.getElementById('aviso-cliente-credito');

            if (tabExistente && tabNuevo && contClienteExistente && contClienteNuevo) {
                const activeTabCls = 'px-3 py-1 rounded-full bg-[#008da2] text-white transition-all cursor-pointer';
                const idleTabCls = 'px-3 py-1 rounded-full text-slate-500 hover:text-[#0e1b2e] transition-all cursor-pointer';

                tabExistente.addEventListener('click', () => {
                    tabExistente.className = activeTabCls;
                    tabNuevo.className = idleTabCls;
                    contClienteExistente.classList.remove('hidden');
                    contClienteNuevo.classList.add('hidden');
                    if (selectCliente) selectCliente.setAttribute('required', 'required');
                    if (inputNuevoNombre) {
                        inputNuevoNombre.removeAttribute('required');
                        inputNuevoNombre.value = '';
                    }
                    if (inputNuevoTelefono) {
                        inputNuevoTelefono.removeAttribute('required');
                        inputNuevoTelefono.value = '';
                    }
                });

                tabNuevo.addEventListener('click', () => {
                    tabNuevo.className = activeTabCls;
                    tabExistente.className = idleTabCls;
                    contClienteNuevo.classList.remove('hidden');
                    contClienteExistente.classList.add('hidden');
                    if (selectCliente) {
                        selectCliente.removeAttribute('required');
                        selectCliente.value = '';
                        if (avisoCredito) {
                            avisoCredito.className = 'hidden';
                            avisoCredito.innerHTML = '';
                        }
                    }
                    if (inputNuevoNombre) inputNuevoNombre.setAttribute('required', 'required');
                    if (inputNuevoTelefono) inputNuevoTelefono.setAttribute('required', 'required');
                    inputNuevoNombre?.focus();
                });
            }
            if (selectCliente && avisoCredito) {
                const actualizarAvisoCredito = () => {
                    const selected = selectCliente.selectedOptions[0];
                    if (!selected || !selected.value) {
                        avisoCredito.className = 'hidden';
                        avisoCredito.innerHTML = '';
                        return;
                    }
                    const estado = selected.getAttribute('data-estado');
                    const deuda = selected.getAttribute('data-deuda');
                    const vencidas = parseInt(selected.getAttribute('data-vencidas') || '0', 10);

                    if (estado === 'MOROSO') {
                        avisoCredito.className = 'mt-2 p-3 rounded-xl border border-red-300 bg-red-50 text-red-800 text-xs font-semibold flex items-center gap-2';
                        avisoCredito.innerHTML = `<span class="material-symbols-outlined text-red-600 text-base">warning</span> <span><strong>Atención:</strong> Este cliente tiene <strong>${vencidas} cuota(s) vencida(s)</strong> por cobrar (Deuda: Bs ${deuda}). Se recomienda cobrar al contado.</span>`;
                    } else if (estado === 'CON_DEUDA') {
                        avisoCredito.className = 'mt-2 p-3 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 text-xs font-semibold flex items-center gap-2';
                        avisoCredito.innerHTML = `<span class="material-symbols-outlined text-amber-600 text-base">info</span> <span>Este cliente mantiene un saldo pendiente de <strong>Bs ${deuda}</strong> en cuotas no vencidas.</span>`;
                    } else {
                        avisoCredito.className = 'mt-2 p-2.5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-medium flex items-center gap-2';
                        avisoCredito.innerHTML = `<span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span> <span>Cliente con historial al día, sin deudas pendientes.</span>`;
                    }
                };
                selectCliente.addEventListener('change', actualizarAvisoCredito);
                actualizarAvisoCredito();
            }

            // Validación interactiva de campos requeridos (2.9)
            if (form && alertBox && list) {
                form.addEventListener('submit', (e) => {
                    const requiredInputs = form.querySelectorAll('[required]');
                    const missing = [];

                    requiredInputs.forEach(input => {
                        // Ignorar campos ocultos o que estén dentro de contenedores ocultos
                        if (input.type === 'hidden' || input.offsetParent === null || input.closest('.hidden')) {
                            return;
                        }

                        const val = input.value ? input.value.trim() : '';
                        if (!val) {
                            const label = form.querySelector(`label[for="${input.id}"]`) || input.closest('div')?.querySelector('label');
                            const fieldName = label ? label.textContent.replace('*', '').trim() : (input.name || 'Campo');
                            missing.push(fieldName);
                            input.classList.add('ring-2', 'ring-amber-500', 'border-amber-500');
                        } else {
                            input.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');
                        }
                    });

                    if (missing.length > 0) {
                        e.preventDefault();
                        list.innerHTML = '';
                        missing.forEach(name => {
                            const li = document.createElement('li');
                            li.textContent = name;
                            list.appendChild(li);
                        });
                        alertBox.classList.remove('hidden');
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        alertBox.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
