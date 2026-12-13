<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Finora | Nota de Venta #{{ str_pad((string) $venta->id, 5, '0', STR_PAD_LEFT) }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f3f7fb;
            color: #0e1b2e;
        }
        .receipt-stripe {
            background: linear-gradient(90deg, #0238b8 0%, #015ede 38%, #0096fa 70%, #00c2c3 100%);
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            #comprobanteCard {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="min-h-screen antialiased py-6 px-4 sm:py-10">
    @php
        $numeroComprobante = 'NV-' . str_pad((string) $venta->id, 5, '0', STR_PAD_LEFT);
        $clienteNombre = trim(($venta->cliente?->persona?->nombre ?? '') . ' ' . ($venta->cliente?->persona?->apellido ?? '')) ?: ($venta->cliente?->nombre_completo ?? 'Cliente');
        $clienteTelRaw = $venta->cliente?->telefono ?? $venta->cliente?->persona?->telefono ?? '';
        $clienteTelWa = preg_replace('/[^0-9]/', '', (string) $clienteTelRaw);
        if (strlen($clienteTelWa) === 8) {
            $clienteTelWa = '591' . $clienteTelWa;
        }
        $fechaTexto = $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
        $esCredito = $venta->forma_pago === 'CREDITO';
        $modalidadTexto = $esCredito
            ? "Crédito ({$venta->numero_cuotas} " . ($venta->numero_cuotas == 1 ? 'cuota' : 'cuotas') . ")"
            : 'Contado';
        $estadoTexto = \App\Support\EstadoLabel::format($venta->estado);
        $subtotalBruto = (float) $venta->detalles->sum('subtotal');
        $descuentoMonto = (float) ($venta->descuento ?? 0);
        $totalMonto = (float) $venta->total;
        $pagadoMonto = (float) ($venta->total_pagado ?? 0);
        $saldoMonto = (float) ($venta->saldo_pendiente ?? 0);

        $lineasWa = [
            "FINORA - NOTA DE VENTA {$numeroComprobante}",
            "Hola {$clienteNombre}, gracias por tu compra.",
            "",
            "Fecha: {$fechaTexto}",
            "Detalle:",
        ];
        foreach ($venta->detalles as $det) {
            $lineasWa[] = " • {$det->cantidad}x {$det->producto->nombre} — " . \App\Support\FormateadorMoneda::format($det->subtotal);
        }
        if ($descuentoMonto > 0) {
            $lineasWa[] = "Descuento: -" . \App\Support\FormateadorMoneda::format($descuentoMonto);
        }
        $lineasWa[] = "TOTAL: " . \App\Support\FormateadorMoneda::format($totalMonto);
        $lineasWa[] = "Pago: {$modalidadTexto}";
        if ($esCredito) {
            $lineasWa[] = "Abonado: " . \App\Support\FormateadorMoneda::format($pagadoMonto);
            $lineasWa[] = "Saldo pendiente: " . \App\Support\FormateadorMoneda::format($saldoMonto);
        }
        $lineasWa[] = "";
        $lineasWa[] = "Comprobante interno — No válido como factura ni para crédito fiscal.";
        $waText = implode("\n", $lineasWa);
        $waUrl = $clienteTelWa
            ? "https://wa.me/{$clienteTelWa}?text=" . rawurlencode($waText)
            : "https://wa.me/?text=" . rawurlencode($waText);

        $receiptData = [
            'logoUrl' => asset('images/branding/finora-isotipo.svg'),
            'empresa' => $empresa['razon_social'],
            'ciudad' => $empresa['ciudad'],
            'whatsapp' => $empresa['whatsapp_telefono'],
            'numero' => $numeroComprobante,
            'fecha' => $fechaTexto,
            'estado' => $estadoTexto,
            'cliente' => $clienteNombre,
            'clienteTel' => $clienteTelRaw ?: '',
            'modalidad' => $modalidadTexto,
            'esCredito' => $esCredito,
            'pedidoId' => $venta->pedido?->id,
            'items' => $venta->detalles->map(fn ($det) => [
                'cantidad' => (int) $det->cantidad,
                'nombre' => (string) $det->producto->nombre,
                'unitario' => \App\Support\FormateadorMoneda::format($det->precio_unitario ?? ($det->cantidad > 0 ? $det->subtotal / $det->cantidad : 0)),
                'subtotal' => \App\Support\FormateadorMoneda::format($det->subtotal),
            ])->values()->all(),
            'subtotal' => \App\Support\FormateadorMoneda::format($subtotalBruto),
            'descuento' => $descuentoMonto > 0 ? '-' . \App\Support\FormateadorMoneda::format($descuentoMonto) : null,
            'total' => \App\Support\FormateadorMoneda::format($totalMonto),
            'pagado' => \App\Support\FormateadorMoneda::format($pagadoMonto),
            'saldo' => \App\Support\FormateadorMoneda::format($saldoMonto),
            'aviso' => 'Comprobante interno · No válido como factura ni para crédito fiscal',
            'waText' => $waText,
            'waUrl' => $waUrl,
            'fileName' => "finora-nota-venta-{$venta->id}.png",
        ];
    @endphp

    <div class="mx-auto max-w-2xl space-y-5">
        {{-- Barra de acciones (oculta al imprimir/guardar PDF) --}}
        <div class="no-print flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('panel.ventas.show', $venta) }}"
               class="inline-flex items-center gap-1.5 self-start rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:border-finora-royal hover:text-finora-royal transition-colors shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Volver a la venta</span>
            </a>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btnDescargarPng"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-finora-royal hover:bg-finora-royal-dark px-3.5 py-2 text-xs font-bold text-white shadow-xs transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    <span>Guardar imagen</span>
                </button>

                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:border-[#008da2] hover:text-[#008da2] px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Imprimir / PDF</span>
                </button>

                <button type="button" id="btnCompartirWa"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">share</span>
                    <span>WhatsApp</span>
                </button>
            </div>
        </div>

        {{-- Tarjeta del comprobante --}}
        <article id="comprobanteCard" class="animate-fade-in-up overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl print:animate-none">
            <div class="receipt-stripe h-2 w-full"></div>

            <div class="p-6 sm:p-8 space-y-6">
                {{-- Encabezado --}}
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between border-b border-slate-100 pb-5">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-finora-royal-light/70 p-2 shrink-0">
                            <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-full w-auto object-contain"/>
                        </div>
                        <div>
                            <h1 class="text-xl font-extrabold tracking-tight text-[#0e1b2e]">{{ $empresa['razon_social'] }}</h1>
                            <p class="text-xs font-medium text-slate-500">
                                {{ $empresa['ciudad'] }}
                                @if (!empty($empresa['whatsapp_telefono']))
                                    &bull; WhatsApp: {{ $empresa['whatsapp_telefono'] }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="sm:text-right">
                        <span class="inline-block rounded-full bg-finora-royal-light px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-finora-royal-deep">
                            Nota de Venta
                        </span>
                        <p class="mt-1.5 text-lg font-extrabold text-[#0e1b2e] tabular-nums">{{ $numeroComprobante }}</p>
                        <p class="text-xs text-slate-500">{{ $fechaTexto }}</p>
                    </div>
                </div>

                {{-- Datos del cliente y modalidad --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 rounded-2xl bg-slate-50/80 border border-slate-100 p-4 text-xs">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Cliente</span>
                        <strong class="mt-0.5 block text-sm font-bold text-[#0e1b2e]">{{ $clienteNombre }}</strong>
                        @if ($clienteTelRaw)
                            <span class="text-slate-500">Tel: {{ $clienteTelRaw }}</span>
                        @endif
                    </div>
                    <div class="sm:text-right">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Modalidad de pago</span>
                        <strong class="mt-0.5 block text-sm font-bold text-[#0e1b2e]">{{ $modalidadTexto }}</strong>
                        <span class="text-slate-500">
                            Estado: {{ $estadoTexto }}
                            @if ($venta->pedido)
                                &bull; Pedido #{{ $venta->pedido->id }}
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Detalle de productos --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="pb-2.5 pr-3">Producto</th>
                                <th class="pb-2.5 px-2 text-center whitespace-nowrap">Cant.</th>
                                <th class="pb-2.5 px-2 text-right whitespace-nowrap">P. Unit.</th>
                                <th class="pb-2.5 pl-2 text-right whitespace-nowrap">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($venta->detalles as $det)
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-[#0e1b2e]">{{ $det->producto->nombre }}</td>
                                    <td class="py-3 px-2 text-center font-bold text-slate-700 whitespace-nowrap">{{ $det->cantidad }}</td>
                                    <td class="py-3 px-2 text-right text-slate-500 whitespace-nowrap">
                                        @money($det->precio_unitario ?? ($det->cantidad > 0 ? $det->subtotal / $det->cantidad : 0))
                                    </td>
                                    <td class="py-3 pl-2 text-right font-bold text-[#0e1b2e] whitespace-nowrap">
                                        @money($det->subtotal)
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Totales --}}
                <div class="rounded-2xl border border-finora-royal-border/80 bg-finora-royal-light/40 p-4 space-y-2 text-xs">
                    @if ($descuentoMonto > 0)
                        <div class="flex items-center justify-between gap-3 text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-semibold whitespace-nowrap">@money($subtotalBruto)</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-emerald-700">
                            <span>Descuento</span>
                            <span class="font-semibold whitespace-nowrap">-@money($descuentoMonto)</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-3 {{ $descuentoMonto > 0 ? 'border-t border-finora-royal-border/70 pt-2' : '' }}">
                        <span class="text-sm font-extrabold text-[#0e1b2e]">Total</span>
                        <span class="text-xl font-black text-finora-royal-deep whitespace-nowrap">@money($totalMonto)</span>
                    </div>
                    @if ($esCredito)
                        <div class="flex items-center justify-between gap-3 border-t border-finora-royal-border/70 pt-2 text-slate-600">
                            <span>Abonado a la fecha</span>
                            <span class="font-bold text-emerald-700 whitespace-nowrap">@money($pagadoMonto)</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-slate-600">
                            <span>Saldo pendiente</span>
                            <span class="font-bold text-[#0e1b2e] whitespace-nowrap">@money($saldoMonto)</span>
                        </div>
                    @endif
                </div>

                {{-- Pie legal claro --}}
                <div class="border-t border-dashed border-slate-200 pt-4 text-center space-y-1">
                    <p class="text-xs font-bold text-[#0e1b2e]">¡Gracias por tu compra!</p>
                    <p class="text-[11px] font-medium text-slate-500">
                        Comprobante interno &middot; No válido como factura ni para crédito fiscal
                    </p>
                </div>
            </div>
        </article>
    </div>

    <script>
        const receiptData = @json($receiptData);

        function wrapText(ctx, text, maxWidth) {
            const words = String(text || '').split(/\s+/);
            const lines = [];
            let current = '';
            for (const word of words) {
                const candidate = current ? current + ' ' + word : word;
                if (ctx.measureText(candidate).width <= maxWidth) {
                    current = candidate;
                } else {
                    if (current) lines.push(current);
                    current = word;
                }
            }
            if (current) lines.push(current);
            return lines.length ? lines : [''];
        }

        function drawRoundedRect(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        }

        function loadLogo(url) {
            return new Promise((resolve) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = url;
            });
        }

        async function renderReceiptBlob() {
            const scale = 2;
            const W = 820;
            const pad = 48;
            const innerW = W - pad * 2;
            const tempCanvas = document.createElement('canvas');
            const mctx = tempCanvas.getContext('2d');
            mctx.font = '600 16px "Plus Jakarta Sans", system-ui, sans-serif';

            const nameColW = innerW - 280;
            const measuredItems = receiptData.items.map((item) => {
                const lines = wrapText(mctx, item.nombre, nameColW);
                return { ...item, lines, rowH: Math.max(44, lines.length * 22 + 20) };
            });

            const itemsTotalH = measuredItems.reduce((acc, it) => acc + it.rowH, 0);
            let totalsH = 66;
            if (receiptData.descuento) totalsH += 56;
            if (receiptData.esCredito) totalsH += 62;

            const H = 20 + 44 + 86 + 26 + 96 + 28 + 38 + itemsTotalH + 24 + totalsH + 28 + 74 + 44;

            const canvas = document.createElement('canvas');
            canvas.width = W * scale;
            canvas.height = H * scale;
            const ctx = canvas.getContext('2d');
            ctx.scale(scale, scale);

            // Fondo blanco con borde sutil
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, W, H);

            // Franja superior con gradiente del isotipo Finora
            const grad = ctx.createLinearGradient(0, 0, W, 0);
            grad.addColorStop(0, '#0238b8');
            grad.addColorStop(0.38, '#015ede');
            grad.addColorStop(0.7, '#0096fa');
            grad.addColorStop(1, '#00c2c3');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, W, 12);

            let y = 52;
            // Logo
            const logo = await loadLogo(receiptData.logoUrl);
            drawRoundedRect(ctx, pad, y, 56, 56, 14);
            ctx.fillStyle = '#e8f2ff';
            ctx.fill();
            if (logo) {
                const ratio = logo.width / logo.height || 1;
                const lh = 34;
                const lw = lh * ratio;
                ctx.drawImage(logo, pad + (56 - lw) / 2, y + (56 - lh) / 2, lw, lh);
            }

            // Nombre empresa
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '800 22px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.empresa, pad + 72, y + 25);
            ctx.fillStyle = '#64748b';
            ctx.font = '500 13px "Plus Jakarta Sans", system-ui, sans-serif';
            const metaLine = [receiptData.ciudad, receiptData.whatsapp ? `WhatsApp: ${receiptData.whatsapp}` : ''].filter(Boolean).join('  •  ');
            ctx.fillText(metaLine, pad + 72, y + 46);

            // Badge Nota de Venta derecha
            ctx.textAlign = 'right';
            drawRoundedRect(ctx, W - pad - 124, y - 2, 124, 24, 12);
            ctx.fillStyle = '#e8f2ff';
            ctx.fill();
            ctx.fillStyle = '#0238b8';
            ctx.textAlign = 'center';
            ctx.font = '800 10px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('NOTA DE VENTA', W - pad - 62, y + 14);

            ctx.textAlign = 'right';
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '800 20px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.numero, W - pad, y + 46);
            ctx.fillStyle = '#64748b';
            ctx.font = '500 12px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.fecha, W - pad, y + 66);

            y += 96;
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(pad, y);
            ctx.lineTo(W - pad, y);
            ctx.stroke();

            // Tarjeta cliente / pago
            y += 24;
            drawRoundedRect(ctx, pad, y, innerW, 92, 16);
            ctx.fillStyle = '#f8fafc';
            ctx.fill();
            ctx.strokeStyle = '#e2e8f0';
            ctx.stroke();

            ctx.textAlign = 'left';
            ctx.fillStyle = '#94a3b8';
            ctx.font = '700 10px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('CLIENTE', pad + 20, y + 26);
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '700 16px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.cliente, pad + 20, y + 50);
            if (receiptData.clienteTel) {
                ctx.fillStyle = '#64748b';
                ctx.font = '500 13px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(`Tel: ${receiptData.clienteTel}`, pad + 20, y + 72);
            }

            ctx.textAlign = 'right';
            ctx.fillStyle = '#94a3b8';
            ctx.font = '700 10px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('MODALIDAD DE PAGO', W - pad - 20, y + 26);
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '700 16px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.modalidad, W - pad - 20, y + 50);
            ctx.fillStyle = '#64748b';
            ctx.font = '500 13px "Plus Jakarta Sans", system-ui, sans-serif';
            const estadoExtra = [`Estado: ${receiptData.estado}`, receiptData.pedidoId ? `Pedido #${receiptData.pedidoId}` : ''].filter(Boolean).join('  •  ');
            ctx.fillText(estadoExtra, W - pad - 20, y + 72);

            // Cabecera tabla
            y += 124;
            ctx.fillStyle = '#94a3b8';
            ctx.font = '800 11px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText('PRODUCTO', pad, y);
            ctx.textAlign = 'center';
            ctx.fillText('CANT.', W - pad - 210, y);
            ctx.textAlign = 'right';
            ctx.fillText('P. UNIT.', W - pad - 110, y);
            ctx.fillText('SUBTOTAL', W - pad, y);

            y += 12;
            ctx.strokeStyle = '#cbd5e1';
            ctx.beginPath();
            ctx.moveTo(pad, y);
            ctx.lineTo(W - pad, y);
            ctx.stroke();

            // Filas productos
            measuredItems.forEach((item, idx) => {
                const startY = y;
                ctx.textAlign = 'left';
                ctx.fillStyle = '#0e1b2e';
                ctx.font = '600 15px "Plus Jakarta Sans", system-ui, sans-serif';
                item.lines.forEach((line, li) => {
                    ctx.fillText(line, pad, startY + 26 + li * 22);
                });

                ctx.textAlign = 'center';
                ctx.fillStyle = '#334155';
                ctx.font = '700 15px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(String(item.cantidad), W - pad - 210, startY + 26);

                ctx.textAlign = 'right';
                ctx.fillStyle = '#64748b';
                ctx.font = '500 14px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(item.unitario, W - pad - 110, startY + 26);

                ctx.fillStyle = '#0e1b2e';
                ctx.font = '700 15px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(item.subtotal, W - pad, startY + 26);

                y += item.rowH;
                if (idx < measuredItems.length - 1) {
                    ctx.strokeStyle = '#f1f5f9';
                    ctx.beginPath();
                    ctx.moveTo(pad, y);
                    ctx.lineTo(W - pad, y);
                    ctx.stroke();
                }
            });

            // Caja totales
            y += 24;
            drawRoundedRect(ctx, pad, y, innerW, totalsH, 16);
            ctx.fillStyle = '#edf5ff';
            ctx.fill();
            ctx.strokeStyle = '#b7d5ff';
            ctx.stroke();

            let ty = y + 26;
            if (receiptData.descuento) {
                ctx.textAlign = 'left';
                ctx.fillStyle = '#475569';
                ctx.font = '600 14px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText('Subtotal', pad + 22, ty);
                ctx.textAlign = 'right';
                ctx.fillText(receiptData.subtotal, W - pad - 22, ty);
                ty += 24;

                ctx.textAlign = 'left';
                ctx.fillStyle = '#047857';
                ctx.fillText('Descuento', pad + 22, ty);
                ctx.textAlign = 'right';
                ctx.fillText(receiptData.descuento, W - pad - 22, ty);
                ty += 16;

                ctx.strokeStyle = '#b7d5ff';
                ctx.beginPath();
                ctx.moveTo(pad + 22, ty);
                ctx.lineTo(W - pad - 22, ty);
                ctx.stroke();
                ty += 24;
            } else {
                ty += 14;
            }

            ctx.textAlign = 'left';
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '800 18px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('Total', pad + 22, ty);
            ctx.textAlign = 'right';
            ctx.fillStyle = '#0238b8';
            ctx.font = '900 24px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.total, W - pad - 22, ty + 2);

            if (receiptData.esCredito) {
                ty += 20;
                ctx.strokeStyle = '#b7d5ff';
                ctx.beginPath();
                ctx.moveTo(pad + 22, ty);
                ctx.lineTo(W - pad - 22, ty);
                ctx.stroke();
                ty += 22;

                ctx.textAlign = 'left';
                ctx.fillStyle = '#475569';
                ctx.font = '600 13px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText('Abonado a la fecha', pad + 22, ty);
                ctx.textAlign = 'right';
                ctx.fillStyle = '#047857';
                ctx.font = '700 13px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(receiptData.pagado, W - pad - 22, ty);

                ty += 22;
                ctx.textAlign = 'left';
                ctx.fillStyle = '#475569';
                ctx.font = '600 13px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText('Saldo pendiente', pad + 22, ty);
                ctx.textAlign = 'right';
                ctx.fillStyle = '#0e1b2e';
                ctx.font = '700 13px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.fillText(receiptData.saldo, W - pad - 22, ty);
            }

            // Pie legal
            y += totalsH + 34;
            ctx.setLineDash([5, 5]);
            ctx.strokeStyle = '#cbd5e1';
            ctx.beginPath();
            ctx.moveTo(pad, y);
            ctx.lineTo(W - pad, y);
            ctx.stroke();
            ctx.setLineDash([]);

            ctx.textAlign = 'center';
            ctx.fillStyle = '#0e1b2e';
            ctx.font = '700 14px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('¡Gracias por tu compra!', W / 2, y + 28);
            ctx.fillStyle = '#64748b';
            ctx.font = '500 12px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(receiptData.aviso, W / 2, y + 50);

            return new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
        }

        document.getElementById('btnDescargarPng')?.addEventListener('click', async () => {
            const blob = await renderReceiptBlob();
            if (!blob) return;
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = receiptData.fileName;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });

        document.getElementById('btnCompartirWa')?.addEventListener('click', async () => {
            try {
                const blob = await renderReceiptBlob();
                if (blob && navigator.canShare) {
                    const file = new File([blob], receiptData.fileName, { type: 'image/png' });
                    if (navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            title: `Nota de Venta ${receiptData.numero}`,
                            text: receiptData.waText,
                            files: [file],
                        });
                        return;
                    }
                }
            } catch {
                // Fallback a enlace wa.me si se cancela o no hay soporte de archivos
            }
            window.open(receiptData.waUrl, '_blank', 'noopener,noreferrer');
        });
    </script>
</body>
</html>
