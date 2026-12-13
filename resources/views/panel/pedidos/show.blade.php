<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Pedido #{{ $pedido->id }}</title>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Ficha de Pedido</span>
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
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-4 flex items-center justify-between text-red-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row md:items-start justify-between gap-6">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-heading text-2xl font-extrabold text-finora-navy">
                        Pedido #{{ $pedido->id }}
                    </h1>
                    @php
                        $badgeStyle = match($pedido->estado) {
                            'COMPLETADO' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                            'LISTO_ENTREGA' => 'bg-cyan-50 border-cyan-200 text-cyan-800',
                            'RESERVADO' => 'bg-finora-royal-light border-finora-royal-border text-finora-royal-dark',
                            'PENDIENTE_ABASTECIMIENTO' => 'bg-amber-50 border-amber-200 text-amber-800',
                            'CANCELADO' => 'bg-red-50 border-red-200 text-red-700',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                    @endphp
                     <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeStyle }} dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200">
                        {{ \App\Support\EstadoLabel::format($pedido->estado) }}
                    </span>
                </div>
                <p class="text-xs text-finora-subtle mt-1">
                     Cliente: <strong class="text-finora-navy">{{ $pedido->cliente->persona->nombre }} {{ $pedido->cliente->persona->apellido }}</strong> &bull; Registrado el {{ $pedido->fecha ? $pedido->fecha->format('d/m/Y H:i') : '-' }} &bull; Teléfono: <strong class="text-finora-navy">{{ $pedido->cliente->persona->telefono ?? 'No registrado' }}</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($pedido->estado === 'PENDIENTE')
                    <form action="{{ route('panel.pedidos.reservar', $pedido) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                            <span>Verificar y reservar stock</span>
                        </button>
                    </form>
                @elseif ($pedido->estado === 'PENDIENTE_ABASTECIMIENTO')
                    @php $totalReservadoPedido = (int) $pedido->detalles->sum('cantidad_reservada'); @endphp
                    <form action="{{ route('panel.pedidos.reservar', $pedido) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">refresh</span>
                            <span>Reintentar reserva de stock</span>
                        </button>
                    </form>
                    @if ($totalReservadoPedido > 0)
                        <form action="{{ route('panel.pedidos.ajustarReservado', $pedido) }}" method="POST"
                              onsubmit="return confirm('¿Ajustar el pedido #{{ $pedido->id }} a solo las {{ $totalReservadoPedido }} unidades reservadas? Se quitarán los productos sin stock reservado.')">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 bg-white hover:bg-finora-royal-light text-finora-royal-dark border border-finora-royal-border text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">tune</span>
                                <span>Ajustar a reservado ({{ $totalReservadoPedido }})</span>
                            </button>
                        </form>
                    @endif
                @elseif (in_array($pedido->estado, ['RESERVADO', 'LISTO_ENTREGA']) && ! $pedido->venta)
                    <a href="{{ route('panel.ventas.create', ['pedido_id' => $pedido->id]) }}" class="px-4 py-2 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
                        <span>Generar Venta</span>
                    </a>
                @elseif ($pedido->venta && $pedido->venta->estado === 'BORRADOR')
                    <a href="{{ route('panel.ventas.show', $pedido->venta) }}" class="px-4 py-2 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-1.5 shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        <span>Confirmar Venta #{{ $pedido->venta->id }}</span>
                    </a>
                @endif

                @if (!in_array($pedido->estado, ['CANCELADO', 'COMPLETADO']))
                    <form action="{{ route('panel.pedidos.cambiarEstado', $pedido) }}" method="POST"
                          onsubmit="return confirm('¿Cancelar el pedido #{{ $pedido->id }} de {{ $pedido->cliente->persona->nombre }}? Se liberará el stock reservado.')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="CANCELADO">
                        <button type="submit"
                                class="px-3.5 py-2 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 text-xs font-bold rounded-xl transition-all inline-flex items-center gap-1.5 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            <span>Cancelar pedido</span>
                        </button>
                    </form>
                @endif

                @if ($pedido->venta)
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                        <span class="material-symbols-outlined text-[18px] text-emerald-600">receipt_long</span>
                        <span>Venta #{{ $pedido->venta->id }} ({{ \App\Support\EstadoLabel::format($pedido->venta->estado) }})</span>
                        <a href="{{ route('panel.ventas.show', $pedido->venta) }}" class="underline font-bold hover:text-emerald-950 ml-1">Ver venta</a>
                    </div>
                @endif

                @if ($pedido->estado === 'LISTO_ENTREGA' && $pedido->venta && $pedido->venta->estado === 'CONFIRMADA')
                    <form action="{{ route('panel.pedidos.entregar', $pedido) }}" method="POST" class="flex max-w-full flex-wrap items-end gap-2.5 rounded-xl border border-finora-royal-border bg-finora-royal-light/70 p-2.5 dark:border-slate-700 dark:bg-slate-800/70">
                        @csrf
                        @method('PATCH')
                        <label class="text-xs font-bold text-finora-royal-deep dark:text-slate-200">Recibido por
                            <input type="text" name="recibido_por" required value="{{ $pedido->cliente->persona->nombre }} {{ $pedido->cliente->persona->apellido }}" placeholder="Nombre de quien recibe" class="mt-1 w-44 rounded-xl border border-finora-royal-border bg-white px-3 py-1.5 text-xs outline-none focus:ring-2 focus:ring-finora-royal dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                        </label>
                        <label class="text-xs font-bold text-finora-royal-deep dark:text-slate-200">Observación <span class="font-normal opacity-80">(opcional)</span>
                            <input type="text" name="observaciones_entrega" placeholder="Nota de entrega" class="mt-1 w-44 rounded-xl border border-finora-royal-border bg-white px-3 py-1.5 text-xs outline-none focus:ring-2 focus:ring-finora-royal dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                        </label>
                        <button type="submit" class="px-3.5 py-1.5 bg-finora-royal hover:bg-finora-royal-dark text-white text-xs font-bold rounded-xl inline-flex items-center gap-1 shadow-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span>Registrar entrega</span>
                        </button>
                    </form>
                @elseif ($pedido->estado === 'COMPLETADO')
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        <span class="material-symbols-outlined text-[18px] text-emerald-600">task_alt</span>
                        <span>Entregado a: <strong>{{ $pedido->recibido_por ?: 'Cliente' }}</strong> {{ $pedido->fecha_entrega ? 'el '.$pedido->fecha_entrega->format('d/m/Y H:i') : '' }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-4">
            @if ($pedido->estado !== 'CANCELADO')
                @php
                    $paso1Listo = in_array($pedido->estado, ['RESERVADO', 'LISTO_ENTREGA', 'COMPLETADO']) || (bool) $pedido->venta;
                    $paso2Listo = (bool) $pedido->venta && $pedido->venta->estado === 'CONFIRMADA';
                    $paso3Listo = $pedido->estado === 'COMPLETADO';
                    $faltaStock = $pedido->estado === 'PENDIENTE_ABASTECIMIENTO';

                    $pasos = [
                        [
                            'num' => 1,
                            'titulo' => 'Revisar y reservar stock',
                            'listo' => $paso1Listo,
                            'actual' => ! $paso1Listo,
                            'alerta' => $faltaStock ? 'Falta stock' : null,
                        ],
                        [
                            'num' => 2,
                            'titulo' => 'Generar venta',
                            'listo' => $paso2Listo,
                            'actual' => $paso1Listo && ! $paso2Listo,
                            'alerta' => null,
                        ],
                        [
                            'num' => 3,
                            'titulo' => 'Entregar al cliente',
                            'listo' => $paso3Listo,
                            'actual' => $paso1Listo && $paso2Listo && ! $paso3Listo,
                            'alerta' => null,
                        ],
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pb-3 border-b border-slate-100">
                    @foreach ($pasos as $paso)
                        @php
                            if ($paso['listo']) {
                                $boxCls = 'bg-emerald-50/80 border border-emerald-200 text-emerald-800';
                                $numCls = 'bg-emerald-500 text-white';
                            } elseif ($paso['alerta']) {
                                $boxCls = 'bg-amber-50 border-2 border-amber-400 text-amber-900';
                                $numCls = 'bg-amber-500 text-white';
                            } elseif ($paso['actual']) {
                                $boxCls = 'bg-finora-royal-light border-2 border-finora-royal text-finora-royal-deep';
                                $numCls = 'bg-finora-royal text-white';
                            } else {
                                $boxCls = 'bg-slate-50 border border-slate-200 text-slate-400';
                                $numCls = 'bg-slate-200 text-slate-500';
                            }
                        @endphp
                        <div class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 {{ $boxCls }}">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-5 h-5 rounded-full text-[11px] font-extrabold flex items-center justify-center shrink-0 {{ $numCls }}">{{ $paso['listo'] ? '✓' : $paso['num'] }}</span>
                                <span class="text-xs font-bold truncate">{{ $paso['titulo'] }}</span>
                            </div>
                            @if ($paso['alerta'])
                                <span class="shrink-0 whitespace-nowrap rounded-full bg-amber-200/80 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-amber-900">{{ $paso['alerta'] }}</span>
                            @elseif ($paso['actual'])
                                <span class="shrink-0 whitespace-nowrap rounded-full bg-finora-royal px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-white">Ahora</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @php
                $yaVendido = (bool) $pedido->venta && $pedido->venta->estado === 'CONFIRMADA';
            @endphp
            <h3 class="font-heading font-bold text-sm text-finora-navy">Items del Pedido</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs divide-y divide-slate-100">
                    <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase">
                             <tr class="dark:border-slate-700">
                            <th class="py-2.5 px-3">Código</th>
                            <th class="py-2.5 px-3">Producto</th>
                            <th class="py-2.5 px-3 text-center">Cantidad Pedida</th>
                            <th class="py-2.5 px-3 text-center">{{ $yaVendido ? 'Estado' : 'Cantidad Reservada' }}</th>
                            <th class="py-2.5 px-3 text-center">Stock libre</th>
                            <th class="py-2.5 px-3 text-right">Precio Acordado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pedido->detalles as $det)
                            <tr>
                                <td class="py-2.5 px-3 font-mono text-slate-600 font-bold">{{ $det->producto->codigo }}</td>
                                <td class="py-2.5 px-3 font-bold text-finora-navy">{{ $det->producto->nombre }}</td>
                                <td class="py-2.5 px-3 text-center font-bold">{{ $det->cantidad }}</td>
                                @if ($yaVendido)
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-950/60 dark:border-emerald-700 dark:text-emerald-300">
                                            {{ $pedido->estado === 'COMPLETADO' ? 'Entregado' : 'Vendido' }}
                                        </span>
                                    </td>
                                @else
                                    <td class="py-2.5 px-3 text-center font-bold text-cyan-700 bg-cyan-50/50 dark:bg-cyan-950/70 dark:text-cyan-200 rounded">{{ $det->cantidad_reservada }}</td>
                                @endif
                                <td class="py-2.5 px-3 text-center font-bold {{ $det->producto->stock_disponible > 0 ? 'text-emerald-700 dark:text-emerald-300' : (($yaVendido || $det->cantidad_reservada >= $det->cantidad) ? 'text-slate-400 dark:text-slate-500' : 'text-red-700 dark:text-red-300') }}">{{ $det->producto->stock_disponible }}</td>
                                <td class="py-2.5 px-3 text-right text-slate-600 whitespace-nowrap">@money($det->precio_acordado)</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t border-slate-200 font-bold text-sm text-finora-navy">
                        <tr>
                             <td colspan="5" class="py-3 px-3 text-right">Total Pedido:</td>
                            <td class="py-3 px-3 text-right text-finora-royal-deep font-extrabold whitespace-nowrap">@money($pedido->total)</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($pedido->observaciones)
                @php
                    $obsLegible = preg_replace_callback(
                        '/\b(POR_CONFIRMAR|CONTADO|CREDITO|TRANSFERENCIA|EFECTIVO)\b/',
                        fn ($m) => \App\Support\EstadoLabel::format($m[1]),
                        $pedido->observaciones
                    );
                @endphp
                <div class="pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold text-finora-subtle block">Observaciones:</span>
                    <p class="text-xs text-slate-700 mt-0.5">{{ $obsLegible }}</p>
                </div>
            @endif

                 @if ($pedido->fecha_entrega)
                <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div><span class="text-finora-subtle block">Fecha de entrega:</span><strong>{{ $pedido->fecha_entrega->format('d/m/Y H:i') }}</strong></div>
                    <div><span class="text-finora-subtle block">Recibido por:</span><strong>{{ $pedido->recibido_por }}</strong></div>
                    <div><span class="text-finora-subtle block">Registró:</span><strong>{{ $pedido->entregadoPor?->persona?->nombre ?? '—' }}</strong></div>
                 </div>
             @endif
        </div>
    </main>
</body>
</html>
