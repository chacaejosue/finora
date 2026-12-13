<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Mi Cuenta</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>

    <!-- Google Fonts: Plus Jakarta Sans & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7fafd] text-slate-800 antialiased selection:bg-[#008da2] selection:text-white flex flex-col">

    @php
        $cliNombre = $usuario->persona?->nombre ?? 'Cliente';
        $cliApellido = $usuario->persona?->apellido ?? '';
        $cliIniciales = mb_strtoupper(mb_substr($cliNombre, 0, 1) . mb_substr($cliApellido, 0, 1)) ?: 'CL';
        $totalPedidos = $pedidos->count();
        $pedidosListos = $pedidos->whereIn('estado', ['LISTO_ENTREGA', 'RESERVADO']);
        $totalCompras = $ventas->count();
        $totalInvertido = $ventas->sum('total');
        $saldoPendiente = $ventas->sum(fn ($venta) => $venta->saldo_pendiente);
        $cuotasPendientes = $ventas->flatMap->cuotas->where('estado', '!=', 'PAGADA');
        $proximaCuotaGlobal = $cuotasPendientes->sortBy('fecha_vencimiento')->first();
    @endphp

    <!-- Header exclusivo de Mi Cuenta (sin menú de landing) -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-3">
            <a class="inline-flex items-center gap-3 group" href="{{ route('mi-cuenta') }}">
                <div class="w-8 h-8 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-lg font-extrabold tracking-tight text-[#0e1b2e] leading-tight">Finora</span>
                    <span class="text-[10px] font-medium text-slate-400 -mt-0.5 tracking-wide">Mi Cuenta</span>
                </div>
            </a>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('categorias') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-600 hover:text-[#008da2] bg-slate-50 hover:bg-cyan-50/70 border border-slate-200/70 transition-colors">
                    <span class="material-symbols-outlined text-[16px] text-[#008da2]">storefront</span>
                    <span class="hidden sm:inline">Ir a la Tienda</span>
                </a>
                <a href="{{ route('ofertas') }}"
                   class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition-colors">
                    <span>Ofertas</span>
                </a>
                <span class="w-8 h-8 rounded-full bg-cyan-50 border border-cyan-200/80 flex items-center justify-center text-[#008da2] font-heading font-extrabold text-xs" title="{{ $cliNombre }} {{ $cliApellido }}">
                    {{ $cliIniciales }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                            title="Cerrar sesión">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                        <span class="hidden md:inline">Salir</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

        <!-- Cabecera minimalista -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 id="welcome-title" class="text-2xl sm:text-3xl font-extrabold text-[#0e1b2e] tracking-tight">
                    ¡Hola, {{ $cliNombre }}!
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Consulta tus pedidos, compras y saldo pendiente.
                </p>
            </div>
            <a href="{{ route('categorias') }}"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-bold text-xs shadow-sm transition-all self-start sm:self-auto">
                <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                <span>Hacer un pedido</span>
            </a>
        </div>

        <!-- Aviso destacado si tiene pedidos listos para entrega -->
        @if ($pedidosListos->isNotEmpty())
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-xs text-emerald-900">
                    <span class="material-symbols-outlined text-emerald-600 text-xl shrink-0">check_circle</span>
                    <div>
                        <strong class="font-extrabold">
                            {{ $pedidosListos->count() === 1 ? '¡Tu pedido #' . $pedidosListos->first()->id . ' está listo!' : '¡Tienes ' . $pedidosListos->count() . ' pedidos listos para entrega!' }}
                        </strong>
                        <span class="text-emerald-800 block sm:inline sm:ml-1">Ya puedes coordinar la entrega o retiro.</span>
                    </div>
                </div>
                @if (\App\Models\ConfiguracionEmpresa::telefonoWhatsApp())
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', \App\Models\ConfiguracionEmpresa::telefonoWhatsApp()) }}?text={{ urlencode('¡Hola! Soy ' . $cliNombre . ' y quiero coordinar la entrega de mi pedido.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors self-start sm:self-auto shrink-0">
                        <span class="material-symbols-outlined text-[15px]">chat</span>
                        <span>Coordinar entrega</span>
                    </a>
                @endif
            </div>
        @endif

        <!-- Tira compacta de indicadores -->
        <section aria-label="Resumen de cuenta" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Pedidos</span>
                    <span class="material-symbols-outlined text-base text-[#008da2]">shopping_bag</span>
                </div>
                <strong class="block mt-1 text-2xl font-extrabold text-[#0e1b2e]">{{ $totalPedidos }}</strong>
                <span class="text-[11px] text-slate-500">{{ $pedidosListos->count() }} {{ $pedidosListos->count() === 1 ? 'listo' : 'listos' }} para recoger</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Compras</span>
                    <span class="material-symbols-outlined text-base text-emerald-500">receipt_long</span>
                </div>
                <strong class="block mt-1 text-2xl font-extrabold text-[#0e1b2e]">{{ $totalCompras }}</strong>
                <span class="text-[11px] text-slate-500">Total: @money($totalInvertido)</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Cuotas pendientes</span>
                    <span class="material-symbols-outlined text-base {{ $cuotasPendientes->count() > 0 ? 'text-amber-500' : 'text-emerald-500' }}">calendar_month</span>
                </div>
                <strong class="block mt-1 text-2xl font-extrabold {{ $cuotasPendientes->count() > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $cuotasPendientes->count() }}</strong>
                <span class="text-[11px] text-slate-500">
                    @if ($proximaCuotaGlobal)
                        Próx: {{ $proximaCuotaGlobal->fecha_vencimiento?->format('d/m') ?? 'Pronto' }}
                    @else
                        Sin cuotas pendientes
                    @endif
                </span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-soft">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                    <span>Saldo por pagar</span>
                    <span class="material-symbols-outlined text-base {{ $saldoPendiente > 0 ? 'text-amber-500' : 'text-emerald-500' }}">account_balance_wallet</span>
                </div>
                <strong class="block mt-1 text-xl sm:text-2xl font-extrabold {{ $saldoPendiente > 0 ? 'text-amber-600' : 'text-emerald-600' }}">@money($saldoPendiente)</strong>
                <span class="text-[11px] text-slate-500">{{ $saldoPendiente > 0 ? 'En cuotas activas' : 'Cuenta al día' }}</span>
            </div>
        </section>

        <!-- Mis Pedidos y Estado de Cuenta -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Mis Pedidos (7 cols) -->
            <section aria-labelledby="orders-title" class="lg:col-span-7 bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft">
                <div class="flex items-center justify-between gap-4 pb-3.5 mb-4 border-b border-slate-100">
                    <div>
                        <h2 id="orders-title" class="text-base sm:text-lg font-extrabold text-[#0e1b2e]">Mis pedidos</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Seguimiento en tiempo real y recompra en un clic.</p>
                    </div>
                    <a href="{{ route('categorias') }}" class="text-xs font-bold text-[#008da2] hover:underline shrink-0">Ver catálogo &rarr;</a>
                </div>

                @if ($pedidos->isEmpty())
                    <div class="rounded-2xl bg-slate-50/80 border border-dashed border-slate-200 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Aún no tienes pedidos registrados</p>
                        <p class="text-xs text-slate-500 mt-1 mb-4">Explora el catálogo y realiza tu primer pedido.</p>
                        <a href="{{ route('categorias') }}" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white text-xs font-bold transition-colors">
                            Ir al catálogo
                        </a>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach ($pedidos as $pedido)
                            @php
                                $estadoClass = match ($pedido->estado) {
                                    'COMPLETADO', 'ENTREGADO' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    'LISTO_ENTREGA', 'RESERVADO' => 'bg-cyan-50 text-[#008da2] border-cyan-200/80',
                                    'CANCELADO', 'ANULADO' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                };
                                $estadoTexto = match ($pedido->estado) {
                                    'COMPLETADO', 'ENTREGADO' => 'Entregado',
                                    'LISTO_ENTREGA', 'RESERVADO' => 'Listo para entrega',
                                    'PENDIENTE_ABASTECIMIENTO' => 'Preparando stock',
                                    'CANCELADO', 'ANULADO' => 'Cancelado',
                                    default => 'Recibido',
                                };
                                $pasoPedido = match ($pedido->estado) {
                                    'COMPLETADO', 'ENTREGADO' => 3,
                                    'LISTO_ENTREGA', 'RESERVADO' => 2,
                                    'CANCELADO', 'ANULADO' => 0,
                                    default => 1,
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
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/40 hover:bg-white p-4 transition-colors space-y-3">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-extrabold text-[#0e1b2e]">Pedido #{{ $pedido->id }}</span>
                                            <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[10px] font-bold {{ $estadoClass }}">
                                                {{ $estadoTexto }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">
                                            {{ $pedido->fecha->format('d/m/Y H:i') }} · {{ $pedido->detalles->count() }} producto(s)
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-base font-extrabold text-[#0e1b2e]">@money($pedido->total)</p>
                                    </div>
                                </div>

                                @if ($pasoPedido > 0)
                                    <!-- Barra visual de progreso del pedido -->
                                    <div class="grid grid-cols-3 gap-1.5 text-[10px] font-semibold">
                                        <div class="space-y-1">
                                            <div class="h-1.5 rounded-full {{ $pasoPedido >= 1 ? 'bg-[#008da2]' : 'bg-slate-200' }}"></div>
                                            <span class="{{ $pasoPedido >= 1 ? 'text-[#0e1b2e]' : 'text-slate-400' }}">Recibido</span>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="h-1.5 rounded-full {{ $pasoPedido >= 2 ? 'bg-[#008da2]' : 'bg-slate-200' }}"></div>
                                            <span class="{{ $pasoPedido >= 2 ? 'text-[#008da2] font-bold' : 'text-slate-400' }}">Listo</span>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="h-1.5 rounded-full {{ $pasoPedido >= 3 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                            <span class="{{ $pasoPedido >= 3 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">Entregado</span>
                                        </div>
                                    </div>
                                @endif

                                @if ($pedido->detalles->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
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

                                <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                                    @if (\App\Models\ConfiguracionEmpresa::telefonoWhatsApp())
                                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', \App\Models\ConfiguracionEmpresa::telefonoWhatsApp()) }}?text={{ urlencode('¡Hola! Soy ' . $cliNombre . ' y consulto por mi Pedido #' . $pedido->id . '.') }}"
                                           target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-xs font-semibold transition-colors">
                                            <span>WhatsApp</span>
                                        </a>
                                    @endif
                                    @if ($repeatItems->isNotEmpty())
                                        <button type="button"
                                                onclick='window.finoraRepeatOrder(@json($repeatItems))'
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cyan-50 hover:bg-[#008da2] text-[#008da2] hover:text-white border border-cyan-200/80 text-xs font-bold transition-colors cursor-pointer">
                                            <span>Volver a pedir</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Estado de Cuenta y Cuotas (5 cols) -->
            <section aria-labelledby="account-title" class="lg:col-span-5 bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft">
                <div class="pb-3.5 mb-4 border-b border-slate-100">
                    <h2 id="account-title" class="text-base sm:text-lg font-extrabold text-[#0e1b2e]">Mis Compras y Cuotas</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Detalle de cuotas pagadas, próximas fechas y saldos.</p>
                </div>

                @if ($ventas->isEmpty())
                    <div class="rounded-2xl bg-slate-50/80 border border-dashed border-slate-200 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Sin compras registradas aún</p>
                        <p class="text-xs text-slate-500 mt-1">Aquí verás tus compras y el detalle de tus cuotas.</p>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach ($ventas as $venta)
                            @php
                                $saldo = (float) $venta->saldo_pendiente;
                                $cuotasTotal = $venta->cuotas->count();
                                $cuotasPagadas = $venta->cuotas->where('estado', 'PAGADA')->count();
                                $cuotasRestantes = $cuotasTotal - $cuotasPagadas;
                                $proximaCuota = $venta->cuotas->where('estado', '!=', 'PAGADA')->sortBy('numero')->first();
                                $pctCuotas = $cuotasTotal > 0 ? round(($cuotasPagadas / $cuotasTotal) * 100) : 100;
                            @endphp
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-extrabold text-[#0e1b2e]">Compra #{{ $venta->id }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $saldo <= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $saldo <= 0 ? 'Pagado' : ($cuotasTotal > 0 ? "Debes {$cuotasRestantes} cuota(s)" : 'Pendiente') }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">
                                            {{ $venta->fecha->format('d/m/Y') }} · Total @money($venta->total)
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-[10px] text-slate-400 block">Saldo</span>
                                        <strong class="text-sm font-extrabold {{ $saldo > 0 ? 'text-amber-600' : 'text-emerald-600' }}">@money($saldo)</strong>
                                    </div>
                                </div>

                                @if ($venta->forma_pago === 'CREDITO' && $cuotasTotal > 0)
                                    <div class="space-y-2 pt-2 border-t border-slate-100">
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="font-semibold text-slate-600">{{ $cuotasPagadas }} de {{ $cuotasTotal }} cuotas pagadas</span>
                                            <span class="font-bold text-[#008da2]">{{ $pctCuotas }}%</span>
                                        </div>
                                        <div class="h-1.5 w-full rounded-full bg-slate-200/80 overflow-hidden">
                                            <div class="h-full rounded-full {{ $saldo <= 0 ? 'bg-emerald-500' : 'bg-[#008da2]' }}" style="width: {{ $pctCuotas }}%"></div>
                                        </div>

                                        @if ($proximaCuota)
                                            @php $vencida = $proximaCuota->fecha_vencimiento && $proximaCuota->fecha_vencimiento->isPast(); @endphp
                                            <div class="flex items-center justify-between text-[11px] rounded-xl px-3 py-2 {{ $vencida ? 'bg-rose-50 text-rose-800 border border-rose-200/70' : 'bg-white text-slate-700 border border-slate-200/70' }}">
                                                <span>
                                                    Próxima: <strong>Cuota #{{ $proximaCuota->numero }}</strong>
                                                    @if ($proximaCuota->fecha_vencimiento)
                                                        · {{ $vencida ? 'Venció' : 'Vence' }} {{ $proximaCuota->fecha_vencimiento->format('d/m/Y') }}
                                                    @endif
                                                </span>
                                                <strong class="font-mono">@money($proximaCuota->saldo_pendiente)</strong>
                                            </div>
                                        @endif

                                        <details class="text-xs">
                                            <summary class="list-none cursor-pointer text-[11px] font-bold text-[#008da2] hover:underline select-none">
                                                Ver detalle de {{ $cuotasTotal }} cuotas &darr;
                                            </summary>
                                            <div class="mt-2 space-y-1.5">
                                                @foreach ($venta->cuotas->sortBy('numero') as $c)
                                                    @php
                                                        $cVencida = $c->estado !== 'PAGADA' && $c->fecha_vencimiento && $c->fecha_vencimiento->isPast();
                                                    @endphp
                                                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-xl bg-white border border-slate-100 text-[11px]">
                                                        <span class="font-semibold text-[#0e1b2e]">
                                                            #{{ $c->numero }}
                                                            <span class="text-slate-400 font-normal ml-1">{{ $c->fecha_vencimiento?->format('d/m/Y') }}</span>
                                                        </span>
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-mono font-bold text-slate-700">@money($c->monto)</span>
                                                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold uppercase {{ $c->estado === 'PAGADA' ? 'bg-emerald-50 text-emerald-700' : ($cVencida ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                                                {{ $c->estado === 'PAGADA' ? 'Pagada' : ($cVencida ? 'Vencida' : \App\Support\EstadoLabel::format($c->estado)) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </details>
                                    </div>
                                @endif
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
                    <span class="text-xs font-bold tracking-wider uppercase text-[#008da2] block mb-1">Selección del ciclo</span>
                    <h2 id="recommended-title" class="text-xl sm:text-2xl font-extrabold text-[#0e1b2e]">Recomendados para ti</h2>
                </div>
                <a href="{{ route('categorias') }}" class="text-xs sm:text-sm font-semibold text-[#0e1b2e] hover:text-[#008da2] transition-colors">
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
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#008da2] block">{{ $lineName }}</span>
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base mt-0.5 mb-3 line-clamp-1 group-hover:text-[#008da2] transition-colors">{{ $prod->nombre }}</h3>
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
                                        class="h-9 px-3 rounded-full bg-slate-100 hover:bg-cyan-50 text-slate-700 hover:text-[#008da2] border border-slate-200/80 text-xs font-semibold inline-flex items-center gap-1 transition-colors cursor-pointer">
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
                                        class="w-9 h-9 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white flex items-center justify-center shadow-md shadow-cyan-300/30 transition-transform active:scale-95 cursor-pointer shrink-0">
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

    @include('partials.panel-footer')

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
