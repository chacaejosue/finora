<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Venta #{{ $venta->id }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Ficha de Venta</span>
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

        @if ($errors->has('stock'))
            <div role="alert" class="rounded-2xl border-2 border-amber-300 bg-amber-50/90 p-5 text-amber-950 shadow-sm space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-200/80 text-amber-800 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">inventory_2</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-heading font-extrabold text-sm text-amber-950">Stock Insuficiente para Confirmar Salida</h4>
                        <p class="text-xs text-amber-900 mt-1 leading-relaxed">{{ $errors->first('stock') }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('panel.compras.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                <span>Registrar Compra / Reponer Stock</span>
                            </a>
                            <span class="text-[11px] text-amber-800 font-medium">
                                💡 Tip: También puedes adquirir este producto en tu cuenta de consultora Natura e ingresarlo en Compras cuando llegue el pedido.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($errors->has('error'))
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-4 flex items-center justify-between text-red-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <span>{{ $errors->first('error') }}</span>
                </div>
            </div>
        @endif

        @php
            // Preparar número de WhatsApp y mensaje de recibo
            $clienteTel = preg_replace('/[^0-9]/', '', $venta->cliente->telefono ?? '');
            if (strlen($clienteTel) === 8) {
                $clienteTel = '591' . $clienteTel;
            }

            $lineasRecibo = [
                "🌸 *FINORA - RECIBO DE VENTA #{$venta->id}* 🌸",
                "¡Hola {$venta->cliente->nombre}! Muchas gracias por tu compra de productos Natura.",
                "",
                "📅 *Fecha:* " . ($venta->fecha ? $venta->fecha->format('d/m/Y H:i') : now()->format('d/m/Y')),
                "🛍️ *Detalle:*",
            ];
            foreach ($venta->detalles as $det) {
                $lineasRecibo[] = " • {$det->cantidad}x {$det->producto->nombre} - Bs " . number_format($det->subtotal, 2);
            }
            if ((float) $venta->descuento > 0) {
                $lineasRecibo[] = "🎁 *Descuento:* -Bs " . number_format($venta->descuento, 2);
            }
            $lineasRecibo[] = "💰 *TOTAL:* Bs " . number_format($venta->total, 2);
            $lineasRecibo[] = "💳 *Modalidad:* " . ($venta->forma_pago === 'CREDITO' ? "Crédito ({$venta->numero_cuotas} cuotas)" : "Contado");

            if ($venta->forma_pago === 'CREDITO') {
                $lineasRecibo[] = "💵 *Total abonado:* Bs " . number_format($venta->total_pagado, 2);
                $lineasRecibo[] = "⚠️ *Saldo pendiente:* Bs " . number_format($venta->saldo_pendiente, 2);
            }
            $lineasRecibo[] = "";
            $lineasRecibo[] = "✨ *Consultora Natura:* Finora Gestión Inteligente";
            $lineasRecibo[] = "¡Que disfrutes mucho tus productos!";

            $mensajeReciboRaw = implode("\n", $lineasRecibo);
            $urlWaRecibo = $clienteTel
                ? "https://wa.me/{$clienteTel}?text=" . rawurlencode($mensajeReciboRaw)
                : "https://wa.me/?text=" . rawurlencode($mensajeReciboRaw);
        @endphp

        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-heading text-2xl font-extrabold text-finora-navy">
                        Venta #{{ $venta->id }}
                    </h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border bg-finora-royal-light border-finora-royal-border text-finora-royal-dark dark:bg-slate-800 dark:border-slate-600 dark:text-sky-300">
                        {{ $venta->forma_pago }}
                    </span>
                    @php
                        $badgeStyle = match($venta->estado) {
                            'CONFIRMADA' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                            'ANULADA' => 'bg-red-50 border-red-200 text-red-700',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeStyle }} dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100">
                        {{ \App\Support\EstadoLabel::format($venta->estado) }}
                    </span>
                </div>
                <p class="text-xs text-finora-subtle mt-1">
                    Cliente: <strong class="text-finora-navy">{{ $venta->cliente->persona->nombre }} {{ $venta->cliente->persona->apellido }}</strong>
                    @if ($venta->cliente->telefono)
                        &bull; Tel: <span class="font-mono text-slate-600">{{ $venta->cliente->telefono }}</span>
                    @endif
                    &bull; {{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : '-' }}
                </p>
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
                @if ($venta->estado === 'BORRADOR')
                    <a href="{{ route('panel.ventas.comprobante', $venta) }}"
                       class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-finora-royal-light text-slate-600 hover:text-finora-royal transition-colors inline-flex items-center justify-center"
                       title="Ver comprobante (PNG / Imprimir / PDF)" aria-label="Ver comprobante">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </a>

                    <a href="{{ $urlWaRecibo }}" target="_blank" rel="noopener noreferrer"
                       class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 transition-colors inline-flex items-center justify-center"
                       title="Enviar recibo por WhatsApp" aria-label="Enviar recibo por WhatsApp">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                    </a>

                    <a href="{{ route('panel.ventas.edit', $venta) }}"
                       class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 transition-colors inline-flex items-center justify-center"
                       title="Editar borrador" aria-label="Editar borrador">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>

                    <button type="button" id="btnOpenDeleteModal"
                            class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-500 hover:text-red-600 transition-colors inline-flex items-center justify-center cursor-pointer"
                            title="Eliminar borrador" aria-label="Eliminar borrador">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>

                    <span class="hidden sm:inline-block h-5 w-px bg-slate-200 mx-0.5"></span>

                    <button type="button" id="btnOpenConfirmModal"
                            class="h-9 px-4 shrink-0 whitespace-nowrap bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs cursor-pointer"
                            title="Confirmar venta y descontar inventario">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Confirmar venta</span>
                    </button>
                @else
                    <a href="{{ route('panel.ventas.comprobante', $venta) }}"
                       class="h-9 px-4 shrink-0 whitespace-nowrap bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs"
                       title="Ver, guardar como imagen, imprimir o compartir la Nota de Venta">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        <span>Comprobante</span>
                    </a>

                    <a href="{{ $urlWaRecibo }}" target="_blank" rel="noopener noreferrer"
                       class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 transition-colors inline-flex items-center justify-center"
                       title="Enviar recibo por WhatsApp" aria-label="Enviar recibo por WhatsApp">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                    </a>

                    @if ($venta->estado === 'CONFIRMADA' && auth()->user()?->rol === 'CONSULTOR')
                        <button type="button" id="btnOpenAnularModal"
                                class="h-9 w-9 shrink-0 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-500 hover:text-red-600 transition-colors inline-flex items-center justify-center cursor-pointer"
                                title="Anular venta" aria-label="Anular venta">
                            <span class="material-symbols-outlined text-[18px]">block</span>
                        </button>
                    @endif
                @endif
            </div>
        </div>

        @if ($venta->estado === 'CONFIRMADA' && $venta->pedido && ! in_array($venta->pedido->estado, ['COMPLETADO', 'CANCELADO']))
            <div class="animate-fade-in-down rounded-2xl border border-finora-royal-border bg-finora-royal-light/70 p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-finora-royal text-white flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-finora-royal-deep">Siguiente paso: registrar entrega del Pedido #{{ $venta->pedido->id }}</p>
                        <p class="text-[11px] text-slate-600 mt-0.5">Venta confirmada. El aviso de pedido pendiente desaparecerá al completar la entrega.</p>
                    </div>
                </div>
                <a href="{{ route('panel.pedidos.show', $venta->pedido) }}"
                   class="shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold shadow-xs transition-colors">
                    <span>Ir a entregar Pedido #{{ $venta->pedido->id }}</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
            {{-- Detalle de Productos --}}
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col justify-between gap-4">
                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-sm text-finora-navy">Detalle de Productos</h3>
                    <div class="overflow-x-auto -mx-2 px-2">
                        <table class="w-full min-w-[460px] text-left text-xs divide-y divide-slate-100">
                            <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase">
                                <tr>
                                    <th class="py-2.5 px-3">Código</th>
                                    <th class="py-2.5 px-3">Producto</th>
                                    <th class="py-2.5 px-3 text-center whitespace-nowrap">Cant.</th>
                                    <th class="py-2.5 px-3 text-right whitespace-nowrap">P. Unit.</th>
                                    <th class="py-2.5 px-3 text-right whitespace-nowrap">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($venta->detalles as $det)
                                    <tr>
                                        <td class="py-2.5 px-3 font-mono text-slate-500 font-semibold whitespace-nowrap">{{ $det->producto->codigo }}</td>
                                        <td class="py-2.5 px-3 font-bold text-finora-navy">{{ $det->producto->nombre }}</td>
                                        <td class="py-2.5 px-3 text-center font-bold whitespace-nowrap">{{ $det->cantidad }}</td>
                                        <td class="py-2.5 px-3 text-right text-slate-600 whitespace-nowrap">@money($det->precio_unitario)</td>
                                        <td class="py-2.5 px-3 text-right font-bold text-finora-navy whitespace-nowrap">@money($det->subtotal)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-3 space-y-1.5 text-xs">
                    @if ((float) $venta->descuento > 0)
                        <div class="flex items-center justify-between gap-3 text-finora-subtle">
                            <span>Subtotal general</span>
                            <span class="font-semibold whitespace-nowrap">@money($venta->subtotal)</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-red-600">
                            <span>Descuento</span>
                            <span class="font-semibold whitespace-nowrap">-@money($venta->descuento)</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-3 pt-1">
                        <span class="text-sm font-extrabold text-finora-navy">Total Venta</span>
                        <span class="text-base font-black text-finora-royal-deep whitespace-nowrap">@money($venta->total)</span>
                    </div>
                </div>
            </div>

            {{-- Resumen de Pagos --}}
            <div class="lg:col-span-1 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <h3 class="font-heading font-bold text-sm text-finora-navy border-b border-slate-100 pb-2.5">Resumen de Pagos</h3>
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <span class="text-finora-subtle">Total Venta</span>
                        <span class="font-bold text-finora-navy whitespace-nowrap">@money($venta->total)</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <span class="text-finora-subtle">Monto Pagado</span>
                        <span class="font-bold text-emerald-700 whitespace-nowrap">@money($venta->total_pagado)</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-sm border-t border-slate-100 pt-3">
                        <span class="font-bold text-finora-navy">Saldo Pendiente</span>
                        <span class="font-extrabold whitespace-nowrap {{ (float) $venta->saldo_pendiente > 0 ? 'text-red-600' : 'text-emerald-700' }}">@money($venta->saldo_pendiente)</span>
                    </div>
                </div>

                @if ($venta->estado === 'CONFIRMADA' && $venta->saldo_pendiente > 0)
                    <a href="{{ route('panel.pagos.create', ['venta_id' => $venta->id]) }}" class="w-full py-2.5 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center justify-center gap-1.5 shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">payments</span>
                        <span>Registrar Cobro / Pago</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Plan de Cuotas y Cobranzas (Solo si es a crédito, ancho completo) --}}
        @if ($venta->forma_pago === 'CREDITO')
            @php
                $esVistaPreviaCuotas = $venta->cuotas->isEmpty();
                $frecuenciaCodigo = $venta->frecuencia_cuotas ?: 'MENSUAL';
                $frecuenciaLabel = \App\Support\EstadoLabel::format($frecuenciaCodigo);
                $cuotasPreview = collect();
                if ($esVistaPreviaCuotas) {
                    $numCuotasPrev = max(1, (int) ($venta->numero_cuotas ?: 1));
                    $montoTotalPrev = (float) $venta->total;
                    $montoBasePrev = round($montoTotalPrev / $numCuotasPrev, 2);
                    $acumPrev = 0;
                    for ($n = 1; $n <= $numCuotasPrev; $n++) {
                        $montoPrev = $n === $numCuotasPrev
                            ? round($montoTotalPrev - $acumPrev, 2)
                            : $montoBasePrev;
                        $acumPrev += $montoPrev;
                        $fechaPrev = match ($frecuenciaCodigo) {
                            'SEMANAL' => now()->addDays(7 * $n),
                            'QUINCENAL' => now()->addDays(15 * $n),
                            default => now()->addMonthsNoOverflow($n),
                        };
                        $cuotasPreview->push([
                            'numero' => $n,
                            'fecha_vencimiento' => $fechaPrev,
                            'monto' => $montoPrev,
                        ]);
                    }
                }
            @endphp
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="font-heading font-bold text-sm text-finora-navy">Plan de Cuotas y Cobranzas</h3>
                        <p class="text-xs text-finora-subtle mt-0.5">
                            @if ($esVistaPreviaCuotas)
                                Fechas y montos estimados ({{ $frecuenciaLabel }}). Se guardarán al confirmar la venta.
                            @else
                                Control de vencimientos y recordatorios rápidos de cobranza.
                            @endif
                        </p>
                    </div>
                    @if ($esVistaPreviaCuotas)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-finora-royal-light text-finora-royal-dark border border-finora-royal-border whitespace-nowrap">
                            Vista previa &middot; {{ $cuotasPreview->count() }} {{ $cuotasPreview->count() === 1 ? 'cuota' : 'cuotas' }} ({{ $frecuenciaLabel }})
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                            {{ $venta->cuotas->count() }} {{ $venta->cuotas->count() === 1 ? 'cuota pactada' : 'cuotas pactadas' }} ({{ $frecuenciaLabel }})
                        </span>
                    @endif
                </div>

                @if ($esVistaPreviaCuotas)
                    <div class="overflow-x-auto -mx-2 px-2">
                        <table class="w-full min-w-[420px] text-left text-xs divide-y divide-slate-100">
                            <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase">
                                <tr>
                                    <th class="py-2.5 px-3">Cuota</th>
                                    <th class="py-2.5 px-3 whitespace-nowrap">Vencimiento estimado</th>
                                    <th class="py-2.5 px-3 text-right whitespace-nowrap">Monto estimado</th>
                                    <th class="py-2.5 px-3 text-center whitespace-nowrap">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($cuotasPreview as $cp)
                                    <tr>
                                        <td class="py-2.5 px-3 font-bold text-finora-navy whitespace-nowrap">#{{ $cp['numero'] }}</td>
                                        <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap">{{ $cp['fecha_vencimiento']->format('d/m/Y') }}</td>
                                        <td class="py-2.5 px-3 text-right font-bold text-finora-navy whitespace-nowrap">@money($cp['monto'])</td>
                                        <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border bg-slate-50 border-slate-200 text-slate-500">Por confirmar</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="overflow-x-auto -mx-2 px-2">
                        <table class="w-full min-w-[600px] text-left text-xs divide-y divide-slate-100">
                        <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase">
                            <tr>
                                <th class="py-2.5 px-3">Cuota</th>
                                <th class="py-2.5 px-3 whitespace-nowrap">Vencimiento</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Monto</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Pagado</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Saldo</th>
                                <th class="py-2.5 px-3 text-center whitespace-nowrap">Estado</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($venta->cuotas as $cuota)
                                @php
                                    $isVencida = $cuota->estado !== 'PAGADA' && $cuota->fecha_vencimiento && $cuota->fecha_vencimiento->isPast();
                                    $cuotaBadge = match(true) {
                                        $cuota->estado === 'PAGADA' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                        $isVencida => 'bg-red-50 border-red-200 text-red-700',
                                        $cuota->estado === 'PARCIAL' => 'bg-finora-royal-light border-finora-royal-border text-finora-royal-dark',
                                        default => 'bg-amber-50 border-amber-200 text-amber-800',
                                    };
                                    $cuotaLabel = \App\Support\EstadoLabel::format($cuota->estado === 'PAGADA' ? 'PAGADA' : ($isVencida ? 'VENCIDA' : $cuota->estado));

                                    $msgRecordatorio = "*RECORDATORIO DE PAGO*\n"
                                        . "Hola *{$venta->cliente->nombre}*, te escribo para recordarte sobre tu cuota pendiente:\n\n"
                                        . "📌 *Venta #{$venta->id} - Cuota #{$cuota->numero}*\n"
                                        . "💰 *Monto pendiente:* " . \App\Support\FormateadorMoneda::format($cuota->saldo_pendiente) . "\n"
                                        . "🗓️ *Vencimiento:* " . ($cuota->fecha_vencimiento ? $cuota->fecha_vencimiento->format('d/m/Y') : 'Inmediato') . "\n\n"
                                        . "📲 Puedes pagar fácilmente mediante *QR Simple* al instante.\n"
                                        . "¡Agradezco mucho tu puntualidad! ✨";
                                    $urlWaCuota = $clienteTel
                                        ? "https://wa.me/{$clienteTel}?text=" . rawurlencode($msgRecordatorio)
                                        : "https://wa.me/?text=" . rawurlencode($msgRecordatorio);
                                @endphp
                                <tr class="{{ $isVencida ? 'bg-red-50/30' : '' }}">
                                    <td class="py-3 px-3 font-bold text-finora-navy whitespace-nowrap">#{{ $cuota->numero }}</td>
                                    <td class="py-3 px-3 text-slate-600 whitespace-nowrap">
                                        {{ $cuota->fecha_vencimiento ? $cuota->fecha_vencimiento->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-medium text-slate-600 whitespace-nowrap">@money($cuota->monto)</td>
                                    <td class="py-3 px-3 text-right font-medium text-emerald-700 whitespace-nowrap">@money($cuota->monto_pagado)</td>
                                    <td class="py-3 px-3 text-right font-bold whitespace-nowrap {{ $cuota->saldo_pendiente > 0 ? 'text-red-600' : 'text-slate-400' }}">
                                        @money($cuota->saldo_pendiente)
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $cuotaBadge }}">
                                            {{ $cuotaLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        @if ($cuota->saldo_pendiente > 0)
                                            <a href="{{ $urlWaCuota }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white rounded-lg text-[11px] font-bold transition-colors" title="Recordatorio WhatsApp">
                                                <span class="material-symbols-outlined text-[15px]">chat</span>
                                                <span>Recordar</span>
                                            </a>
                                        @else
                                            <span class="text-emerald-600 font-bold text-[11px] inline-flex items-center gap-0.5">
                                                <span class="material-symbols-outlined text-sm">check</span> Al día
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-finora-subtle">No se han registrado cuotas para esta venta.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        @endif

        {{-- Historial de Pagos (abajo, ancho completo) --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3">
            <h3 class="font-heading font-bold text-sm text-finora-navy border-b border-slate-100 pb-2.5">Historial de Pagos</h3>
            @if ($venta->pagos->isEmpty())
                <p class="text-xs text-finora-subtle py-3 text-center">No hay pagos registrados para esta venta.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($venta->pagos as $p)
                        <div class="text-xs p-3 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-start gap-3">
                            <div class="min-w-0">
                                <span class="font-bold text-finora-navy block whitespace-nowrap">@money($p->monto)</span>
                                <span class="text-[11px] text-finora-subtle block mt-0.5">
                                    {{ $p->metodo }} &bull; {{ $p->fecha ? $p->fecha->format('d/m/Y H:i') : '' }}
                                </span>
                                @if ($p->observacion)
                                    <span class="text-[11px] text-slate-500 italic block mt-0.5 truncate" title="{{ $p->observacion }}">{{ $p->observacion }}</span>
                                @endif
                            </div>
                            <span class="shrink-0 whitespace-nowrap px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->estado === 'REGISTRADO' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                {{ \App\Support\EstadoLabel::format($p->estado) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    @if ($venta->estado === 'BORRADOR')
        <!-- Modal In-App de Confirmación con Resumen Previo (Doble Aprobación) -->
        <div id="modalConfirmarVenta" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">verified</span>
                        </div>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-slate-900">Confirmación de Venta #{{ $venta->id }}</h3>
                            <p class="text-xs text-slate-400">Verifica los detalles antes de aplicar la salida de inventario.</p>
                        </div>
                    </div>
                    <button type="button" class="btnCloseModal text-slate-400 hover:text-slate-600 p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Resumen Financiero y Cliente -->
                <div class="bg-slate-50 rounded-2xl p-4 space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Cliente:</span>
                        <strong class="text-slate-800">{{ $venta->cliente->persona->nombre }} {{ $venta->cliente->persona->apellido }}</strong>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Modalidad:</span>
                        <span class="font-bold text-slate-700">
                            {{ $venta->forma_pago === 'CREDITO' ? "Crédito ({$venta->numero_cuotas} cuotas)" : "Al Contado ({$venta->metodo_pago})" }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-200/80">
                        <span class="font-bold text-slate-700">Total de la Venta:</span>
                        <span class="font-heading font-black text-emerald-600 text-sm">Bs {{ number_format($venta->total, 2) }}</span>
                    </div>
                </div>

                <!-- Impacto en Inventario -->
                <div class="space-y-2 text-xs">
                    <span class="font-bold text-slate-700 uppercase tracking-wider text-[11px] block">Impacto en Inventario (Salida de Almacén)</span>
                    <div class="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                        @foreach ($venta->detalles as $det)
                            @php
                                $stockFisico = (int) \App\Models\MovimientoInventario::where('producto_id', $det->producto_id)->sum('cantidad');
                                $hayStock = $stockFisico >= $det->cantidad;
                            @endphp
                            <div class="flex items-center justify-between p-2 rounded-xl {{ $hayStock ? 'bg-slate-50' : 'bg-red-50 border border-red-200' }}">
                                <div class="truncate mr-2">
                                    <span class="font-bold text-slate-800 block truncate">{{ $det->producto->nombre }}</span>
                                    <span class="text-[10px] text-slate-400">Stock actual: {{ $stockFisico }} un.</span>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-bold text-slate-900 block">-{{ $det->cantidad }} un.</span>
                                    @if ($hayStock)
                                        <span class="text-[10px] font-bold text-emerald-600">✓ Disponible</span>
                                    @else
                                        <span class="text-[10px] font-bold text-red-600">⚠️ Faltan {{ $det->cantidad - $stockFisico }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" class="btnCloseModal px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <form action="{{ route('panel.ventas.confirmar', $venta) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors cursor-pointer inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span>Sí, Confirmar y Aplicar Salida</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Descartar Borrador -->
        <div id="modalDescartarBorrador" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                <div class="flex items-center gap-3 text-red-600">
                    <div class="w-10 h-10 rounded-2xl bg-red-50 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">delete</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-slate-900">¿Descartar Venta en Borrador?</h3>
                        <p class="text-xs text-slate-400">Esta acción eliminará el registro de la venta #{{ $venta->id }}.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" class="btnCloseModal px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <form action="{{ route('panel.ventas.destroy', $venta) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-colors cursor-pointer">
                            Sí, Eliminar Borrador
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if ($venta->estado === 'CONFIRMADA' && auth()->user()?->rol === 'CONSULTOR')
        <!-- Modal Anular Venta -->
        <div id="modalAnularVenta" data-finora-modal-portal class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 opacity-0">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                <div class="flex items-center gap-3 text-amber-600">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">undo</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-sm text-slate-900">¿Anular Venta #{{ $venta->id }}?</h3>
                        <p class="text-xs text-slate-400">Se revertirá la salida de inventario y los asientos contables asociados.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" class="btnCloseModal px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <form action="{{ route('panel.ventas.anular', $venta) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-colors cursor-pointer">
                            Sí, Anular Venta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        (function () {
            const btnOpenConfirm = document.getElementById('btnOpenConfirmModal');
            const modalConfirm = document.getElementById('modalConfirmarVenta');
            const btnOpenDelete = document.getElementById('btnOpenDeleteModal');
            const modalDelete = document.getElementById('modalDescartarBorrador');
            const btnOpenAnular = document.getElementById('btnOpenAnularModal');
            const modalAnular = document.getElementById('modalAnularVenta');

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

            if (btnOpenConfirm && modalConfirm) {
                btnOpenConfirm.addEventListener('click', () => openModal(modalConfirm));
            }
            if (btnOpenDelete && modalDelete) {
                btnOpenDelete.addEventListener('click', () => openModal(modalDelete));
            }
            if (btnOpenAnular && modalAnular) {
                btnOpenAnular.addEventListener('click', () => openModal(modalAnular));
            }

            [modalConfirm, modalDelete, modalAnular].filter(Boolean).forEach((modal) => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal(modal);
                });
                modal.querySelectorAll('.btnCloseModal').forEach((btn) => {
                    btn.addEventListener('click', () => closeModal(modal));
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal(modalConfirm);
                    closeModal(modalDelete);
                    closeModal(modalAnular);
                }
            });
        })();
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>