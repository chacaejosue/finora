<!-- Modal minimalista horizontal de detalle de producto (Compartido entre Landing y Catálogo) -->
<style id="productModalStyles">
    #productModal {
        opacity: 0;
        transform: scale(0.96) translateY(8px);
        transition: opacity var(--finora-motion-duration, 240ms) var(--finora-motion-ease-out, cubic-bezier(0.16, 1, 0.3, 1)),
                    transform var(--finora-motion-duration, 240ms) var(--finora-motion-ease-out, cubic-bezier(0.16, 1, 0.3, 1));
    }
    #productModal[open] {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
    @starting-style {
        #productModal[open] {
            opacity: 0;
            transform: scale(0.96) translateY(8px);
        }
    }
    #productModal::backdrop {
        background-color: rgba(14, 27, 46, 0.55);
        backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity var(--finora-motion-duration, 240ms) var(--finora-motion-ease-out, cubic-bezier(0.16, 1, 0.3, 1));
    }
    #productModal[open]::backdrop {
        opacity: 1;
    }
    @starting-style {
        #productModal[open]::backdrop {
            opacity: 0;
        }
    }
    #productModal.is-closing {
        opacity: 0;
        transform: scale(0.96) translateY(6px);
        transition-timing-function: var(--finora-motion-ease-in, cubic-bezier(0.4, 0, 1, 1));
    }
    #productModal.is-closing::backdrop {
        opacity: 0;
        transition-timing-function: var(--finora-motion-ease-in, cubic-bezier(0.4, 0, 1, 1));
    }
</style>

