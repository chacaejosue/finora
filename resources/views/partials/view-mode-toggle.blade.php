@php
    $gridId = $gridId ?? 'vistaGrid';
    $listId = $listId ?? 'vistaList';
    $defaultMode = $defaultMode ?? 'grid';
    $toggleUid = 'toggle_' . md5($storageKey);
@endphp
<div id="{{ $toggleUid }}" class="inline-flex items-center p-1 rounded-full bg-slate-100 border border-slate-200/70 shrink-0" role="group" aria-label="Modo de visualización">
    <button type="button" data-mode="grid"
            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer bg-white text-[#0e1b2e] shadow-2xs"
            title="Vista en cuadrícula" aria-pressed="true">
        <span class="material-symbols-outlined text-[16px]">grid_view</span>
        <span class="hidden sm:inline">Cuadrícula</span>
    </button>
    <button type="button" data-mode="list"
            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer text-slate-500 hover:text-[#0e1b2e]"
            title="Vista en lista" aria-pressed="false">
        <span class="material-symbols-outlined text-[16px]">view_list</span>
        <span class="hidden sm:inline">Lista</span>
    </button>
</div>
<script>
    (function () {
        function initToggle() {
            const container = document.getElementById(@json($toggleUid));
            const grid = document.getElementById(@json($gridId));
            const list = document.getElementById(@json($listId));
            if (!container || !grid || !list) return;

            const btnGrid = container.querySelector('[data-mode="grid"]');
            const btnList = container.querySelector('[data-mode="list"]');
            const activeCls = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer bg-white text-[#0e1b2e] shadow-2xs';
            const idleCls = 'inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer text-slate-500 hover:text-[#0e1b2e]';

            function applyMode(mode) {
                const isList = mode === 'list';
                grid.classList.toggle('hidden', isList);
                list.classList.toggle('hidden', !isList);
                btnGrid.className = !isList ? activeCls : idleCls;
                btnList.className = isList ? activeCls : idleCls;
                btnGrid.setAttribute('aria-pressed', String(!isList));
                btnList.setAttribute('aria-pressed', String(isList));
                try { window.localStorage.setItem(@json($storageKey), isList ? 'list' : 'grid'); } catch (e) {}
            }

            btnGrid.addEventListener('click', () => applyMode('grid'));
            btnList.addEventListener('click', () => applyMode('list'));

            const saved = (function () {
                try { return window.localStorage.getItem(@json($storageKey)); } catch (e) { return null; }
            })();
            applyMode(saved || @json($defaultMode));
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initToggle);
        } else {
            initToggle();
        }
    })();
</script>
