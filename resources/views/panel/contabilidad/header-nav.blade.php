<div class="mb-5 sm:mb-6 flex flex-col md:flex-row md:items-center justify-between gap-3.5 sm:gap-4 bg-white border border-slate-100 rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-soft">
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2 mb-1.5">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cyan-50 text-[#007c91]">
                <span class="material-symbols-outlined text-xs">account_balance</span>
                Contabilidad
            </span>
            <span class="text-[11px] sm:text-xs font-medium text-slate-500">Bolivia &bull; Ley 843</span>
        </div>
        <h1 class="text-xl sm:text-3xl font-heading font-extrabold text-[#0e1b2e] tracking-tight">
            {{ $titulo ?? 'Módulo Contable' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
            {{ $subtitulo ?? 'Gestión del ciclo contable completo, libro diario, mayores y estados financieros.' }}
        </p>
    </div>

    @if(!empty($accionBoton))
        <div class="shrink-0 flex flex-wrap items-center gap-2">
            {!! $accionBoton !!}
        </div>
    @endif
</div>
