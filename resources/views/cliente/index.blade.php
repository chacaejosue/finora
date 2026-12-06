<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Mi Cuenta</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7fafd] text-slate-800 antialiased selection:bg-[#00c1de] selection:text-white flex flex-col">

    <!-- Encabezado público estandarizado -->
    @include('partials.header')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-20 space-y-8">

        <!-- Cabecera de Cuenta (Saludo neutro sin género + Acciones rápidas) -->
        <section aria-labelledby="welcome-title"
                 class="finora-enter rounded-3xl bg-white border border-slate-100/90 p-6 sm:p-8 shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-6"
                 data-delay="40">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cyan-50 border border-cyan-100 text-cyan-800 font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Mi Cuenta
                    </span>
                    @if ($usuario->persona?->email)
                        <span>{{ $usuario->persona->email }}</span>
                    @endif
                </div>
                <h1 id="welcome-title" class="text-2xl sm:text-4xl font-extrabold text-[#0e1b2e] tracking-tight">
                    ¡Hola, {{ $usuario->persona?->nombre ?? 'Cliente' }}!
                </h1>
                <p class="text-slate-500 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Consulta tus pedidos, compras y saldo pendiente.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('categorias') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white font-bold text-xs sm:text-sm shadow-md shadow-cyan-300/30 transition-all cursor-pointer">
                    <span>Explorar catálogo</span>
                    <span>→</span>
                </a>
                <a href="{{ route('ofertas') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-rose-50 hover:bg-rose-100 border border-rose-200/80 text-rose-700 font-bold text-xs sm:text-sm transition-colors cursor-pointer">
                    <span>Ofertas</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Tarjetas de Resumen (KPIs del cliente) -->
        @php
            $totalPedidos = $pedidos->count();
            $totalCompras = $ventas->count();
            $totalInvertido = $ventas->sum('total');
            $saldoPendiente = $ventas->sum(fn ($venta) => $venta->saldo_pendiente);
        @endphp
        <section aria-label="Resumen de cuenta" class="grid grid-cols-2 lg:grid-cols-4 gap-4 finora-enter" data-delay="130">
            <div class="bg-white rounded-3xl border border-slate-100/90 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pedidos</span>
                    <span class="w-8 h-8 rounded-full bg-cyan-50 text-[#00c1de] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </span>
                </div>
                <strong class="block mt-2 text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">{{ $totalPedidos }}</strong>
                <span class="text-[11px] text-slate-400">Solicitudes recientes</span>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100/90 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Compras</span>
                    <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <strong class="block mt-2 text-2xl sm:text-3xl font-extrabold text-[#0e1b2e]">{{ $totalCompras }}</strong>
                <span class="text-[11px] text-slate-400">Notas registradas</span>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100/90 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Comprado</span>
                    <span class="w-8 h-8 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <strong class="block mt-2 text-xl sm:text-2xl font-extrabold text-[#0e1b2e]">@money($totalInvertido)</strong>
                <span class="text-[11px] text-slate-400">Historial acumulado</span>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100/90 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Saldo Pendiente</span>
                    <span class="w-8 h-8 rounded-full {{ $saldoPendiente > 0 ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </span>
                </div>
                <strong class="block mt-2 text-xl sm:text-2xl font-extrabold {{ $saldoPendiente > 0 ? 'text-amber-600' : 'text-emerald-600' }}">@money($saldoPendiente)</strong>
                <span class="text-[11px] text-slate-400">{{ $saldoPendiente > 0 ? 'Por liquidar' : 'Al día' }}</span>
            </div>
        </section>

        <!-- Mis Pedidos y Estado de Cuenta -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Mis Pedidos (7 cols) -->
            <section aria-labelledby="orders-title" class="lg:col-span-7 bg-white rounded-3xl border border-slate-100/90 p-6 sm:p-7 shadow-card finora-reveal">
                <div class="flex items-center justify-between gap-4 pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <h2 id="orders-title" class="text-lg sm:text-xl font-extrabold text-[#0e1b2e]">Mis pedidos</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pedidos recientes · consulta el estado o vuelve a pedir con un clic.</p>
                    </div>
                    <a href="{{ route('categorias') }}" class="text-xs font-bold text-[#00c1de] hover:underline shrink-0">Ver catálogo →</a>
                </div>

                @if ($pedidos->isEmpty())
                    <div class="rounded-2xl bg-slate-50/80 border border-dashed border-slate-200 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Aún no tienes pedidos registrados</p>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Explora nuestras líneas Natura y arma tu primer pedido.</p>
                        <a href="{{ route('categorias') }}" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white text-xs font-bold transition-colors">
                            Ir al catálogo
                        </a>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach ($pedidos as $pedido)
                            @php
                                $estadoClass = match ($pedido->estado) {
                                    'ENTREGADO' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    'LISTO_ENTREGA', 'RESERVADO' => 'bg-cyan-50 text-cyan-700 border-cyan-200/80',
                                    'CANCELADO', 'ANULADO' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                };
                                $repeatItems = $pedido->detalles->map(function ($d) {
                                    if (! $d->producto) return null;
                                    return [
                                        'id' => $d->producto->id,
                                        'nombre' => $d->producto->nombre,
                                        'precio' => (float) ($d->producto->precio_final ?? $d->precio_unitario),
                                        'qty' => (int) $d->cantidad,
                                        'imagen' => $d->producto->imagen_thumb_url ?: asset('images/branding/finora-icono.webp'),
                                        'codigo' => $d->producto->codigo,
                                    ];
                                })->filter()->values();
                            @endphp
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/40 hover:bg-white p-4 transition-colors">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-extrabold text-[#0e1b2e]">Pedido #{{ $pedido->id }}</span>
                                            <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide {{ $estadoClass }}">
                                                {{ str_replace('_', ' ', $pedido->estado) }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $pedido->fecha->format('d/m/Y H:i') }} · {{ $pedido->detalles->count() }} producto(s)
                                        </p>
                                        @if ($pedido->fecha_entrega)
                                            <p class="text-xs text-emerald-700 mt-1 font-semibold">
                                                Entregado el {{ $pedido->fecha_entrega->format('d/m/Y H:i') }}{{ $pedido->recibido_por ? ' a ' . $pedido->recibido_por : '' }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="text-base font-extrabold text-[#0e1b2e]">@money($pedido->total)</p>
                                    </div>
                                </div>

                                @if ($pedido->detalles->isNotEmpty())
                                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap gap-1.5">
                                        @foreach ($pedido->detalles->take(3) as $det)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-slate-200/80 text-[11px] text-slate-600">
                                                <strong class="text-[#0e1b2e]">{{ $det->cantidad }}×</strong>
                                                <span class="truncate max-w-[160px]">{{ $det->producto?->nombre ?? 'Producto' }}</span>
                                            </span>
                                        @endforeach
                                        @if ($pedido->detalles->count() > 3)
                                            <span class="inline-flex items-center px-2 py-1 text-[11px] font-semibold text-slate-400">
                                                +{{ $pedido->detalles->count() - 3 }} más
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                                    @if (config('services.whatsapp.phone'))
                                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.phone')) }}?text={{ urlencode('¡Hola! Soy ' . ($usuario->persona?->nombre ?? '') . ' y consulto por mi Pedido #' . $pedido->id . '.') }}"
                                           target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-xs font-semibold transition-colors">
                                            <span>Consultar por WhatsApp</span>
                                        </a>
                                    @endif
                                    @if ($repeatItems->isNotEmpty())
                                        <button type="button"
                                                onclick='window.finoraRepeatOrder(@json($repeatItems))'
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cyan-50 hover:bg-[#00c1de] text-[#00a3bd] hover:text-white border border-cyan-200/80 text-xs font-bold transition-colors cursor-pointer">
                                            <span>Volver a pedir</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Estado de Cuenta (5 cols) -->
            <section aria-labelledby="account-title" class="lg:col-span-5 bg-white rounded-3xl border border-slate-100/90 p-6 sm:p-7 shadow-card finora-reveal">
                <div class="pb-4 mb-5 border-b border-slate-100">
                    <h2 id="account-title" class="text-lg sm:text-xl font-extrabold text-[#0e1b2e]">Estado de cuenta</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Historial de tus compras y saldos.</p>
                </div>

                @if ($ventas->isEmpty())
                    <div class="rounded-2xl bg-slate-50/80 border border-dashed border-slate-200 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Sin compras registradas aún</p>
                        <p class="text-xs text-slate-500 mt-1">Aquí verás tus notas de venta y pagos realizados.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($ventas as $venta)
                            @php $saldo = (float) $venta->saldo_pendiente; @endphp
                            <div class="rounded-2xl border border-slate-100 p-4 flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-extrabold text-[#0e1b2e]">Compra #{{ $venta->id }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $saldo <= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                            {{ $saldo <= 0 ? 'Pagado' : 'Saldo pendiente' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $venta->fecha->format('d/m/Y') }} · Total @money($venta->total)
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-[11px] text-slate-400 block">Saldo</span>
                                    <strong class="text-sm font-extrabold {{ $saldo > 0 ? 'text-amber-600' : 'text-emerald-600' }}">@money($saldo)</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <!-- Recomendados para ti -->
        @if ($recomendados->isNotEmpty())
        <section aria-labelledby="recommended-title" class="pt-2">
            <div class="flex items-end justify-between gap-4 pb-3 mb-6 border-b border-slate-200/60 finora-reveal">
                <div>
                    <span class="text-xs font-bold tracking-wider uppercase text-[#00c1de] block mb-1">Selección del ciclo</span>
                    <h2 id="recommended-title" class="text-xl sm:text-2xl font-extrabold text-[#0e1b2e]">Recomendados para ti</h2>
                </div>
                <a href="{{ route('categorias') }}" class="text-xs sm:text-sm font-semibold text-[#0e1b2e] hover:text-[#00c1de] transition-colors">
                    Ver todo →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($recomendados as $prod)
                    @php
                        $isOffer = $prod->es_oferta;
                        $discountPct = $prod->descuento_porcentaje;
                        $finalPrice = $prod->precio_final;
                        $regularPrice = $prod->precio_venta_actual;
                        $hasStock = $prod->stock_disponible > 0;
                        $lineName = $prod->marca_linea ?: ($prod->categoria?->nombre ?: 'Natura');
                    @endphp
                    <article class="product-item finora-reveal bg-white rounded-3xl p-4 shadow-sm card-hover-lift border border-slate-100/90 flex flex-col justify-between group cursor-pointer"
                             data-id="{{ $prod->id }}"
                             data-codigo="{{ $prod->codigo }}"
                             data-nombre="{{ $prod->nombre }}"
                             data-linea="{{ $lineName }}"
                             data-categoria-nombre="{{ $prod->categoria?->nombre }}"
                             data-desc="{{ $prod->descripcion ?: 'Producto original Natura disponible para pedido.' }}"
                             data-imagen="{{ $prod->imagen_url ?: asset('images/branding/finora-icono.webp') }}"
                             data-tag="{{ $isOffer && $discountPct ? '-' . $discountPct . '% OFF' : ($prod->categoria?->nombre ?: 'Natura') }}"
                             data-precio="{{ $finalPrice }}"
                             data-precio-original="{{ $isOffer && $finalPrice < $regularPrice ? $regularPrice : '' }}"
                             data-in-stock="{{ $hasStock ? 'true' : 'false' }}"
                             onclick="openProductModal(this)">
                        <div class="relative">
                            @if ($isOffer && $discountPct)
                                <span class="absolute top-2 left-2 bg-rose-500 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full z-10">
                                    -{{ $discountPct }}% OFF
                                </span>
                            @endif
                            <div class="w-full h-48 overflow-hidden rounded-2xl bg-slate-100/80 mb-3.5 relative">
                                <img src="{{ $prod->imagen_thumb_url ?: asset('images/branding/finora-icono.webp') }}"
                                     alt="{{ $prod->nombre }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null; this.src='{{ asset('images/branding/finora-icono.webp') }}'; this.classList.remove('object-cover'); this.classList.add('object-contain', 'p-6');"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300 select-none"
                                     draggable="false">
                                <span class="absolute bottom-2 left-2 z-10 px-2 py-0.5 rounded-full {{ $hasStock ? 'bg-emerald-600/95' : 'bg-amber-500/90' }} text-white text-[10px] font-bold">
                                    {{ $hasStock ? 'Entrega Inmediata' : 'A Pedido' }}
                                </span>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00c1de] block">{{ $lineName }}</span>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base mt-0.5 mb-3 line-clamp-1 group-hover:text-[#00c1de] transition-colors">{{ $prod->nombre }}</h3>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                            <div>
                                <span class="text-base font-extrabold text-[#0e1b2e]">@money($finalPrice)</span>
                                @if ($isOffer && $finalPrice < $regularPrice)
                                    <span class="text-xs text-slate-400 line-through ml-1">@money($regularPrice)</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        data-open-detail
                                        aria-label="Ver detalle de {{ $prod->nombre }}"
                                        class="h-9 px-3 rounded-full bg-slate-100 hover:bg-cyan-50 text-slate-700 hover:text-[#00a3bd] border border-slate-200/80 text-xs font-semibold inline-flex items-center gap-1 transition-colors cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Detalle</span>
                                </button>
                                <button type="button"
                                        data-add-product="{{ $prod->id }}"
                                        onclick="event.stopPropagation(); window.finoraAddProduct(this)"
                                        aria-label="Agregar {{ $prod->nombre }} al carrito"
                                        class="w-9 h-9 rounded-full bg-[#00c1de] hover:bg-[#00a3bd] text-white flex items-center justify-center shadow-md shadow-cyan-300/30 transition-transform active:scale-95 cursor-pointer shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

    </main>

    <!-- Pie de página estandarizado -->
    @include('partials.footer')

    <!-- Modal horizontal de detalle de producto -->
    @include('partials.modal-detalle-producto')

    <script>
        window.finoraRepeatOrder = function(items) {
            if (!Array.isArray(items) || !items.length) return;
            const cart = JSON.parse(localStorage.getItem('finora-carrito') || '[]');
            items.forEach((item) => {
                const existing = cart.find((c) => Number(c.id) === Number(item.id));
                if (existing) {
                    existing.qty = Number(existing.qty || 0) + Number(item.qty || 1);
                } else {
                    cart.push({
                        id: item.id,
                        nombre: item.nombre,
                        precio: Number(item.precio || 0),
                        qty: Number(item.qty || 1),
                        imagen: item.imagen || '',
                        codigo: item.codigo || '',
                    });
                }
            });
            localStorage.setItem('finora-carrito', JSON.stringify(cart));
            window.location.href = "{{ route('carrito') }}";
        };
    </script>
</body>
</html>
