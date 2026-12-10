@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navegación de paginación" class="flex items-center justify-between gap-2">
        {{-- Vista Móvil --}}
        <div class="flex flex-1 items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-4 py-2 text-xs font-semibold text-slate-400 bg-white border border-slate-200/80 rounded-full cursor-not-allowed">
                    Anterior
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center gap-1 px-4 py-2 text-xs font-bold text-[#0e1b2e] bg-white border border-slate-200/80 rounded-full hover:bg-cyan-50 hover:text-[#008da2] transition-colors">
                    Anterior
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center gap-1 px-4 py-2 text-xs font-bold text-[#0e1b2e] bg-white border border-slate-200/80 rounded-full hover:bg-cyan-50 hover:text-[#008da2] transition-colors">
                    Siguiente
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-4 py-2 text-xs font-semibold text-slate-400 bg-white border border-slate-200/80 rounded-full cursor-not-allowed">
                    Siguiente
                </span>
            @endif
        </div>

        {{-- Vista Escritorio (minimalista, sin texto "Showing X to Y of Z results") --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-end">
            <div class="inline-flex items-center gap-1 bg-white p-1 rounded-full border border-slate-200/80 shadow-2xs">
                {{-- Anterior --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Anterior" class="w-8 h-8 inline-flex items-center justify-center rounded-full text-slate-300 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior"
                       class="w-8 h-8 inline-flex items-center justify-center rounded-full text-slate-600 hover:bg-cyan-50 hover:text-[#008da2] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </a>
                @endif

                {{-- Páginas --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="px-2 text-xs font-semibold text-slate-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="w-8 h-8 inline-flex items-center justify-center rounded-full text-xs font-extrabold bg-[#00c1de] text-white shadow-2xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ir a la página {{ $page }}"
                                   class="w-8 h-8 inline-flex items-center justify-center rounded-full text-xs font-bold text-slate-600 hover:bg-slate-100 hover:text-[#0e1b2e] transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Siguiente --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Siguiente"
                       class="w-8 h-8 inline-flex items-center justify-center rounded-full text-slate-600 hover:bg-cyan-50 hover:text-[#008da2] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Siguiente" class="w-8 h-8 inline-flex items-center justify-center rounded-full text-slate-300 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