<dialog id="productModal" aria-labelledby="modalNombre" aria-describedby="modalDesc"
        class="fixed inset-0 z-50 m-auto w-[min(95vw,48rem)] max-h-[90dvh] rounded-3xl bg-white shadow-2xl p-0 border-0 overflow-hidden">
    <div class="flex flex-col md:flex-row max-h-[90dvh] overflow-y-auto md:overflow-hidden">
        <!-- Columna Izquierda: Visor Horizontal/Cuadrado con encuadre inicial y Pan/Zoom -->
        <div id="modalImageStage" class="relative w-full md:w-[46%] h-56 sm:h-72 md:h-auto md:min-h-[400px] bg-slate-100 shrink-0 overflow-hidden flex items-center justify-center select-none" style="touch-action: pan-y;">
            <img id="modalImage" src="" alt=""
                 onerror="this.onerror=null; this.src='{{ asset('images/branding/finora-icono.webp') }}'; this.classList.remove('object-cover'); this.classList.add('object-contain', 'p-8');"
                 class="w-full h-full object-cover select-none cursor-grab origin-center will-change-transform" draggable="false"/>

            <span id="modalTag" class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#008da2] text-white font-bold text-[10px] uppercase shadow-xs z-20"></span>

            <!-- Botón cerrar visible en móvil arriba derecha -->
            <button type="button" data-close-modal
                    class="md:hidden absolute top-3.5 right-3.5 w-9 h-9 flex items-center justify-center rounded-full bg-white/95 backdrop-blur-md text-slate-700 hover:scale-105 active:scale-95 transition-all shadow-md cursor-pointer z-20" aria-label="Cerrar">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </button>

            <!-- Controles táctiles de zoom (+ / % / -) -->
            <div class="absolute bottom-3 right-3 md:bottom-7 flex items-center gap-1 bg-white/95 backdrop-blur-md rounded-full p-1 shadow-md border border-slate-200/80 z-20">
                <button id="modalZoomOut" type="button" aria-label="Alejar imagen"
                        class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 active:bg-slate-200 text-slate-700 font-bold text-base cursor-pointer transition-colors">−</button>
                <button id="modalZoomReset" type="button" aria-label="Restablecer encuadre"
                        class="min-w-[3rem] h-8 px-2 flex items-center justify-center rounded-full hover:bg-slate-100 text-[11px] font-bold text-slate-600 cursor-pointer transition-colors">100%</button>
                <button id="modalZoomIn" type="button" aria-label="Acercar imagen"
                        class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 active:bg-slate-200 text-slate-700 font-bold text-base cursor-pointer transition-colors">+</button>
            </div>
        </div>

        <!-- Columna Derecha: Información minimalista -->
        <div class="flex-1 p-5 sm:p-6 md:p-7 flex flex-col justify-between gap-4 overflow-y-auto">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="modalLinea" class="text-[11px] font-bold uppercase tracking-wider text-[#008da2]"></span>
                        <span id="modalDisponibilidad" class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"></span>
                    </div>
                    <button type="button" data-close-modal
                            class="hidden md:flex w-8 h-8 items-center justify-center rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors cursor-pointer shrink-0" aria-label="Cerrar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </button>
                </div>

                <div>
                    <h3 id="modalNombre" class="font-bold text-xl sm:text-2xl text-[#0e1b2e] leading-snug"></h3>
                    <p id="modalDesc" class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line max-h-36 sm:max-h-44 overflow-y-auto pr-1"></p>
                </div>

                <dl class="grid grid-cols-2 gap-2.5 rounded-2xl bg-slate-50 p-3.5 text-xs border border-slate-100">
                    <div>
                        <dt class="text-slate-400">Código</dt>
                        <dd id="modalCodigo" class="font-bold text-slate-900 mt-0.5"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-400">Categoría</dt>
                        <dd id="modalCategoria" class="font-bold text-slate-900 mt-0.5 truncate"></dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="flex items-baseline justify-between">
                    <span class="text-xs font-medium text-slate-400">Precio</span>
                    <div class="flex items-baseline gap-2">
                        <span id="modalPrecioOriginal" class="hidden text-xs text-slate-400 line-through"></span>
                        <span id="modalPrecio" class="text-2xl font-extrabold text-[#0e1b2e]"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button id="modalAddToCartBtn" type="button" data-add-product=""
                            class="w-full py-2.5 px-4 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-md shadow-cyan-900/15 cursor-pointer">
                        <svg class="w-4 h-4 fill-none stroke-current" viewBox="0 0 24 24">
                            <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span>Agregar al carrito</span>
                    </button>
                    <a id="modalWaLink" href="#" target="_blank" rel="noopener noreferrer"
                       class="w-full py-2.5 px-4 rounded-full bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-emerald-700 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.995.545 1.761.791 2.796.791 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.778-5.768-5.778zm0-2c4.28 0 7.768 3.488 7.768 7.778 0 4.281-3.487 7.766-7.768 7.766-1.328 0-2.597-.336-3.716-.941l-4.315 1.131 1.152-4.212c-.7-1.189-1.089-2.56-1.089-3.744 0-4.29 3.488-7.778 7.768-7.778z"/>
                        </svg>
                        <span>Consultar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</dialog>

