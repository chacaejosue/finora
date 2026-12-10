@php
    $flujoContable = [
        ['pattern' => 'contabilidad.plan-cuentas*', 'route' => 'contabilidad.plan-cuentas', 'label' => 'Plan de Cuentas'],
        ['pattern' => 'contabilidad.balance-apertura*', 'route' => 'contabilidad.balance-apertura', 'label' => 'Balance Apertura'],
        ['pattern' => 'contabilidad.libro-diario*', 'route' => 'contabilidad.libro-diario', 'label' => 'Libro Diario'],
        ['pattern' => 'contabilidad.libro-mayor*', 'route' => 'contabilidad.libro-mayor', 'label' => 'Libro Mayor'],
        ['pattern' => 'contabilidad.sumas-saldos*', 'route' => 'contabilidad.sumas-saldos', 'label' => 'Sumas y Saldos'],
        ['pattern' => 'contabilidad.estados-financieros*', 'route' => 'contabilidad.estados-financieros', 'label' => 'Estados Financieros'],
        ['pattern' => 'contabilidad.kardex-valorado*', 'route' => 'contabilidad.kardex-valorado', 'label' => 'Kardex Valorado'],
        ['pattern' => 'contabilidad.periodos*', 'route' => 'contabilidad.periodos', 'label' => 'Períodos Contables'],
    ];

    $indiceActualFlujo = null;
    foreach ($flujoContable as $idx => $paso) {
        if (request()->routeIs($paso['pattern'])) {
            $indiceActualFlujo = $idx;
            break;
        }
    }
    $pasoAnterior = ($indiceActualFlujo !== null && $indiceActualFlujo > 0) ? $flujoContable[$indiceActualFlujo - 1] : null;
    $pasoSiguiente = ($indiceActualFlujo !== null && isset($flujoContable[$indiceActualFlujo + 1]))
        ? $flujoContable[$indiceActualFlujo + 1]
        : ['route' => 'panel.reportes.index', 'label' => 'Reportes'];
@endphp

<div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="min-w-0">
        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#0e1b2e] tracking-tight">
            {{ $titulo ?? 'Módulo Contable' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            {{ $subtitulo ?? 'Gestión del ciclo contable completo.' }}
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0 print:hidden">
        @if($indiceActualFlujo !== null)
            @if($pasoAnterior)
                <a href="{{ route($pasoAnterior['route']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600 transition-colors whitespace-nowrap" title="Anterior: {{ $pasoAnterior['label'] }}">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>{{ $pasoAnterior['label'] }}</span>
                </a>
            @endif
        @endif

        @if(!empty($accionBoton))
            {!! $accionBoton !!}
        @endif

        @if($indiceActualFlujo !== null)
            <a href="{{ route($pasoSiguiente['route']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white border border-slate-200 hover:border-[#00c1de] text-xs font-bold text-[#007c91] hover:bg-cyan-50/60 transition-colors whitespace-nowrap">
                <span>{{ $pasoSiguiente['label'] }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        @endif
    </div>
</div>
