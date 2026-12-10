<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Crear Producto</title>

    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased selection:bg-finora-cyan selection:text-finora-navy flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.productos.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Nuevo Producto</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Nuevo Producto</h1>
                <p class="text-xs text-slate-500 mt-0.5">Completa los datos básicos para publicarlo en tu catálogo.</p>
            </div>
            <a href="{{ route('panel.productos.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4">
                <p class="text-xs font-bold text-rose-700 mb-1">Revisa los siguientes campos:</p>
                <ul class="list-disc list-inside text-xs text-rose-600 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('panel.productos.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-soft space-y-6">
            @csrf

            <!-- 1. Datos Esenciales -->
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="codigo" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Código *</label>
                        <input type="text" id="codigo" name="codigo" value="{{ old('codigo') }}" required placeholder="NAT-001"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] focus:border-transparent outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nombre" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Nombre del producto *</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej. Ilía Clásico 50ml"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] focus:border-transparent outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="categoria_id" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Categoría *</label>
                        <select id="categoria_id" name="categoria_id" required
                                class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                            <option value="">Seleccionar...</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="proveedor_id" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Proveedor *</label>
                        <select id="proveedor_id" name="proveedor_id" required
                                class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                            <option value="">Seleccionar...</option>
                            @foreach ($proveedores as $prov)
                                @php
                                    $isSelected = old('proveedor_id') ? (old('proveedor_id') == $prov->id) : (stripos($prov->nombre, 'natura') !== false);
                                @endphp
                                <option value="{{ $prov->id }}" {{ $isSelected ? 'selected' : '' }}>{{ $prov->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                    <div>
                        <label for="precio_venta_actual" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Precio de venta (Bs) *</label>
                        <input type="number" step="0.01" min="0" id="precio_venta_actual" name="precio_venta_actual" value="{{ old('precio_venta_actual') }}" required placeholder="0.00"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-extrabold text-[#008da2] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                    </div>

                    <div>
                        <label for="imagen" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Imagen</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*"
                               class="w-full text-xs text-slate-500 file:mr-2.5 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-cyan-50 file:text-[#008da2] hover:file:bg-cyan-100 cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- 2. Opciones adicionales (colapsadas por defecto para mantener la vista limpia) -->
            @php
                $abrirOpcionales = old('descripcion') || old('marca_linea') || old('imagen_url') || old('en_oferta') || old('ciclo_natura_inicial') || ((int) old('stock_inicial', 0) > 0) || ((float) old('costo_inicial', 0) > 0);
            @endphp
            <details class="group pt-4 border-t border-slate-100" {{ $abrirOpcionales ? 'open' : '' }}>
                <summary class="list-none flex items-center justify-between cursor-pointer select-none text-xs font-bold text-slate-500 hover:text-[#0e1b2e] transition-colors">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-[#00a3bd]">tune</span>
                        <span>Opciones adicionales (descripción, stock inicial, oferta, URL)</span>
                    </span>
                    <span class="material-symbols-outlined text-[18px] transition-transform group-open:rotate-180">expand_more</span>
                </summary>

                <div class="pt-5 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="marca_linea" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Línea / Marca</label>
                            <input type="text" id="marca_linea" name="marca_linea" value="{{ old('marca_linea') }}" placeholder="Ej. Ekos, Tododia..."
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                        <div>
                            <label for="imagen_url" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">URL de imagen externa</label>
                            <input type="url" id="imagen_url" name="imagen_url" value="{{ old('imagen_url') }}" placeholder="https://..."
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="descripcion" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="2" placeholder="Detalles breves del producto..."
                                  class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="costo_inicial" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Costo unitario inicial (Bs)</label>
                            <input type="number" step="0.01" min="0" id="costo_inicial" name="costo_inicial" value="{{ old('costo_inicial', 0) }}" placeholder="0.00"
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                        <div>
                            <label for="stock_inicial" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Stock inicial (unidades)</label>
                            <input type="number" min="0" id="stock_inicial" name="stock_inicial" value="{{ old('stock_inicial', 0) }}" placeholder="0"
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                    </div>

                    <div id="campos-lote-inicial" class="{{ (int) old('stock_inicial', 0) > 0 ? 'opacity-100' : 'hidden opacity-0' }} transition-opacity duration-200 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="codigo_lote_inicial" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Código de lote</label>
                            <input type="text" id="codigo_lote_inicial" name="codigo_lote_inicial" value="{{ old('codigo_lote_inicial') }}" placeholder="Automático si lo omites"
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                        <div>
                            <label for="ciclo_natura_inicial" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Ciclo Natura</label>
                            <input type="text" id="ciclo_natura_inicial" name="ciclo_natura_inicial" value="{{ old('ciclo_natura_inicial') }}" placeholder="Ej. 16"
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                        <div>
                            <label for="fecha_vencimiento_inicial" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Vencimiento</label>
                            <input type="date" id="fecha_vencimiento_inicial" name="fecha_vencimiento_inicial" value="{{ old('fecha_vencimiento_inicial') }}"
                                   class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#00c1de] outline-none">
                        </div>
                    </div>

                    <!-- Oferta -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label for="en_oferta" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <span class="relative inline-flex items-center shrink-0">
                                    <input type="checkbox" id="en_oferta" name="en_oferta" value="1" {{ old('en_oferta') ? 'checked' : '' }} class="peer sr-only">
                                    <span class="w-9 h-5 rounded-full bg-slate-200 peer-checked:bg-amber-500 transition-colors duration-200"></span>
                                    <span class="absolute left-0.5 w-4 h-4 rounded-full bg-white shadow-xs transition-transform duration-200 peer-checked:translate-x-4"></span>
                                </span>
                                <span class="text-xs font-bold text-[#0e1b2e]">Poner en oferta</span>
                            </label>
                            <span id="badge-oferta-live" class="hidden px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">
                                <span id="texto-oferta-live">Ahorro: Bs 0.00 (0% OFF)</span>
                            </span>
                        </div>

                        <div id="panel-oferta-campos" class="{{ old('en_oferta') ? '' : 'hidden' }} space-y-3 bg-amber-50/40 border border-amber-200/70 rounded-2xl p-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="precio_oferta" class="block text-xs font-bold text-[#0e1b2e] mb-1.5">Precio oferta (Bs) <span class="text-[10px] font-normal text-slate-500">(regular: <span id="ref-precio-regular">Bs 0.00</span>)</span></label>
                                    <input type="number" step="0.01" min="0" id="precio_oferta" name="precio_oferta" value="{{ old('precio_oferta') }}" placeholder="0.00"
                                           class="w-full bg-white border border-amber-200 rounded-xl px-3.5 py-2 text-xs font-bold text-amber-700 focus:ring-2 focus:ring-amber-500 outline-none">
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @foreach ([10, 15, 20, 25, 30] as $pct)
                                        <button type="button" class="btn-descuento px-2.5 py-1.5 rounded-lg border border-amber-200 bg-white hover:bg-amber-500 hover:text-white text-[11px] font-bold text-amber-800 transition-colors cursor-pointer" data-descuento="{{ $pct }}">-{{ $pct }}%</button>
                                    @endforeach
                                </div>
                            </div>
                            <div id="resumen-visual-oferta" class="hidden text-xs flex items-center justify-between pt-2 border-t border-amber-200/60">
                                <span class="text-slate-500">Vista previa:</span>
                                <div class="flex items-center gap-2">
                                    <span id="preview-precio-tachado" class="text-xs text-slate-400 line-through">Bs 0.00</span>
                                    <span id="preview-precio-oferta" class="text-sm font-black text-amber-600">Bs 0.00</span>
                                    <span id="preview-badge-descuento" class="px-2 py-0.5 rounded-md bg-amber-500 text-white font-bold text-[10px]">-0%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="badge-ganancia-live" class="hidden text-[11px] font-bold text-emerald-700">
                        <span id="texto-ganancia-live">Precio de venta: Bs 0.00</span>
                    </div>
                </div>
            </details>

            <!-- Alerta interactiva de campos vacíos -->
            <div id="form-validation-alert" class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900">
                <p class="font-bold mb-1">Completa los campos obligatorios:</p>
                <ul id="missing-fields-list" class="list-disc list-inside space-y-0.5 text-amber-800"></ul>
            </div>

            <!-- Pie de Formulario: Visibilidad + Botones -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-5">
                    <label for="publicado" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <span class="relative inline-flex items-center shrink-0">
                            <input type="checkbox" id="publicado" name="publicado" value="1" {{ old('publicado', '1') ? 'checked' : '' }} class="peer sr-only">
                            <span class="w-9 h-5 rounded-full bg-slate-200 peer-checked:bg-[#00c1de] transition-colors duration-200"></span>
                            <span class="absolute left-0.5 w-4 h-4 rounded-full bg-white shadow-xs transition-transform duration-200 peer-checked:translate-x-4"></span>
                        </span>
                        <span class="text-xs font-semibold text-[#0e1b2e]">Visible en web</span>
                    </label>
                    <label for="activo" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <span class="relative inline-flex items-center shrink-0">
                            <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', '1') ? 'checked' : '' }} class="peer sr-only">
                            <span class="w-9 h-5 rounded-full bg-slate-200 peer-checked:bg-emerald-500 transition-colors duration-200"></span>
                            <span class="absolute left-0.5 w-4 h-4 rounded-full bg-white shadow-xs transition-transform duration-200 peer-checked:translate-x-4"></span>
                        </span>
                        <span class="text-xs font-semibold text-[#0e1b2e]">Activo</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <a href="{{ route('panel.productos.index') }}" class="px-4 py-2.5 rounded-full text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-bounce px-6 py-2.5 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white font-heading font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Guardar Producto
                    </button>
                </div>
            </div>
        </form>
    </main>

    @include('partials.panel-footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Indicador de precio y margen en vivo
            const inputPrecio = document.getElementById('precio_venta_actual');
            const inputCosto = document.getElementById('costo_inicial');
            const textoGanancia = document.getElementById('texto-ganancia-live');

            function actualizarBadgeGanancia() {
                const precio = parseFloat(inputPrecio?.value) || 0;
                const costo = parseFloat(inputCosto?.value) || 0;
                if (precio > 0 && costo > 0) {
                    const ganancia = precio - costo;
                    const pctDesc = Math.round(((precio - costo) / precio) * 100);
                    textoGanancia.textContent = `Ganancia: Bs ${ganancia.toFixed(2)} (${pctDesc}%)`;
                } else if (precio > 0) {
                    textoGanancia.textContent = `Precio de venta: Bs ${precio.toFixed(2)}`;
                } else {
                    textoGanancia.textContent = 'Precio de venta: Bs 0.00';
                }
            }

            inputCosto?.addEventListener('input', actualizarBadgeGanancia);

            const inputStockInicial = document.getElementById('stock_inicial');
            const camposLoteInicial = document.getElementById('campos-lote-inicial');
            function toggleCamposLoteInicial() {
                if (!camposLoteInicial || !inputStockInicial) return;
                const cantidad = parseInt(inputStockInicial.value || '0', 10);
                if (cantidad > 0) {
                    camposLoteInicial.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        camposLoteInicial.classList.remove('opacity-0');
                        camposLoteInicial.classList.add('opacity-100');
                    });
                } else {
                    camposLoteInicial.classList.remove('opacity-100');
                    camposLoteInicial.classList.add('opacity-0');
                    setTimeout(() => {
                        if ((parseInt(inputStockInicial.value || '0', 10)) <= 0) {
                            camposLoteInicial.classList.add('hidden');
                        }
                    }, 200);
                }
            }
            inputStockInicial?.addEventListener('input', toggleCamposLoteInicial);
            inputPrecio?.addEventListener('input', () => {
                actualizarBadgeGanancia();
                actualizarOfertaLive();
            });
            actualizarBadgeGanancia();

            // Lógica de Oferta / Rebaja (Estilo Marketplace)
            const checkOferta = document.getElementById('en_oferta');
            const panelOferta = document.getElementById('panel-oferta-campos');
            const inputPrecioOferta = document.getElementById('precio_oferta');
            const badgeOfertaLive = document.getElementById('badge-oferta-live');
            const textoOfertaLive = document.getElementById('texto-oferta-live');
            const refPrecioRegular = document.getElementById('ref-precio-regular');
            const resumenOferta = document.getElementById('resumen-visual-oferta');
            const previewTachado = document.getElementById('preview-precio-tachado');
            const previewOferta = document.getElementById('preview-precio-oferta');
            const previewBadge = document.getElementById('preview-badge-descuento');
            const btnsDescuento = document.querySelectorAll('.btn-descuento');

            function actualizarOfertaLive() {
                const precioRegular = parseFloat(inputPrecio?.value) || 0;
                const precioOferta = parseFloat(inputPrecioOferta?.value) || 0;
                const isOferta = checkOferta?.checked;

                if (refPrecioRegular) {
                    refPrecioRegular.textContent = `Bs ${precioRegular.toFixed(2)}`;
                }

                if (!isOferta) {
                    panelOferta?.classList.add('hidden');
                    badgeOfertaLive?.classList.add('hidden');
                    resumenOferta?.classList.add('hidden');
                    return;
                }

                panelOferta?.classList.remove('hidden');

                if (precioRegular > 0 && precioOferta > 0 && precioOferta < precioRegular) {
                    const ahorro = precioRegular - precioOferta;
                    const pctDescuento = Math.round((ahorro / precioRegular) * 100);

                    badgeOfertaLive?.classList.remove('hidden');
                    textoOfertaLive.textContent = `Ahorro: Bs ${ahorro.toFixed(2)} (${pctDescuento}% OFF)`;

                    resumenOferta?.classList.remove('hidden');
                    previewTachado.textContent = `Bs ${precioRegular.toFixed(2)}`;
                    previewOferta.textContent = `Bs ${precioOferta.toFixed(2)}`;
                    previewBadge.textContent = `-${pctDescuento}%`;
                } else {
                    badgeOfertaLive?.classList.add('hidden');
                    resumenOferta?.classList.add('hidden');
                }
            }

            checkOferta?.addEventListener('change', () => {
                actualizarOfertaLive();
                if (checkOferta.checked && (!inputPrecioOferta.value || parseFloat(inputPrecioOferta.value) === 0)) {
                    inputPrecioOferta.focus();
                }
            });

            inputPrecioOferta?.addEventListener('input', actualizarOfertaLive);

            btnsDescuento.forEach(btn => {
                btn.addEventListener('click', () => {
                    const pct = parseFloat(btn.getAttribute('data-descuento')) || 0;
                    const precioRegular = parseFloat(inputPrecio?.value) || 0;
                    if (precioRegular > 0) {
                        const calculado = precioRegular * (1 - pct / 100);
                        inputPrecioOferta.value = calculado.toFixed(2);
                        if (!checkOferta.checked) {
                            checkOferta.checked = true;
                        }
                        actualizarOfertaLive();
                    } else {
                        inputPrecio?.focus();
                    }
                });
            });

            actualizarOfertaLive();

            const form = document.querySelector('form');
            const alertBox = document.getElementById('form-validation-alert');
            const list = document.getElementById('missing-fields-list');

            if (form && alertBox && list) {
                form.addEventListener('submit', (e) => {
                    const requiredInputs = form.querySelectorAll('[required]');
                    const missing = [];

                    requiredInputs.forEach(input => {
                        const val = input.value ? input.value.trim() : '';
                        if (!val) {
                            const label = form.querySelector(`label[for="${input.id}"]`);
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
