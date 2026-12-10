<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Editar Cuenta Contable</title>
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
            <a class="inline-flex items-center gap-3 group" href="{{ route('panel.index') }}">
                <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-lg font-extrabold tracking-tight text-finora-navy leading-tight">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-0.5 tracking-wide">Plan de Cuentas</span>
                </div>
            </a>
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-finora-navy tracking-tight">Editar Cuenta</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Código <span class="font-mono font-bold text-finora-navy">{{ $cuenta->codigo }}</span> · Nivel {{ $cuenta->nivel }} · {{ $cuenta->tipo }}
                </p>
            </div>
            <a href="{{ route('contabilidad.plan-cuentas') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors self-start sm:self-auto">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Volver
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('contabilidad.plan-cuentas.update', $cuenta) }}" method="POST" class="bg-white rounded-3xl border border-slate-100 shadow-soft p-6 sm:p-8 space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="editNombre" class="block text-xs font-bold text-slate-700 mb-1.5">Nombre de la Cuenta <span class="text-rose-500">*</span></label>
                <input id="editNombre" type="text" name="nombre" value="{{ old('nombre', $cuenta->nombre) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-xs font-medium text-finora-navy focus:border-finora-cyan outline-none"/>
            </div>

            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 {{ ($cuenta->hijos_count > 0 || $cuenta->detalles_asiento_count > 0) ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }}">
                <input type="checkbox" name="permite_movimiento" value="1"
                       @checked(old('permite_movimiento', $cuenta->permite_movimiento))
                       @disabled($cuenta->hijos_count > 0 || $cuenta->detalles_asiento_count > 0)
                       class="rounded border-slate-300 text-finora-cyan"/>
                <span>Cuenta imputable (permite movimientos directos)</span>
            </label>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('contabilidad.plan-cuentas') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-full text-xs font-bold bg-gradient-to-r from-finora-cyan to-[#00b0cc] text-finora-navy shadow-sm hover:shadow-md transition-all cursor-pointer">
                    Actualizar Cuenta
                </button>
            </div>
        </form>
    </main>

    @include('partials.panel-footer')
</body>
</html>