<script>
    (function() {
        const modal = document.getElementById('productModal');
        if (!modal) return;

        // Evitar duplicar listeners cuando la navegación SPA re-ejecuta scripts fuera de <main>
        if (modal.dataset.finoraBound === 'true') {
            modal.classList.remove('is-closing');
            return;
        }
        modal.dataset.finoraBound = 'true';

        const stage = document.getElementById('modalImageStage');
        const modalImage = document.getElementById('modalImage');
        const zoomResetBtn = document.getElementById('modalZoomReset');
        const addBtn = document.getElementById('modalAddToCartBtn');

        const DEFAULT_ZOOM = 1;
        let modalZoom = DEFAULT_ZOOM;
        let panX = 0;
        let panY = 0;
        let isDragging = false;
        let isPinching = false;
        let pinchStartDist = 0;
        let pinchStartZoom = 1;
        let lastTapAt = 0;
        let hasMoved = false;
        let startX = 0;
        let startY = 0;
        let isClosing = false;

        const closeModalSmooth = () => {
            if (!modal || !modal.open || isClosing) return;
            isClosing = true;
            modal.classList.add('is-closing');
            setTimeout(() => {
                if (modal.open) modal.close();
                modal.classList.remove('is-closing');
                isClosing = false;
            }, 240);
        };

        const clampPan = () => {
            if (!stage || modalZoom <= 1) {
                panX = 0;
                panY = 0;
                return;
            }
            const maxX = (stage.clientWidth * (modalZoom - 1)) / 2;
            const maxY = (stage.clientHeight * (modalZoom - 1)) / 2;
            panX = Math.max(-maxX, Math.min(maxX, panX));
            panY = Math.max(-maxY, Math.min(maxY, panY));
        };

        const applyTransform = (animate = true) => {
            if (!modalImage) return;
            clampPan();
            modalImage.style.transition = animate ? 'transform 180ms ease-out' : 'none';
            modalImage.style.transform = `translate3d(${panX}px, ${panY}px, 0) scale(${modalZoom})`;

            const zoomed = modalZoom > 1;
            if (stage) stage.style.touchAction = zoomed ? 'none' : 'pan-y';
            modalImage.classList.toggle('cursor-zoom-in', !zoomed);
            modalImage.classList.toggle('cursor-grab', zoomed && !isDragging);
            modalImage.classList.toggle('cursor-grabbing', zoomed && isDragging);

            if (zoomResetBtn) {
                zoomResetBtn.textContent = `${Math.round(modalZoom * 100)}%`;
            }
        };

        const setZoom = (nextZoom) => {
            modalZoom = Math.max(1, Math.min(3, Number(nextZoom.toFixed(2))));
            if (modalZoom === 1) {
                panX = 0;
                panY = 0;
            }
            applyTransform(true);
        };

        document.getElementById('modalZoomIn')?.addEventListener('click', (e) => {
            e.stopPropagation();
            setZoom(modalZoom + 0.35);
        });
        document.getElementById('modalZoomOut')?.addEventListener('click', (e) => {
            e.stopPropagation();
            setZoom(modalZoom - 0.35);
        });
        zoomResetBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            panX = 0;
            panY = 0;
            setZoom(modalZoom === 1 ? DEFAULT_ZOOM : 1);
        });

        stage?.addEventListener('wheel', (e) => {
            e.preventDefault();
            setZoom(modalZoom + (e.deltaY < 0 ? 0.25 : -0.25));
        }, { passive: false });

        modalImage?.addEventListener('pointerdown', (e) => {
            if (isPinching || !e.isPrimary) return;
            if (e.button !== 0 && e.pointerType === 'mouse') return;
            isDragging = true;
            hasMoved = false;
            startX = e.clientX - panX;
            startY = e.clientY - panY;
            if (modalZoom > 1) {
                modalImage.setPointerCapture?.(e.pointerId);
                applyTransform(false);
            }
        });

        modalImage?.addEventListener('pointermove', (e) => {
            if (isPinching || !e.isPrimary || !isDragging || modalZoom <= 1) return;
            const nextX = e.clientX - startX;
            const nextY = e.clientY - startY;
            if (Math.abs(nextX - panX) > 3 || Math.abs(nextY - panY) > 3) {
                hasMoved = true;
            }
            panX = nextX;
            panY = nextY;
            applyTransform(false);
        });

        const endDrag = (e) => {
            if (!isDragging) return;
            isDragging = false;
            if (modalImage?.hasPointerCapture?.(e.pointerId)) {
                modalImage.releasePointerCapture(e.pointerId);
            }
            if (isPinching) return;
            if (!hasMoved) {
                if (e.pointerType === 'touch') {
                    const now = Date.now();
                    if (now - lastTapAt < 300) {
                        setZoom(modalZoom > 1.3 ? 1 : 2);
                        lastTapAt = 0;
                    } else {
                        lastTapAt = now;
                    }
                } else {
                    setZoom(modalZoom > 1.3 ? 1 : 2);
                }
            } else {
                applyTransform(true);
            }
        };

        modalImage?.addEventListener('pointerup', endDrag);
        modalImage?.addEventListener('pointercancel', endDrag);

        const getTouchDistance = (t1, t2) => Math.hypot(t2.clientX - t1.clientX, t2.clientY - t1.clientY);

        stage?.addEventListener('touchstart', (e) => {
            if (e.touches.length === 2) {
                isPinching = true;
                isDragging = false;
                pinchStartDist = getTouchDistance(e.touches[0], e.touches[1]);
                pinchStartZoom = modalZoom;
            }
        }, { passive: true });

        stage?.addEventListener('touchmove', (e) => {
            if (e.touches.length === 2 && isPinching && pinchStartDist > 0) {
                e.preventDefault();
                const ratio = getTouchDistance(e.touches[0], e.touches[1]) / pinchStartDist;
                modalZoom = Math.max(1, Math.min(3, Number((pinchStartZoom * ratio).toFixed(2))));
                if (modalZoom === 1) {
                    panX = 0;
                    panY = 0;
                }
                applyTransform(false);
            }
        }, { passive: false });

        stage?.addEventListener('touchend', (e) => {
            if (e.touches.length < 2 && isPinching) {
                isPinching = false;
                applyTransform(true);
            }
        }, { passive: true });

        addBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (isClosing) return;
            if (window.finoraAddProduct && addBtn.dataset.addProduct) {
                window.finoraAddProduct(addBtn);
                closeModalSmooth();
            }
        });

        window.openProductModal = function(card) {
            if (!modal || !card) return;
            isClosing = false;
            panX = 0;
            panY = 0;
            setZoom(DEFAULT_ZOOM);

            const d = card.dataset;
            modalImage.classList.remove('object-contain', 'p-8');
            modalImage.classList.add('object-cover');
            modalImage.src = d.imagen || '';
            modalImage.alt = d.nombre || '';
            document.getElementById('modalTag').textContent = d.tag || 'Natura';
            document.getElementById('modalLinea').textContent = d.linea || d.categoriaNombre || 'Natura';
            document.getElementById('modalNombre').textContent = d.nombre || '';
            document.getElementById('modalDesc').textContent = d.desc || 'Producto original Natura disponible para pedido.';
            document.getElementById('modalCodigo').textContent = d.codigo || 'No registrado';
            document.getElementById('modalCategoria').textContent = d.categoriaNombre || 'Catálogo general';

            const dispEl = document.getElementById('modalDisponibilidad');
            const hasStock = d.inStock === 'true';
            dispEl.textContent = hasStock ? 'Entrega Inmediata' : 'A Pedido';
            dispEl.className = hasStock
                ? 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700'
                : 'text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700';

            const priceNum = Number(d.precio || 0);
            document.getElementById('modalPrecio').textContent = priceNum > 0
                ? `Bs ${priceNum.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
                : 'Consultar';

            const origEl = document.getElementById('modalPrecioOriginal');
            const origNum = Number(d.precioOriginal || 0);
            if (origNum > priceNum && priceNum > 0) {
                origEl.textContent = `Bs ${origNum.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
                origEl.classList.remove('hidden');
            } else {
                origEl.classList.add('hidden');
            }

            if (addBtn) {
                addBtn.dataset.addProduct = d.id || '';
                addBtn.classList.toggle('hidden', !d.id);
            }

            document.getElementById('modalWaLink').href =
                'https://wa.me/{{ preg_replace('/\D+/', '', \App\Models\ConfiguracionEmpresa::telefonoWhatsApp()) }}?text=' +
                encodeURIComponent('¡Hola! Deseo consultar por el producto: ' + (d.nombre || '') + (d.codigo ? ' (' + d.codigo + ')' : ''));

            if (modal.open) modal.close();
            modal.classList.remove('is-closing');
            modal.showModal();
        };

        if (!window.__finoraModalDocClickBound) {
            window.__finoraModalDocClickBound = true;
            document.addEventListener('click', (e) => {
                const detailBtn = e.target.closest('[data-open-detail]');
                if (detailBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const card = detailBtn.closest('.product-item');
                    if (card) window.openProductModal?.(card);
                    return;
                }
                if (e.target.closest('[data-close-modal]')) {
                    e.preventDefault();
                    closeModalSmooth();
                }
            });
        }

        if (modal) {
            modal.addEventListener('cancel', (e) => {
                e.preventDefault();
                closeModalSmooth();
            });
            modal.addEventListener('click', (e) => {
                if (e.target !== modal || (e.clientX === 0 && e.clientY === 0)) return;
                const rect = modal.getBoundingClientRect();
                if (e.clientX < rect.left || e.clientX > rect.right ||
                    e.clientY < rect.top  || e.clientY > rect.bottom) {
                    closeModalSmooth();
                }
            });
        }
    })();
</script>
