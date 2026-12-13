<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Registrar Pago</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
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
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Registrar Pago</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Registrar Pago</h1>
                <p class="text-xs text-slate-500 mt-0.5">Registra un abono o cancelación de saldo pendiente.</p>
            </div>
            <a href="{{ route('panel.pagos.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-soft">

            <form action="{{ route('panel.pagos.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="venta_id" class="block text-xs font-bold text-[#0e1b2e] mb-1">Venta a pagar <span class="text-rose-500">*</span></label>
                    <select id="venta_id" name="venta_id" required class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                        <option value="">Seleccionar venta pendiente...</option>
                        @foreach ($ventasConSaldo as $v)
                            <option value="{{ $v->id }}" {{ (old('venta_id', $ventaSeleccionada?->id) == $v->id) ? 'selected' : '' }}>
                                Venta #{{ $v->id }} &bull; {{ $v->cliente->persona->nombre }} {{ $v->cliente->persona->apellido }} (Saldo: @money($v->saldo_pendiente))
                            </option>
                        @endforeach
                    </select>
                    @error('venta_id') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="monto" class="block text-xs font-bold text-[#0e1b2e] mb-1">Monto (Bs) <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" min="0.01" id="monto" name="monto" value="{{ old('monto', $ventaSeleccionada?->saldo_pendiente) }}" required class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-extrabold text-[#008da2] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                        @error('monto') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="metodo" class="block text-xs font-bold text-[#0e1b2e] mb-1">Método de pago <span class="text-rose-500">*</span></label>
                        <select id="metodo" name="metodo" required class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                            <option value="EFECTIVO" {{ old('metodo') === 'EFECTIVO' ? 'selected' : '' }}>Efectivo</option>
                            <option value="TRANSFERENCIA" {{ old('metodo') === 'TRANSFERENCIA' ? 'selected' : '' }}>Transferencia bancaria</option>
                            <option value="QR" {{ old('metodo') === 'QR' ? 'selected' : '' }}>Pago QR</option>
                            <option value="TARJETA" {{ old('metodo') === 'TARJETA' ? 'selected' : '' }}>Tarjeta</option>
                            <option value="OTRO" {{ old('metodo') === 'OTRO' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('metodo') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <details class="pt-2 border-t border-slate-100" {{ old('observacion') ? 'open' : '' }}>
                    <summary class="list-none cursor-pointer text-xs font-bold text-slate-500 hover:text-[#0e1b2e] inline-flex items-center gap-1.5 select-none">
                        <span class="material-symbols-outlined text-[16px] text-[#008da2]">notes</span>
                        <span>Agregar comprobante u observación</span>
                    </summary>
                    <div class="pt-3">
                        <input type="text" id="observacion" name="observacion" value="{{ old('observacion') }}" placeholder="N° de transferencia, recibo, etc." class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    </div>
                </details>

                <!-- Alerta interactiva de validación -->
                <div id="form-validation-alert" class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900">
                    <p class="font-bold mb-1">Completa los campos obligatorios:</p>
                    <ul id="missing-fields-list" class="list-disc list-inside space-y-0.5 text-amber-800"></ul>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                    <a href="{{ route('panel.pagos.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-bounce px-6 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-heading font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Guardar Pago
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
