<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Crear Compra</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Nueva Compra</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Nueva Compra</h1>
                <p class="text-xs text-slate-500 mt-0.5">Selecciona el proveedor, agrega los productos y registra tu orden.</p>
            </div>
            <a href="{{ route('panel.compras.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        <form action="{{ route('panel.compras.store') }}" method="POST" class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-soft space-y-6">
            @csrf

            <!-- 1. Proveedor y Forma de Pago -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="proveedor_id" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Proveedor <span class="text-rose-500">*</span></label>
                    <select id="proveedor_id" name="proveedor_id" required class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                        <option value="">Seleccionar proveedor...</option>
                        @foreach ($proveedores as $prov)
                            <option value="{{ $prov->id }}" {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>{{ $prov->nombre }}</option>
                        @endforeach
                    </select>
                    @error('proveedor_id') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="forma_pago" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Forma de pago <span class="text-rose-500">*</span></label>
                    <select id="forma_pago" name="forma_pago" required class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                        <option value="CREDITO" {{ old('forma_pago', 'CREDITO') === 'CREDITO' ? 'selected' : '' }}>Crédito con proveedor (21 días)</option>
                        <option value="CONTADO" {{ old('forma_pago') === 'CONTADO' ? 'selected' : '' }}>Al contado (pago inmediato)</option>
                    </select>
                    @error('forma_pago') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Origen de Fondos (visible si es Al Contado) -->
            <div id="contenedor-origen-fondos" class="{{ old('forma_pago', 'CREDITO') === 'CONTADO' ? '' : 'hidden' }} bg-slate-50/80 border border-slate-200/80 rounded-2xl p-4 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <label for="metodo_pago" class="block text-xs font-bold text-[#0e1b2e]">Cuenta de pago <span class="text-rose-500">*</span></label>
                    <div class="flex items-center gap-3 text-[11px] text-slate-500">
                        <span>Caja: <strong class="text-[#0e1b2e]">Bs {{ number_format($saldoCaja, 2) }}</strong></span>
                        <span>&middot;</span>
                        <span>Bancos: <strong class="text-[#0e1b2e]">Bs {{ number_format($saldoBancos, 2) }}</strong></span>
                    </div>
                </div>
                <select id="metodo_pago" name="metodo_pago" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none">
                    <option value="EFECTIVO" data-saldo="{{ $saldoCaja }}" {{ old('metodo_pago') === 'EFECTIVO' ? 'selected' : '' }}>Efectivo / Caja (Bs {{ number_format($saldoCaja, 2) }})</option>
                    <option value="TRANSFERENCIA" data-saldo="{{ $saldoBancos }}" {{ old('metodo_pago') === 'TRANSFERENCIA' ? 'selected' : '' }}>Banco / Transferencia / QR (Bs {{ number_format($saldoBancos, 2) }})</option>
                </select>

                <div id="alerta-fondos-insuficientes" class="hidden rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                    <p class="font-bold">Saldo insuficiente en la cuenta elegida</p>
                    <p class="text-[11px] mt-0.5">El total supera el saldo disponible. Si compras a plazo, cambia a <strong>Crédito con proveedor</strong>.</p>
                </div>
            </div>

            <!-- 2. Productos de la Compra -->
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-slate-400">Productos</h2>
                    <button type="button" id="btn-add-item" class="px-3.5 py-1.5 bg-cyan-50 text-[#008da2] hover:bg-cyan-100 rounded-full text-xs font-bold inline-flex items-center gap-1 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">add</span>
                        <span>Agregar producto</span>
                    </button>
                </div>

                <div id="items-container" class="space-y-3">
                    <p class="text-[11px] text-slate-500"><strong>Pagado c/u:</strong> lo que pagas al proveedor (no el precio de venta).</p>
                    <div class="item-row bg-slate-50/70 p-4 rounded-2xl border border-slate-200/70 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold text-slate-400">Ítem #1</span>
                            <button type="button" class="btn-toggle-nuevo-prod text-[11px] font-bold text-[#008da2] hover:underline cursor-pointer">
                                + Producto no registrado
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-5 campo-prod-existente">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Producto <span class="text-rose-500">*</span></label>
                                <select name="detalles[0][producto_id]" required class="select-prod w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none">
                                    <option value="">Seleccionar producto...</option>
                                    @foreach ($productos as $prod)
                                        <option value="{{ $prod->id }}" data-costo="{{ number_format((float) $prod->costo_promedio, 2, '.', '') }}">{{ $prod->codigo }} - {{ $prod->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-5 campo-prod-nuevo hidden space-y-1">
                                <label class="block text-[11px] font-bold text-[#0e1b2e]">Producto nuevo <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-2 gap-1.5">
                                    <input type="text" name="detalles[0][nuevo_producto_nombre]" placeholder="Nombre" class="input-nombre-nuevo w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-[#0e1b2e] outline-none">
                                    <input type="text" name="detalles[0][nuevo_producto_codigo]" placeholder="Código" class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-[#0e1b2e] outline-none">
                                </div>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Cantidad <span class="text-rose-500">*</span></label>
                                <input type="number" min="1" name="detalles[0][cantidad]" value="1" required class="input-cantidad w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1"title="Lo que pagas al proveedor por unidad (no el precio de venta)">Pagado c/u <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.01" min="0" name="detalles[0][costo_unitario]" value="0.00" required class="input-costo-bob w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0e1b2e] outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Ciclo</label>
                                <input type="text" name="detalles[0][ciclo_natura]" placeholder="Ej. 16" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <span class="block text-[10px] font-semibold text-slate-400">Subtotal</span>
                                <span class="item-subtotal text-xs font-extrabold text-[#0e1b2e]">Bs 0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Observaciones (colapsable) -->
            <details class="pt-3 border-t border-slate-100">
                <summary class="list-none cursor-pointer text-xs font-bold text-slate-500 hover:text-[#0e1b2e] inline-flex items-center gap-1.5 select-none">
                    <span class="material-symbols-outlined text-[16px] text-[#008da2]">notes</span>
                    <span>Agregar nota u observación</span>
                </summary>
                <div class="pt-3">
                    <textarea id="observaciones" name="observaciones" rows="2" class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none" placeholder="Instrucciones de entrega, N° de factura o pedido...">{{ old('observaciones') }}</textarea>
                </div>
            </details>

            <!-- Alerta interactiva de validación -->
            <div id="form-validation-alert" class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900">
                <p class="font-bold mb-1">Completa los campos obligatorios:</p>
                <ul id="missing-fields-list" class="list-disc list-inside space-y-0.5 text-amber-800"></ul>
            </div>

            <!-- Total y Acciones -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total estimado</span>
                    <span id="compra-total-live" class="font-heading text-xl font-black text-[#0e1b2e]">Bs 0.00</span>
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <a href="{{ route('panel.compras.index') }}" class="px-4 py-2.5 rounded-full text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-bounce px-6 py-2.5 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-heading font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Guardar Compra
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let itemIdx = 1;
            const container = document.getElementById('items-container');
            const btnAdd = document.getElementById('btn-add-item');
            const form = document.querySelector('form');
            const alertBox = document.getElementById('form-validation-alert');
            const list = document.getElementById('missing-fields-list');
            const totalLiveEl = document.getElementById('compra-total-live');

            const productsOptions = `@foreach ($productos as $prod)<option value="{{ $prod->id }}" data-costo="{{ number_format((float) $prod->costo_promedio, 2, '.', '') }}">{{ $prod->codigo }} - {{ $prod->nombre }}</option>@endforeach`;

            function attachRowToggle(row) {
                const btnToggle = row.querySelector('.btn-toggle-nuevo-prod');
                const campoExistente = row.querySelector('.campo-prod-existente');
                const campoNuevo = row.querySelector('.campo-prod-nuevo');
                const selectProd = row.querySelector('.select-prod');
                const inputNombreNuevo = row.querySelector('.input-nombre-nuevo');

                if (selectProd) {
                    selectProd.addEventListener('change', () => {
                        const opt = selectProd.selectedOptions[0];
                        const costoInput = row.querySelector('.input-costo-bob');
                        if (!opt || !costoInput) return;
                        const costoSugerido = parseFloat(opt.dataset.costo || '0');
                        if (costoSugerido > 0) {
                            costoInput.value = costoSugerido.toFixed(2);
                            verificarLiquidez();
                        }
                    });
                }

                if (btnToggle && campoExistente && campoNuevo) {
                    btnToggle.addEventListener('click', () => {
                        const esNuevo = campoNuevo.classList.contains('hidden');
                        if (esNuevo) {
                            campoNuevo.classList.remove('hidden');
                            campoExistente.classList.add('hidden');
                            selectProd.removeAttribute('required');
                            selectProd.value = '';
                            inputNombreNuevo.setAttribute('required', 'required');
                            btnToggle.textContent = 'Elegir del catálogo';
                        } else {
                            campoNuevo.classList.add('hidden');
                            campoExistente.classList.remove('hidden');
                            selectProd.setAttribute('required', 'required');
                            inputNombreNuevo.removeAttribute('required');
                            inputNombreNuevo.value = '';
                            btnToggle.textContent = '+ Producto no registrado';
                        }
                    });
                }
            }

            container.querySelectorAll('.item-row').forEach(row => attachRowToggle(row));

            const formaPagoSelect = document.getElementById('forma_pago');
            const contenedorOrigen = document.getElementById('contenedor-origen-fondos');
            const metodoPagoSelect = document.getElementById('metodo_pago');
            const alertaFondos = document.getElementById('alerta-fondos-insuficientes');

            function verificarLiquidez() {
                let totalCompra = 0;
                container.querySelectorAll('.item-row').forEach(row => {
                    const cant = parseFloat(row.querySelector('.input-cantidad')?.value) || 0;
                    const costo = parseFloat(row.querySelector('.input-costo-bob')?.value) || 0;
                    const sub = cant * costo;
                    totalCompra += sub;
                    const subEl = row.querySelector('.item-subtotal');
                    if (subEl) subEl.textContent = `Bs ${sub.toFixed(2)}`;
                });

                if (totalLiveEl) totalLiveEl.textContent = `Bs ${totalCompra.toFixed(2)}`;

                if (!formaPagoSelect) return;
                const esContado = formaPagoSelect.value === 'CONTADO';
                if (contenedorOrigen) {
                    if (esContado) {
                        contenedorOrigen.classList.remove('hidden');
                    } else {
                        contenedorOrigen.classList.add('hidden');
                        if (alertaFondos) alertaFondos.classList.add('hidden');
                        return;
                    }
                }

                if (esContado && metodoPagoSelect && alertaFondos) {
                    const opt = metodoPagoSelect.selectedOptions[0];
                    const saldoDisponible = opt ? parseFloat(opt.dataset.saldo || 0) : 0;
                    if (totalCompra > saldoDisponible && totalCompra > 0) {
                        alertaFondos.classList.remove('hidden');
                    } else {
                        alertaFondos.classList.add('hidden');
                    }
                }
            }

            if (formaPagoSelect) formaPagoSelect.addEventListener('change', verificarLiquidez);
            if (metodoPagoSelect) metodoPagoSelect.addEventListener('change', verificarLiquidez);
            container.addEventListener('input', verificarLiquidez);
            verificarLiquidez();

            btnAdd.addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'item-row bg-slate-50/70 p-4 rounded-2xl border border-slate-200/70 space-y-2.5';
                div.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-slate-400">Ítem #${itemIdx + 1}</span>
                        <div class="flex items-center gap-3">
                            <button type="button" class="btn-toggle-nuevo-prod text-[11px] font-bold text-[#008da2] hover:underline cursor-pointer">
                                + Producto no registrado
                            </button>
                            <button type="button" class="btn-remove-row text-rose-500 hover:text-rose-700 p-0.5 cursor-pointer" title="Eliminar fila">
                                <span class="material-symbols-outlined text-base">delete</span>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <div class="sm:col-span-5 campo-prod-existente">
                            <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Producto <span class="text-rose-500">*</span></label>
                            <select name="detalles[${itemIdx}][producto_id]" required class="select-prod w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] focus:ring-2 focus:ring-[#008da2] outline-none">
                                <option value="">Seleccionar producto...</option>
                                ${productsOptions}
                            </select>
                        </div>
                        <div class="sm:col-span-5 campo-prod-nuevo hidden space-y-1">
                            <label class="block text-[11px] font-bold text-[#0e1b2e]">Producto nuevo <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-2 gap-1.5">
                                <input type="text" name="detalles[${itemIdx}][nuevo_producto_nombre]" placeholder="Nombre" class="input-nombre-nuevo w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-[#0e1b2e] outline-none">
                                <input type="text" name="detalles[${itemIdx}][nuevo_producto_codigo]" placeholder="Código" class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-[#0e1b2e] outline-none">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Cantidad <span class="text-rose-500">*</span></label>
                            <input type="number" min="1" name="detalles[${itemIdx}][cantidad]" value="1" required class="input-cantidad w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1"title="Lo que pagas al proveedor por unidad (no el precio de venta)">Pagado c/u <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="0" name="detalles[${itemIdx}][costo_unitario]" value="0.00" required class="input-costo-bob w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0e1b2e] outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-[#0e1b2e] mb-1">Ciclo</label>
                            <input type="text" name="detalles[${itemIdx}][ciclo_natura]" placeholder="Ej. 16" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-[#0e1b2e] outline-none">
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <span class="block text-[10px] font-semibold text-slate-400">Subtotal</span>
                            <span class="item-subtotal text-xs font-extrabold text-[#0e1b2e]">Bs 0.00</span>
                        </div>
                    </div>
                `;
                container.appendChild(div);
                attachRowToggle(div);
                itemIdx++;

                div.querySelector('.btn-remove-row').addEventListener('click', () => {
                    div.remove();
                    verificarLiquidez();
                });
            });

            // Validación interactiva de campos vacíos (2.9)
            form.addEventListener('submit', (e) => {
                const requiredInputs = form.querySelectorAll('[required]');
                const missing = [];

                requiredInputs.forEach(input => {
                    if (input.closest('.hidden')) return;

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
        });
    </script>
</body>
</html>
