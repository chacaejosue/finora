import './landing.js';
import './pedidos-tiempo-real.js';

// Soporte para transiciones suaves nativas entre páginas (Cross-Document View Transitions)
if (!document.querySelector('meta[name="view-transition"]')) {
    const vtMeta = document.createElement('meta');
    vtMeta.name = 'view-transition';
    vtMeta.content = 'same-origin';
    document.head.appendChild(vtMeta);
}

// =========================================================================
// Precarga predictiva universal (Landing, Categorías con filtros, Ofertas y Panel)
// =========================================================================
const prefetchCache = new Map();
const nativePrefetchedUrls = new Set();
const PREFETCH_TTL_MS = 15000;
let currentNavAbortController = null;

function isDynamicNoCachePath(pathname) {
    return (
        pathname.startsWith('/panel') ||
        pathname.startsWith('/contabilidad') ||
        pathname.startsWith('/mi-cuenta') ||
        pathname.startsWith('/carrito') ||
        pathname.startsWith('/login')
    );
}

function getFreshPrefetch(urlString) {
    const entry = prefetchCache.get(urlString);
    if (!entry) return null;
    if (Date.now() - entry.ts > PREFETCH_TTL_MS) {
        prefetchCache.delete(urlString);
        return null;
    }
    return entry.html;
}

function clearPrefetchCache() {
    prefetchCache.clear();
}

function prefetchRoute(href) {
    if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
    try {
        const targetUrl = new URL(href, window.location.origin);
        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) return;
        // Nunca precargar ni cachear vistas dinámicas/transaccionales (evita datos viejos)
        if (isDynamicNoCachePath(targetUrl.pathname)) return;

        const urlString = targetUrl.href;

        // 1. Precarga en memoria (prefetchCache) con TTL corto solo para catálogo público
        if (!getFreshPrefetch(urlString)) {
            fetch(urlString, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.ok ? res.text() : null)
            .then(html => {
                if (html) {
                    prefetchCache.set(urlString, { html, ts: Date.now() });
                    if (prefetchCache.size > 40) {
                        const oldest = prefetchCache.keys().next().value;
                        prefetchCache.delete(oldest);
                    }
                }
            })
            .catch(() => {});
        }

        // 2. Precarga nativa del navegador mediante <link rel="prefetch">
        if (!nativePrefetchedUrls.has(urlString)) {
            nativePrefetchedUrls.add(urlString);

            const prefetchLink = document.createElement('link');
            prefetchLink.rel = 'prefetch';
            prefetchLink.href = urlString;
            prefetchLink.as = 'document';
            document.head.appendChild(prefetchLink);
        }
    } catch {}
}

// Activar reglas de especulación si el navegador lo soporta (Chrome / Edge)
try {
    if (HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules')) {
        const specScript = document.createElement('script');
        specScript.type = 'speculationrules';
        specScript.textContent = JSON.stringify({
            prefetch: [
                {
                    source: 'list',
                    urls: ['/categorias', '/ofertas', '/carrito'],
                    eagerness: 'moderate'
                }
            ]
        });
        document.head.appendChild(specScript);
    }
} catch {}

// Escuchar eventos de cursor y touch para precargar predictivamente
document.addEventListener('pointerenter', (e) => {
    const link = e.target.closest('a[href]');
    if (link) {
        if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-spa')) return;
        prefetchRoute(link.getAttribute('href'));
        return;
    }

    // Botones de cambio rápido de categoría y filtros
    const switchBtn = e.target.closest('[data-switch-category]');
    if (switchBtn) {
        const cat = switchBtn.getAttribute('data-switch-category');
        if (cat) {
            prefetchRoute('/categorias?categoria=' + encodeURIComponent(cat));
        }
        return;
    }

    const catFilterBtn = e.target.closest('.category-filter[data-category]');
    if (catFilterBtn && window.finoraIsServerFiltered) {
        const cat = catFilterBtn.dataset.category;
        if (cat === 'all') prefetchRoute('/categorias');
        else if (cat === 'ofertas') prefetchRoute('/ofertas');
        else if (cat === 'en-stock') prefetchRoute('/categorias?en_stock=1');
        else if (cat) prefetchRoute('/categorias?categoria=' + encodeURIComponent(cat));
    }
}, { passive: true, capture: true });

document.addEventListener('touchstart', (e) => {
    const link = e.target.closest('a[href]');
    if (link && link.target !== '_blank' && !link.hasAttribute('download')) {
        prefetchRoute(link.getAttribute('href'));
    }
}, { passive: true });

// Precarga inteligente en móviles (donde no existe hover con mouse)
function canPrefetchSafely() {
    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (!conn) return true;
    if (conn.saveData) return false;
    return conn.effectiveType !== '2g' && conn.effectiveType !== 'slow-2g';
}

let mobileViewportObserver = null;

function initMobileViewportPrefetch() {
    if (!canPrefetchSafely()) return;
    if (getFinoraRouteZone(window.location.pathname) !== 'store') return;

    const isTouchOrSmallScreen = window.matchMedia('(hover: none), (pointer: coarse)').matches || window.innerWidth < 768;

    // 1. Precarga en segundo plano (idle) de las rutas principales de la tienda
    const scheduleIdle = window.requestIdleCallback || ((cb) => setTimeout(cb, 800));
    scheduleIdle(() => {
        if (!canPrefetchSafely()) return;
        ['/', '/categorias', '/ofertas', '/carrito'].forEach((routePath, idx) => {
            setTimeout(() => prefetchRoute(routePath), idx * 180);
        });
    });

    if (!isTouchOrSmallScreen || !('IntersectionObserver' in window)) return;

    if (mobileViewportObserver) {
        mobileViewportObserver.disconnect();
    }

    let prefetchedInViewCount = 0;
    const MAX_VIEWPORT_PREFETCH = 8;

    mobileViewportObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            if (prefetchedInViewCount >= MAX_VIEWPORT_PREFETCH) return;

            const el = entry.target;
            const href = el.getAttribute('href');
            if (href && el.target !== '_blank' && !el.hasAttribute('download')) {
                prefetchedInViewCount++;
                prefetchRoute(href);
            }
        });
    }, { rootMargin: '120px 0px' });

    document.querySelectorAll('main a[href^="/"], main a[href^="' + window.location.origin + '"], nav[aria-label="Navegación móvil rápida"] a[href]').forEach((link) => {
        mobileViewportObserver.observe(link);
    });
}

window.addEventListener('finora:mobile-menu-open', () => {
    if (!canPrefetchSafely()) return;
    document.querySelectorAll('#mobileMenuDrawer a[href]').forEach((link) => {
        if (link.target !== '_blank' && !link.hasAttribute('download')) {
            prefetchRoute(link.getAttribute('href'));
        }
    });
});

window.addEventListener('finora:navigated', () => {
    initMobileViewportPrefetch();
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileViewportPrefetch);
} else {
    initMobileViewportPrefetch();
}

// Determinar zona estructural de la ruta para garantizar compatibilidad de layouts
function getFinoraRouteZone(pathname) {
    if (pathname.startsWith('/panel') || pathname.startsWith('/contabilidad')) {
        return 'panel';
    }
    if (pathname === '/login' || pathname === '/logout') {
        return 'auth';
    }
    if (pathname.startsWith('/mi-cuenta')) {
        return 'client';
    }
    // Tienda pública (landing /, /categorias, /ofertas, /carrito, confirmacion de pedido)
    return 'store';
}

// Navegación fluida e instantánea universal (Panel, Landing, Categorías, Filtros y Ofertas)
async function executeSpaNavigation(targetUrl, replaceHistory = false) {
    if (currentNavAbortController) {
        currentNavAbortController.abort();
    }
    currentNavAbortController = new AbortController();
    const signal = currentNavAbortController.signal;

    try {
        const currentZone = getFinoraRouteZone(window.location.pathname);
        const targetZone = getFinoraRouteZone(targetUrl.pathname);

        // Si se cambia entre zonas estructurales distintas o se está en auth/cliente, navegar nativamente
        if (currentZone !== targetZone || currentZone === 'auth' || currentZone === 'client') {
            window.location.href = targetUrl.href;
            return;
        }

        const shouldBypassCache = isDynamicNoCachePath(targetUrl.pathname);
        let html = shouldBypassCache ? null : getFreshPrefetch(targetUrl.href);

        if (!html) {
            const response = await fetch(targetUrl.href, {
                signal,
                cache: shouldBypassCache ? 'no-store' : 'default',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(shouldBypassCache ? { 'Cache-Control': 'no-cache' } : {}),
                }
            });

            if (!response.ok) {
                window.location.href = targetUrl.href;
                return;
            }

            html = await response.text();
            if (!shouldBypassCache) {
                prefetchCache.set(targetUrl.href, { html, ts: Date.now() });
            }
        }

        const parser = new DOMParser();
        const newDoc = parser.parseFromString(html, 'text/html');

        const currentMain = document.querySelector('main');
        const newMain = newDoc.querySelector('main');

        if (!currentMain || !newMain) {
            window.location.href = targetUrl.href;
            return;
        }

        const isCurrentPanel = (currentZone === 'panel');

        const performSwap = () => {
            document.title = newDoc.title;

            // 1. Sincronizar encabezados y menús según el entorno
            if (isCurrentPanel) {
                const currentHeader = document.querySelector('header');
                const newHeader = newDoc.querySelector('header');
                const currentNav = document.getElementById('panelNavbarContainer');
                const newNav = newDoc.getElementById('panelNavbarContainer');
                const currentDrawer = document.getElementById('panelDrawer');
                const newDrawer = newDoc.getElementById('panelDrawer');

                if (currentHeader && newHeader) currentHeader.innerHTML = newHeader.innerHTML;
                if (currentNav && newNav) currentNav.innerHTML = newNav.innerHTML;
                if (currentDrawer && newDrawer) currentDrawer.innerHTML = newDrawer.innerHTML;
            } else {
                const currentHeader = document.getElementById('mainHeader');
                const newHeader = newDoc.getElementById('mainHeader');
                if (currentHeader && newHeader) {
                    currentHeader.innerHTML = newHeader.innerHTML;
                }

                const currentBottomNav = document.querySelector('nav[aria-label="Navegación móvil rápida"]');
                const newBottomNav = newDoc.querySelector('nav[aria-label="Navegación móvil rápida"]');
                if (currentBottomNav && newBottomNav) {
                    currentBottomNav.innerHTML = newBottomNav.innerHTML;
                }

                const currentFooter = document.querySelector('footer');
                const newFooter = newDoc.querySelector('footer');
                if (currentFooter && newFooter) {
                    currentFooter.innerHTML = newFooter.innerHTML;
                }

                // Sincronizar badges del carrito tras actualizar header y barra inferior
                try {
                    const cart = JSON.parse(window.localStorage.getItem('finora-carrito') || '[]');
                    const totalQty = cart.reduce((total, item) => total + Number(item.qty || 0), 0);
                    document.querySelectorAll('#publicCartBadge').forEach(badge => {
                        badge.textContent = totalQty;
                    });
                } catch {}
            }

            // Limpiar modales portaleados al body en vistas anteriores
            document.querySelectorAll('body > [data-finora-modal-portal], body > #modalApertura, body > #modalFirmaBalance, body > #modalFirma, body > #modalConfirmarVenta, body > #modalDescartarBorrador, body > #modalAnularVenta, body > #modalConfirmarRecepcion, body > #modalCancelarCompra, body > #modalNuevaCuenta, body > #modalEditarCuenta').forEach(el => el.remove());

            // Cerrar modal de detalle si quedó abierto al navegar y asegurar que exista en el DOM si la vista destino lo incluye
            const existingProductModal = document.getElementById('productModal');
            if (existingProductModal) {
                if (existingProductModal.open) existingProductModal.close();
                existingProductModal.classList.remove('is-closing');
            } else if (!isCurrentPanel) {
                const newModalStyle = newDoc.getElementById('productModalStyles');
                const newModal = newDoc.getElementById('productModal');
                if (newModalStyle && !document.getElementById('productModalStyles')) {
                    document.head.appendChild(document.importNode(newModalStyle, true));
                }
                if (newModal) {
                    document.body.appendChild(document.importNode(newModal, true));
                }
            }

            // 2. Intercambio atómico del contenedor principal (<main>)
            currentMain.replaceWith(newMain);

            // 3. Manejo de posición de scroll
            if (targetUrl.hash) {
                const hashId = targetUrl.hash.replace('#', '');
                const targetEl = document.getElementById(hashId);
                if (targetEl) {
                    setTimeout(() => targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 60);
                } else {
                    window.scrollTo({ top: 0, behavior: 'instant' });
                }
            } else {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }

            // 4. Interceptar y ejecutar scripts de la nueva vista
            const origAddEventListener = document.addEventListener;
            const pageInitCallbacks = [];
            document.addEventListener = function(type, listener, options) {
                if (type === 'DOMContentLoaded') {
                    pageInitCallbacks.push(listener);
                } else {
                    origAddEventListener.call(document, type, listener, options);
                }
            };

            // Scripts dentro de <main>
            newMain.querySelectorAll('script').forEach((oldScript) => {
                const newScript = document.createElement('script');
                Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                newScript.textContent = oldScript.textContent;
                oldScript.parentNode.replaceChild(newScript, oldScript);
            });

            // Scripts fuera de main (ej: variables inline window.finoraCatalogProducts en categorias.blade.php o scripts de landing)
            newDoc.body.querySelectorAll('script').forEach((oldScript) => {
                if (oldScript.src && (oldScript.src.includes('/build/') || oldScript.src.includes('tailwindcss') || oldScript.src.includes('fonts.googleapis'))) return;
                if (newMain.contains(oldScript)) return;
                const newScript = document.createElement('script');
                Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                newScript.textContent = oldScript.textContent;
                document.body.appendChild(newScript);
                newScript.remove();
            });

            document.addEventListener = origAddEventListener;

            pageInitCallbacks.forEach(cb => {
                try { cb(); } catch (err) { console.error('Error inicializando vista:', err); }
            });

            // 5. Reinicializar módulos de la interfaz pública
            if (!isCurrentPanel) {
                window.finoraInitHeader?.();
                window.finoraInitLanding?.();
                window.finoraInitCatalogFilters?.();
                window.finoraInitLikes?.();
            }

            window.dispatchEvent(new CustomEvent('finora:navigated', { detail: { url: targetUrl.href } }));
        };

        // El intercambio directo evita que el navegador cree una capa de
        // composición blanca durante la navegación en modo oscuro.
        performSwap();

        if (replaceHistory) {
            window.history.replaceState({}, '', targetUrl.href);
        } else {
            window.history.pushState({}, '', targetUrl.href);
        }
    } catch (err) {
        if (err.name !== 'AbortError') {
            console.warn('Fallo en transición rápida, navegando nativo:', err);
            window.location.href = targetUrl.href;
        }
    }
}

window.finoraNavigateSpa = function(url) {
    try {
        const targetUrl = new URL(url, window.location.origin);
        return executeSpaNavigation(targetUrl, false);
    } catch {
        window.location.href = url;
    }
};

// Barra de progreso global para navegación (compatible con prefetch SPA y móvil)
const finoraNavProgress = (() => {
    let el = null;
    let trickleTimer = null;
    let hideTimer = null;
    let value = 0;
    let activeLink = null;

    function ensureEl() {
        if (!el || !document.body.contains(el)) {
            el = document.getElementById('finora-nav-progress');
            if (!el) {
                el = document.createElement('div');
                el.id = 'finora-nav-progress';
                el.setAttribute('aria-hidden', 'true');
                document.body.appendChild(el);
            }
        }
        return el;
    }

    function clearTimers() {
        if (trickleTimer) {
            window.clearInterval(trickleTimer);
            trickleTimer = null;
        }
        if (hideTimer) {
            window.clearTimeout(hideTimer);
            hideTimer = null;
        }
    }

    function render(val) {
        const bar = ensureEl();
        value = Math.max(0, Math.min(1, val));
        bar.style.transform = `scaleX(${value})`;
    }

    function clearActiveLink() {
        if (activeLink) {
            activeLink.classList.remove('finora-link-loading');
            activeLink = null;
        }
    }

    function start(link = null) {
        clearTimers();
        clearActiveLink();
        if (link) {
            activeLink = link;
            activeLink.classList.add('finora-link-loading');
        }

        const bar = ensureEl();
        bar.classList.add('is-active');
        render(0.18);

        trickleTimer = window.setInterval(() => {
            if (value < 0.85) {
                const step = value < 0.5 ? 0.1 : 0.04;
                render(value + step);
            }
        }, 180);
    }

    function done() {
        clearTimers();
        clearActiveLink();
        if (!el) return;
        render(1);
        hideTimer = window.setTimeout(() => {
            if (!el) return;
            el.classList.remove('is-active');
            window.setTimeout(() => {
                if (!el || el.classList.contains('is-active')) return;
                el.style.transform = 'scaleX(0)';
                value = 0;
            }, 220);
        }, 160);
    }

    window.addEventListener('pageshow', done);

    return { start, done };
})();

function initUniversalSpaNavigation() {
    document.addEventListener('click', async (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-spa')) return;
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

        let targetUrl;
        try {
            targetUrl = new URL(href, window.location.origin);
        } catch {
            return;
        }

        if (targetUrl.origin !== window.location.origin) return;

        const currentZone = getFinoraRouteZone(window.location.pathname);
        const targetZone = getFinoraRouteZone(targetUrl.pathname);

        // Rutas que requieren recarga completa (auth/login, logout, o cruce entre zonas de layout distintas)
        if (currentZone !== targetZone || currentZone === 'auth' || currentZone === 'client') {
            finoraNavProgress.start(link);
            return;
        }

        // Si la URL es la misma (pathname + query), ignorar o hacer scroll si tiene ancla
        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
            if (targetUrl.hash) {
                const targetEl = document.querySelector(targetUrl.hash);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.pushState(null, '', targetUrl.hash);
                }
            }
            return;
        }

        e.preventDefault();
        finoraNavProgress.start(link);
        try {
            await executeSpaNavigation(targetUrl, false);
        } finally {
            finoraNavProgress.done();
        }
    });

    window.addEventListener('popstate', async () => {
        finoraNavProgress.start();
        try {
            const targetUrl = new URL(window.location.href);
            await executeSpaNavigation(targetUrl, true);
        } catch {
            window.location.reload();
        } finally {
            finoraNavProgress.done();
        }
    });
}

initUniversalSpaNavigation();

// Delegación global para activar/desactivar usuarios (compatible con navegación SPA)
(() => {
    function cerrarModalEstadoUsuario() {
        const modal = document.getElementById('modalEstadoUsuario');
        const card = modal?.querySelector('.modal-card');
        if (!modal || !card || modal.classList.contains('hidden')) return;
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 240);
    }

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-toggle-usuario-btn]');
        if (btn) {
            e.preventDefault();
            const modal = document.getElementById('modalEstadoUsuario');
            const card = modal?.querySelector('.modal-card');
            const form = document.getElementById('formEstadoUsuario');
            const titulo = document.getElementById('estadoUsuarioTitulo');
            const msg = document.getElementById('estadoUsuarioMensaje');
            const iconWrap = document.getElementById('estadoUsuarioIconWrap');
            const submitBtn = document.getElementById('estadoUsuarioSubmit');
            if (!modal || !card || !form || !msg) return;

            const estaActivo = btn.dataset.activo !== '0';
            const nombre = btn.dataset.nombre || 'este usuario';
            const rol = btn.dataset.rol ? ` (${btn.dataset.rol})` : '';
            form.action = btn.dataset.action;

            if (estaActivo) {
                if (titulo) titulo.textContent = '¿Desactivar usuario?';
                msg.textContent = `Vas a desactivar a "${nombre}"${rol}. No podrá iniciar sesión hasta que lo reactives, pero se conservará su historial.`;
                if (iconWrap) iconWrap.className = 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
                if (submitBtn) {
                    submitBtn.textContent = 'Sí, desactivar';
                    submitBtn.className = 'px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700';
                }
            } else {
                if (titulo) titulo.textContent = '¿Activar usuario?';
                msg.textContent = `Vas a reactivar a "${nombre}"${rol}. Podrá volver a iniciar sesión con sus credenciales.`;
                if (iconWrap) iconWrap.className = 'w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0';
                if (submitBtn) {
                    submitBtn.textContent = 'Sí, activar';
                    submitBtn.className = 'px-5 py-2 rounded-full text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-emerald-600 hover:bg-emerald-700';
                }
            }

            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
            return;
        }

        if (e.target.closest('[data-close-modal-usuario]') || e.target.id === 'modalEstadoUsuario') {
            cerrarModalEstadoUsuario();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarModalEstadoUsuario();
    });
})();

const themeStorageKey = 'finora-theme-v2';
const storedTheme = window.localStorage.getItem(themeStorageKey);
let themeTransitionTimeout = null;

function applyTheme(theme, animate = false) {
    if (animate) {
        const root = document.documentElement;

        root.classList.remove(
            'theme-transitioning',
            'theme-transitioning-active',
            'theme-transition-to-dark',
            'theme-transition-to-light',
        );
        root.classList.add(
            'theme-transitioning',
            theme === 'dark' ? 'theme-transition-to-dark' : 'theme-transition-to-light',
        );

        // Registra la capa de salida antes de cambiar la paleta del documento.
        void root.offsetHeight;
    }

    document.documentElement.classList.toggle('dark', theme === 'dark');
    document.documentElement.style.colorScheme = theme;

    if (animate) {
        window.requestAnimationFrame(() => {
            document.documentElement.classList.add('theme-transitioning-active');
        });

        if (themeTransitionTimeout) {
            window.clearTimeout(themeTransitionTimeout);
        }

        themeTransitionTimeout = window.setTimeout(() => {
            document.documentElement.classList.remove(
                'theme-transitioning',
                'theme-transitioning-active',
                'theme-transition-to-dark',
                'theme-transition-to-light',
            );
            themeTransitionTimeout = null;
        }, 360);
    }
}

applyTheme(storedTheme === 'dark' ? 'dark' : 'light');
document.documentElement.classList.add('theme-ready');

// Alternar visibilidad de contraseña en el inicio de sesión.
// Se registra fuera de la inicialización del tema para que no dependa de que
// el botón de modo oscuro exista en la vista.
if (!window.__finoraPasswordToggleBound) {
    window.__finoraPasswordToggleBound = true;
    document.addEventListener('click', (e) => {
        const toggleBtn = e.target.closest('#togglePassword');
        if (!toggleBtn) {
            return;
        }

        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (!passwordInput) {
            return;
        }

        e.preventDefault();
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';

        if (eyeIcon) {
            eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
        }

        toggleBtn.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // Evitar cualquier duplicación del botón de cambio de tema (luna/sol)
    if (document.querySelector('.finora-theme-toggle:not(.hidden)')) {
        return;
    }

    const themeToggle = document.createElement('button');
    const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';

    themeToggle.type = 'button';
    themeToggle.className = 'finora-theme-toggle';
    themeToggle.setAttribute('aria-label', currentTheme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
    themeToggle.setAttribute('title', themeToggle.getAttribute('aria-label'));
    themeToggle.innerHTML = `<span class="material-symbols-outlined" aria-hidden="true">${currentTheme === 'dark' ? 'light_mode' : 'dark_mode'}</span>`;

    themeToggle.addEventListener('click', () => {
        const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
        applyTheme(nextTheme, true);
        window.localStorage.setItem(themeStorageKey, nextTheme);
        const label = nextTheme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
        themeToggle.setAttribute('aria-label', label);
        themeToggle.setAttribute('title', label);
        themeToggle.querySelector('span').textContent = nextTheme === 'dark' ? 'light_mode' : 'dark_mode';
    });

    let floatingButtons = document.getElementById('floating-buttons');

    // Helpers globales de apertura/cierre suave para modales, diálogos y desplegables
    const FINORA_MOTION_MS = 240;

    window.finoraOpenModal = (modal) => {
        const el = typeof modal === 'string' ? document.getElementById(modal) : modal;
        if (!el) return;
        if (el.parentElement !== document.body && el.hasAttribute('data-finora-modal-portal')) {
            document.body.appendChild(el);
        }
        el.classList.remove('hidden', 'is-closing');
        el.classList.add('opacity-0');
        requestAnimationFrame(() => {
            el.classList.remove('opacity-0');
            el.classList.add('opacity-100');
        });
    };

    window.finoraCloseModal = (modal) => {
        const el = typeof modal === 'string' ? document.getElementById(modal) : modal;
        if (!el || el.classList.contains('hidden')) return;
        el.classList.remove('opacity-100');
        el.classList.add('opacity-0', 'is-closing');
        setTimeout(() => {
            el.classList.add('hidden');
            el.classList.remove('is-closing');
        }, FINORA_MOTION_MS);
    };

    window.finoraCloseDialog = (dialog) => {
        const el = typeof dialog === 'string' ? document.getElementById(dialog) : dialog;
        if (!el || !el.open || el.classList.contains('is-closing')) return;
        el.classList.add('is-closing');
        setTimeout(() => {
            el.classList.remove('is-closing');
            if (el.open) el.close();
        }, FINORA_MOTION_MS);
    };

    const closeDropdownSoft = (dropdown, btn) => {
        if (!dropdown || dropdown.classList.contains('hidden') || dropdown.classList.contains('is-closing')) return;
        dropdown.classList.add('is-closing');
        btn?.setAttribute('aria-expanded', 'false');
        setTimeout(() => {
            dropdown.classList.add('hidden');
            dropdown.classList.remove('is-closing');
        }, FINORA_MOTION_MS);
    };

    // Menú desplegable de perfil de usuario en el panel
    document.addEventListener('click', (e) => {
        const btn = document.getElementById('userProfileBtn');
        const dropdown = document.getElementById('userProfileDropdown');
        if (!btn || !dropdown) return;

        if (btn.contains(e.target)) {
            const isHidden = dropdown.classList.contains('hidden') || dropdown.classList.contains('is-closing');
            if (isHidden) {
                dropdown.classList.remove('hidden', 'is-closing');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                closeDropdownSoft(dropdown, btn);
            }
        } else if (!dropdown.contains(e.target)) {
            closeDropdownSoft(dropdown, btn);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const dropdown = document.getElementById('userProfileDropdown');
            const btn = document.getElementById('userProfileBtn');
            closeDropdownSoft(dropdown, btn);
            const modalCaja = document.getElementById('modalConfirmarCaja');
            if (modalCaja && !modalCaja.classList.contains('hidden')) {
                window.cerrarModalCaja?.();
            }
            const modalObs = document.getElementById('modalObservacionesCaja');
            if (modalObs && !modalObs.classList.contains('hidden')) {
                window.cerrarModalObsCaja?.();
            }
        }
    });

    // Controladores globales del módulo Caja (compatibles con navegación SPA)
    if (!window.__finoraCajaGlobalInit) {
        window.__finoraCajaGlobalInit = true;
        let pendingCajaForm = null;

        const fmtCajaBs = (val) => 'Bs ' + Number(val || 0).toFixed(2);
        const escCajaHtml = (str) => String(str).replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        }[c]));

        const showCajaModal = (modalId) => {
            const modal = document.getElementById(modalId);
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        };

        const hideCajaModal = (modalId) => {
            const modal = document.getElementById(modalId);
            const card = modal?.querySelector('.modal-card');
            if (!modal || !card) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 240);
        };

        window.cerrarModalCaja = () => {
            pendingCajaForm = null;
            hideCajaModal('modalConfirmarCaja');
        };

        window.cerrarModalObsCaja = () => {
            hideCajaModal('modalObservacionesCaja');
        };

        window.confirmarAperturaCaja = () => {
            const form = document.getElementById('formAbrirCaja');
            if (!form || !form.reportValidity()) return;

            const monto = parseFloat(form.querySelector('[name="monto_apertura"]').value || '0');
            const obs = (form.querySelector('[name="observacion_apertura"]').value || '').trim();

            document.getElementById('confirmCajaIconWrap').className = 'w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0';
            document.getElementById('confirmCajaIcon').textContent = 'lock_open';
            document.getElementById('confirmCajaTitulo').textContent = '¿Abrir nueva sesión de caja?';
            document.getElementById('confirmCajaMensaje').textContent = 'Verifica que el fondo inicial coincida con el efectivo real antes de abrir la caja. Esta acción no genera asiento contable.';
            document.getElementById('confirmCajaResumen').innerHTML =
                `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Fondo de apertura:</span><span class="font-mono font-extrabold text-finora-navy">${fmtCajaBs(monto)}</span></div>` +
                (obs ? `<div class="flex justify-between gap-4"><span class="text-slate-500 font-semibold shrink-0">Observación:</span><span class="text-slate-700 text-right">${escCajaHtml(obs)}</span></div>` : '');

            const submitBtn = document.getElementById('confirmCajaSubmitBtn');
            submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-emerald-600 hover:bg-emerald-700';
            submitBtn.textContent = 'Sí, abrir caja';

            pendingCajaForm = form;
            showCajaModal('modalConfirmarCaja');
        };

        window.confirmarCierreCaja = () => {
            const form = document.getElementById('formCerrarCaja');
            if (!form || !form.reportValidity()) return;

            const esperado = parseFloat(form.dataset.esperado || '0');
            const real = parseFloat(form.querySelector('[name="monto_real_efectivo"]').value || '0');
            const diff = Math.round((real - esperado) * 100) / 100;
            const hayDiff = Math.abs(diff) >= 0.01;

            document.getElementById('confirmCajaIconWrap').className = hayDiff
                ? 'w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0'
                : 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
            document.getElementById('confirmCajaIcon').textContent = hayDiff ? 'warning' : 'lock';
            document.getElementById('confirmCajaTitulo').textContent = '¿Cerrar caja y registrar arqueo?';
            document.getElementById('confirmCajaMensaje').textContent = hayDiff
                ? (diff < 0
                    ? `Se detectó un FALTANTE de ${fmtCajaBs(Math.abs(diff))}. Al confirmar se generará automáticamente un asiento contable de ajuste (TRS).`
                    : `Se detectó un SOBRANTE de ${fmtCajaBs(diff)}. Al confirmar se generará automáticamente un asiento contable de ajuste (TRS).`)
                : 'El arqueo está cuadrado (diferencia Bs 0.00). No se generará ningún asiento contable de ajuste.';

            const diffColor = diff < 0 ? 'text-rose-600' : (diff > 0 ? 'text-emerald-600' : 'text-slate-700');
            document.getElementById('confirmCajaResumen').innerHTML =
                `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Esperado en efectivo:</span><span class="font-mono font-bold text-slate-700">${fmtCajaBs(esperado)}</span></div>` +
                `<div class="flex justify-between"><span class="text-slate-500 font-semibold">Real contado:</span><span class="font-mono font-extrabold text-finora-navy">${fmtCajaBs(real)}</span></div>` +
                `<div class="flex justify-between pt-1.5 border-t border-slate-200"><span class="text-slate-600 font-bold">Diferencia:</span><span class="font-mono font-extrabold ${diffColor}">${diff > 0 ? '+' : ''}${fmtCajaBs(diff)}</span></div>`;

            const submitBtn = document.getElementById('confirmCajaSubmitBtn');
            submitBtn.className = 'px-5 py-2 rounded-xl text-white font-heading font-bold text-xs shadow-sm transition-colors cursor-pointer bg-rose-600 hover:bg-rose-700';
            submitBtn.textContent = hayDiff ? 'Sí, cerrar y contabilizar' : 'Sí, cerrar caja';

            pendingCajaForm = form;
            showCajaModal('modalConfirmarCaja');
        };

        window.verObservacionesCaja = (btn) => {
            const modal = document.getElementById('modalObservacionesCaja');
            if (!modal || !btn) return;
            document.getElementById('obsCajaTitulo').textContent = `Observaciones · Caja #${btn.dataset.id}`;
            document.getElementById('obsAperturaInfo').textContent = btn.dataset.aperturaInfo || '';
            document.getElementById('obsCierreInfo').textContent = btn.dataset.cierreInfo || '';

            const txtApertura = (btn.dataset.apertura || '').trim();
            const txtCierre = (btn.dataset.cierre || '').trim();
            const elAp = document.getElementById('obsAperturaTexto');
            const elCi = document.getElementById('obsCierreTexto');
            elAp.textContent = txtApertura || 'Sin observación registrada.';
            elAp.className = txtApertura ? 'text-slate-700 leading-relaxed' : 'text-slate-400 italic';
            elCi.textContent = txtCierre || 'Sin observación registrada.';
            elCi.className = txtCierre ? 'text-slate-700 leading-relaxed' : 'text-slate-400 italic';

            showCajaModal('modalObservacionesCaja');
        };

        // Delegación global: funciona siempre tras navegación SPA sin recargar
        document.addEventListener('click', (e) => {
            if (e.target.closest('#confirmCajaSubmitBtn')) {
                if (pendingCajaForm) {
                    const formToSubmit = pendingCajaForm;
                    pendingCajaForm = null;
                    formToSubmit.submit();
                }
                return;
            }
            if (e.target.id === 'modalConfirmarCaja') {
                window.cerrarModalCaja();
                return;
            }
            if (e.target.id === 'modalObservacionesCaja') {
                window.cerrarModalObsCaja();
            }
        });
    }

    if (!floatingButtons && window.location.pathname.startsWith('/panel')) {
        floatingButtons = document.createElement('div');
        floatingButtons.id = 'floating-buttons';
        floatingButtons.className = 'fixed bottom-6 right-6 z-50 flex flex-col gap-3 transition-all duration-300 opacity-0 translate-y-4 pointer-events-none';
        floatingButtons.innerHTML = `
            <button id="backToTopPanelBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})"
                class="w-12 h-12 flex items-center justify-center rounded-full bg-surface-container-lowest shadow-lg border border-surface-container-high/60 text-secondary hover:bg-secondary hover:text-on-secondary transition-all hover:shadow-xl hover:scale-105 active:scale-95 cursor-pointer"
                aria-label="Volver arriba" title="Volver arriba">
                <span class="material-symbols-outlined text-[22px]">arrow_upward</span>
            </button>
        `;
        document.body.appendChild(floatingButtons);
    }

    if (document.body.classList.contains('login-page')) {
        return;
    }

    // Posición única flotante en todo el sistema (encima de la flecha "ir arriba" cuando aparece)
    document.body.appendChild(themeToggle);

    const updateMobileBottomNavState = () => {
        const hasBottomNav = Boolean(document.querySelector('nav.fixed.bottom-0'));
        document.body.classList.toggle('has-mobile-bottom-nav', hasBottomNav);
    };

    const updateThemeTogglePosition = () => {
        updateMobileBottomNavState();

        const backToTopCandidates = [
            document.getElementById('floating-buttons'),
            document.getElementById('backToTopLanding'),
            document.getElementById('backToTopCatalog'),
        ].filter(Boolean);

        const anyBackToTopVisible = backToTopCandidates.some((el) => {
            if (el.classList.contains('opacity-100') && !el.classList.contains('pointer-events-none')) {
                return true;
            }
            const style = window.getComputedStyle(el);
            return style.display !== 'none'
                && style.visibility !== 'hidden'
                && style.pointerEvents !== 'none'
                && parseFloat(style.opacity) > 0.25;
        });

        themeToggle.classList.toggle('finora-theme-above-back-to-top', anyBackToTopVisible);
    };

    updateMobileBottomNavState();

    if (floatingButtons && window.location.pathname.startsWith('/panel')) {
        const updateFloatingButtons = () => {
            const isVisible = window.scrollY > 220;
            floatingButtons.classList.toggle('opacity-0', !isVisible);
            floatingButtons.classList.toggle('translate-y-4', !isVisible);
            floatingButtons.classList.toggle('pointer-events-none', !isVisible);
            floatingButtons.classList.toggle('opacity-100', isVisible);
            floatingButtons.classList.toggle('translate-y-0', isVisible);
            floatingButtons.classList.toggle('pointer-events-auto', isVisible);
            updateThemeTogglePosition();
        };

        window.addEventListener('scroll', updateFloatingButtons, { passive: true });
        updateFloatingButtons();
    } else {
        window.addEventListener('scroll', updateThemeTogglePosition, { passive: true });
        window.addEventListener('finora:navigated', () => setTimeout(updateThemeTogglePosition, 50));
        setTimeout(updateThemeTogglePosition, 50);
    }

    document.querySelectorAll('[id="openPanelDrawerBtn"]').forEach(button => {
        button.setAttribute('aria-label', 'Abrir navegación de módulos');
        button.setAttribute('aria-controls', 'panelDrawer');
        button.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form instanceof HTMLFormElement && (form.method || 'get').toLowerCase() !== 'get') {
            clearPrefetchCache();
        }
    });

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            if (form.dataset.preventSubmitFeedback === 'true') return;

            form.classList.add('finora-form-submitting');
            form.setAttribute('aria-busy', 'true');
            finoraNavProgress.start();

            form.querySelectorAll('button[type="submit"]').forEach(button => {
                button.disabled = true;
                button.setAttribute('data-original-label', button.getAttribute('aria-label') || '');
                button.setAttribute('aria-label', 'Procesando solicitud');
            });
        });
    });

    const enhanceFormLabels = () => {
        document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form instanceof HTMLFormElement && (form.method || 'get').toLowerCase() !== 'get') {
            clearPrefetchCache();
        }
    });

    document.querySelectorAll('form').forEach(form => {
            // Omitir barras de filtro / búsqueda (GET)
            if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return;

            form.querySelectorAll('label').forEach(label => {
                if (label.dataset.finoraLabelEnhanced === '1') return;

                let field = label.querySelector('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="file"]), select, textarea');
                if (!field && label.htmlFor) {
                    const target = document.getElementById(label.htmlFor);
                    if (target && target.matches('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), select, textarea')) {
                        field = target;
                    }
                }
                if (!field) return;

                const txt = (label.textContent || '').trim();
                const lower = txt.toLowerCase();
                label.dataset.finoraLabelEnhanced = '1';

                if (field.required) {
                    if (!txt.includes('*')) {
                        const req = document.createElement('span');
                        req.className = 'text-rose-500 ml-0.5 font-bold';
                        req.textContent = '*';
                        const inputInside = label.querySelector('input, select, textarea');
                        if (inputInside) label.insertBefore(req, inputInside);
                        else label.appendChild(req);
                    }
                } else if (!lower.includes('opcional') && !txt.includes('*') && !lower.includes('regular:')) {
                    const optional = document.createElement('span');
                    optional.className = 'ml-1 font-normal text-slate-400';
                    optional.textContent = '(opcional)';
                    const inputInside = label.querySelector('input, select, textarea');
                    if (inputInside) label.insertBefore(optional, inputInside);
                    else label.appendChild(optional);
                }
            });
        });
    };

    enhanceFormLabels();
    window.addEventListener('finora:navigated', enhanceFormLabels);

    if ((window.location.pathname.startsWith('/panel') || window.location.pathname.startsWith('/mi-cuenta')) && document.querySelector('form[action$="/logout"]')) {
        let lastActivity = Date.now();
        const markActivity = () => { lastActivity = Date.now(); };
        ['click', 'keydown', 'pointermove', 'scroll'].forEach(eventName => window.addEventListener(eventName, markActivity, {passive: true}));
        window.setInterval(() => {
            if (Date.now() - lastActivity >= 10 * 60 * 1000) {
                document.querySelector('form[action$="/logout"]')?.submit();
            }
        }, 30000);
    }

    window.finoraShowAdded = (button) => {
        if (!button || button.dataset.isAdding === 'true') return;
        button.dataset.isAdding = 'true';

        const originalContent = button.innerHTML;
        const originalBgClass = button.classList.contains('bg-[#00c1de]')
            ? 'bg-[#00c1de]'
            : (button.classList.contains('bg-finora-cyan') ? 'bg-finora-cyan' : '');
        const hasText = button.querySelector('span') !== null;

        button.classList.add('scale-95', 'bg-emerald-600', 'ring-2', 'ring-emerald-200');
        if (originalBgClass) {
            button.classList.remove(originalBgClass);
        }

        const checkSvg = `<svg class="w-4 h-4 fill-none stroke-current shrink-0" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;

        if (hasText) {
            button.innerHTML = `${checkSvg}<span>¡Añadido!</span>`;
        } else {
            button.innerHTML = checkSvg;
        }
        button.setAttribute('aria-label', 'Producto añadido al carrito');

        window.setTimeout(() => {
            button.classList.remove('scale-95', 'bg-emerald-600', 'ring-2', 'ring-emerald-200');
            if (originalBgClass) {
                button.classList.add(originalBgClass);
            }
            button.innerHTML = originalContent;
            delete button.dataset.isAdding;
        }, 1350);
    };

    window.finoraShowToast = (message = '¡Producto añadido a tu pedido!', productName = '') => {
        let toastContainer = document.getElementById('finoraToastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'finoraToastContainer';
            toastContainer.className = 'fixed bottom-24 right-4 sm:bottom-6 sm:right-6 z-[95] flex flex-col gap-2 pointer-events-none max-w-sm';
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-3 bg-[#0e1b2e]/95 backdrop-blur-md text-white px-4 py-3 rounded-2xl shadow-xl border border-sky-400/25 transform transition-all duration-500 ease-out translate-y-4 opacity-0';
        toast.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"/></svg>
            </div>
            <div class="flex flex-col text-xs leading-tight">
                <span class="font-bold text-white">${message}</span>
                ${productName ? `<span class="text-slate-300 line-clamp-1 mt-0.5">${productName}</span>` : ''}
            </div>
            <a href="/carrito" class="ml-auto px-3 py-1.5 bg-[#00c1de] hover:bg-[#00a3bd] text-white font-bold text-[11px] rounded-full transition-colors shrink-0 whitespace-nowrap shadow-xs">
                Ver pedido →
            </a>
        `;
        toastContainer.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-4', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        });
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-4', 'opacity-0');
            setTimeout(() => toast.remove(), 400);
        }, 3500);
    };

    window.finoraAddProduct = (button) => {
        if (!button || !button.dataset.addProduct) return;
        const productId = String(button.dataset.addProduct);
        const now = Date.now();
        const lastAt = Number(button.dataset.lastAddedAt || 0);
        if (button.dataset.lastAddedKey === productId && now - lastAt < 450) {
            return;
        }
        button.dataset.lastAddedKey = productId;
        button.dataset.lastAddedAt = String(now);

        const cart = JSON.parse(window.localStorage.getItem('finora-carrito') || '[]');
        const existing = cart.find(item => String(item.id) === productId);

        if (existing) existing.qty = Math.min(Number(existing.qty) + 1, 99);
        else cart.push({ id: productId, qty: 1 });

        window.localStorage.setItem('finora-carrito', JSON.stringify(cart));
        document.querySelectorAll('#publicCartBadge').forEach(badge => {
            badge.textContent = cart.reduce((total, item) => total + Number(item.qty || 0), 0);
            badge.classList.remove('hidden');
        });
        window.finoraShowAdded(button);
        const card = button.closest('.product-item, .catalog-product');
        const prodName = card?.dataset?.nombre || card?.querySelector('h2, h3')?.textContent?.trim() || '';
        window.finoraShowToast('¡Añadido a tu pedido!', prodName);

        // Precarga anticipada inmediata de la vista del carrito para que al hacer clic sea instantánea
        prefetchRoute('/carrito');

        if (card) {
            const flyOrb = document.createElement('span');
            flyOrb.className = 'finora-cart-orb fixed z-[100] pointer-events-none';
            const start = card.getBoundingClientRect();
            const cart = document.querySelector('[aria-label="Ver carrito"]') || document.getElementById('publicCartBadge')?.parentElement;
            const end = cart?.getBoundingClientRect();
            if (end) {
                flyOrb.style.left = `${start.left + start.width / 2 - 12}px`;
                flyOrb.style.top = `${start.top + start.height / 2 - 12}px`;
                document.body.appendChild(flyOrb);

                // Forzar reflujo de estilo para que el navegador inicie la transición suave desde la posición inicial
                void flyOrb.offsetWidth;

                requestAnimationFrame(() => {
                    flyOrb.style.left = `${end.left + end.width / 2 - 12}px`;
                    flyOrb.style.top = `${end.top + end.height / 2 - 12}px`;
                    flyOrb.classList.add('finora-cart-orb-flying');
                });
                setTimeout(() => {
                    flyOrb.remove();
                    // Pulso suave en el badge del carrito al llegar el orbe
                    document.querySelectorAll('#publicCartBadge').forEach(b => {
                        b.classList.add('scale-125');
                        setTimeout(() => b.classList.remove('scale-125'), 220);
                    });
                }, 850);
            }
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-add-product]');
        if (!button || document.getElementById('publicOrderForm')) return;
        if (button.getAttribute('onclick')?.includes('finoraAddProduct')) return;

        event.preventDefault();
        window.finoraAddProduct(button);
    });

    // Likes comunitarios (corazones) con persistencia en MySQL y LocalStorage
    window.finoraToggleLike = async (button) => {
        const prodId = button.getAttribute('data-prod-id');
        if (!prodId) return;

        let wishlist = JSON.parse(localStorage.getItem('finora-favoritos') || '[]');
        const isCurrentlyLiked = wishlist.includes(String(prodId)) || wishlist.includes(Number(prodId));
        const action = isCurrentlyLiked ? 'unlike' : 'like';

        if (isCurrentlyLiked) {
            wishlist = wishlist.filter(id => String(id) !== String(prodId));
        } else {
            wishlist.push(String(prodId));
        }
        localStorage.setItem('finora-favoritos', JSON.stringify(wishlist));

        // Actualizar visualmente todos los botones del producto en la página
        document.querySelectorAll(`.wishlist-toggle-btn[data-prod-id="${prodId}"]`).forEach(btn => {
            const icon = btn.querySelector('.heart-icon');
            if (action === 'like') {
                btn.classList.add('is-active', 'text-rose-500');
                btn.classList.remove('text-slate-400');
                if (icon) {
                    icon.classList.add('fill-rose-500', 'text-rose-500');
                    icon.setAttribute('fill', 'currentColor');
                }
                btn.classList.add('scale-125');
                setTimeout(() => btn.classList.remove('scale-125'), 250);
            } else {
                btn.classList.remove('is-active', 'text-rose-500');
                btn.classList.add('text-slate-400');
                if (icon) {
                    icon.classList.remove('fill-rose-500', 'text-rose-500');
                    icon.setAttribute('fill', 'none');
                }
            }
        });

        // Actualización optimista de contadores en pantalla
        document.querySelectorAll(`.likes-count[data-prod-id="${prodId}"]`).forEach(span => {
            let current = parseInt(span.textContent.trim(), 10) || 0;
            span.textContent = action === 'like' ? current + 1 : Math.max(0, current - 1);
        });

        // Llamada asíncrona al backend
        try {
            const res = await fetch(`/productos/${prodId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ action }),
            });
            if (res.ok) {
                const data = await res.json();
                if (data.likes !== undefined) {
                    document.querySelectorAll(`.likes-count[data-prod-id="${prodId}"]`).forEach(span => {
                        span.textContent = data.likes;
                    });
                }
            }
        } catch (e) {
            console.error('Error al registrar me gusta:', e);
        }
    };

    window.finoraInitLikes = () => {
        let wishlist = JSON.parse(localStorage.getItem('finora-favoritos') || '[]');
        let changed = false;

        document.querySelectorAll('.wishlist-toggle-btn').forEach(btn => {
            const prodId = btn.getAttribute('data-prod-id');
            const icon = btn.querySelector('.heart-icon');
            const likesEl = document.querySelector(`.likes-count[data-prod-id="${prodId}"]`);
            const serverLikes = likesEl ? Number(likesEl.textContent.trim()) : null;

            // Si el servidor indica 0 likes (ej. tras reiniciar la BD), limpiar estado obsoleto en localStorage
            if (serverLikes === 0 && (wishlist.includes(String(prodId)) || wishlist.includes(Number(prodId)))) {
                wishlist = wishlist.filter(id => String(id) !== String(prodId));
                changed = true;
            }

            if (wishlist.includes(String(prodId)) || wishlist.includes(Number(prodId))) {
                btn.classList.add('is-active', 'text-rose-500');
                btn.classList.remove('text-slate-400');
                if (icon) {
                    icon.classList.add('fill-rose-500', 'text-rose-500');
                    icon.setAttribute('fill', 'currentColor');
                }
            }
        });

        if (changed) {
            localStorage.setItem('finora-favoritos', JSON.stringify(wishlist));
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.finoraInitLikes);
    } else {
        window.finoraInitLikes();
    }

    // Interacción y filtro reactivo para la vista de categorías y ofertas
    function initFinoraCatalogFilters() {
        const search = document.getElementById('catalogSearch');
        const filters = document.querySelectorAll('.category-filter');
        const products = document.querySelectorAll('.catalog-product');
        const count = document.getElementById('resultsCount');
        const empty = document.getElementById('emptyCatalog');
        const emptyMessage = document.getElementById('emptyCatalogMessage');
        const allCatalogProducts = window.finoraCatalogProducts || [];

        if (empty) {
            if (empty.dataset.serverFiltered !== undefined) {
                window.finoraIsServerFiltered = empty.dataset.serverFiltered === 'true';
            }
            if (empty.dataset.catalogoUrl) {
                window.finoraCatalogoUrl = empty.dataset.catalogoUrl;
            }
            if (empty.dataset.ofertasUrl) {
                window.finoraOfertasUrl = empty.dataset.ofertasUrl;
            }
        }

        if (filters.length === 0) return;

        const navigateTo = (url) => {
            if (window.finoraNavigateSpa) {
                window.finoraNavigateSpa(url);
            } else {
                window.location.href = url;
            }
        };

        const urlParams = new URLSearchParams(window.location.search);
        let activeCategory = urlParams.get('categoria');
        if (!activeCategory) {
            if (urlParams.get('ofertas') === '1' || window.location.pathname.includes('/ofertas')) {
                activeCategory = 'ofertas';
            } else if (urlParams.get('en_stock') === '1' || urlParams.get('filtro') === 'stock') {
                activeCategory = 'en-stock';
            } else {
                activeCategory = 'all';
            }
        }

        if (![...filters].some(filter => filter.dataset.category === activeCategory)) {
            activeCategory = 'all';
        }

        const setActiveFilterStyles = () => {
            filters.forEach(filter => {
                const selected = filter.dataset.category === activeCategory;
                filter.setAttribute('aria-selected', String(selected));
                filter.classList.remove('is-active', 'is-active-oferta', 'is-active-stock', 'bg-emerald-600', 'text-white', 'border-emerald-600');
                if (selected) {
                    if (filter.dataset.category === 'ofertas') {
                        filter.classList.add('is-active-oferta');
                    } else if (filter.dataset.category === 'en-stock') {
                        filter.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');
                    } else {
                        filter.classList.add('is-active');
                    }
                    filter.classList.remove('bg-white', 'text-slate-700', 'text-rose-600', 'text-emerald-700', 'border-slate-200', 'border-rose-200/80', 'border-emerald-200/90');
                } else {
                    if (filter.dataset.category === 'ofertas') {
                        filter.classList.add('bg-white', 'text-rose-600', 'border', 'border-rose-200/80');
                    } else if (filter.dataset.category === 'en-stock') {
                        filter.classList.add('bg-white', 'text-emerald-700', 'border', 'border-emerald-200/90');
                    } else {
                        filter.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
                    }
                }
            });
        };

        function refreshCatalog() {
            const term = search ? search.value.trim().toLocaleLowerCase('es') : '';
            let visible = 0;
            products.forEach(product => {
                const isOffer = product.dataset.isOffer === 'true';
                const inStock = product.dataset.inStock === 'true';
                const matchesCategory = activeCategory === 'all'
                    ? true
                    : (activeCategory === 'ofertas'
                        ? isOffer
                        : (activeCategory === 'en-stock'
                            ? inStock
                            : product.dataset.productCategory === activeCategory));
                const matchesSearch = !term || product.textContent.toLocaleLowerCase('es').includes(term);
                const show = matchesCategory && matchesSearch;
                product.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (count) {
                count.textContent = `${visible} producto${visible === 1 ? '' : 's'}`;
            }
            if (empty) {
                empty.style.display = visible ? 'none' : 'block';
            }

            if (emptyMessage && !visible) {
                if (activeCategory === 'ofertas') {
                    emptyMessage.textContent = 'No encontramos productos en oferta con ese término específico, pero puedes explorar todo el catálogo general para ver más opciones disponibles.';
                } else {
                    emptyMessage.textContent = 'No encontramos productos con ese término exacto, pero puedes navegar por las diferentes categorías de belleza y cuidado personal.';
                }
            } else if (suggestionBox) {
                suggestionBox.classList.add('hidden');
            }

            // Controlar visibilidad del botón Limpiar Filtros y Limpiar Búsqueda
            const clearBtn = document.getElementById('clearFiltersBtn');
            const clearSearch = document.getElementById('clearSearchBtn');
            const hasActiveFilter = Boolean((term && term.length > 0) || (activeCategory !== 'all'));
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', !hasActiveFilter);
            }
            if (clearSearch) {
                clearSearch.classList.toggle('hidden', !(term && term.length > 0));
            }
        }

        window.finoraClearSearch = function() {
            if (search) search.value = '';
            const headerSearch = document.getElementById('headerSearchInput');
            if (headerSearch) headerSearch.value = '';
            const mobileHeaderSearch = document.getElementById('mobileHeaderSearchInput');
            if (mobileHeaderSearch) mobileHeaderSearch.value = '';
            refreshCatalog();
            search?.focus();
        };

        window.finoraResetCatalogFilter = function() {
            if (window.finoraIsServerFiltered) {
                navigateTo(window.finoraCatalogoUrl || '/categorias');
                return;
            }

            if (search) search.value = '';
            const headerSearch = document.getElementById('headerSearchInput');
            if (headerSearch) headerSearch.value = '';
            const mobileHeaderSearch = document.getElementById('mobileHeaderSearchInput');
            if (mobileHeaderSearch) mobileHeaderSearch.value = '';

            const activeFilterBanner = document.getElementById('activeFilterBanner');
            if (activeFilterBanner) {
                activeFilterBanner.classList.add('hidden');
            }

            if (window.history.replaceState) {
                window.history.replaceState(null, '', window.location.pathname);
            }

            activeCategory = 'all';
            setActiveFilterStyles();
            refreshCatalog();
        };

        document.querySelectorAll('.quick-category-switch').forEach(btn => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-switch-category');
                if (cat) {
                    if (search) search.value = '';
                    const headerSearch = document.getElementById('headerSearchInput');
                    if (headerSearch) headerSearch.value = '';
                    const mobileHeaderSearch = document.getElementById('mobileHeaderSearchInput');
                    if (mobileHeaderSearch) mobileHeaderSearch.value = '';

                    if (window.finoraIsServerFiltered) {
                        navigateTo((window.finoraCatalogoUrl || '/categorias') + '?categoria=' + encodeURIComponent(cat));
                        return;
                    }
                    const matching = document.querySelector(`.category-filter[data-category="${cat}"]`);
                    if (matching) {
                        matching.click();
                    } else {
                        navigateTo((window.finoraCatalogoUrl || '/categorias') + '?categoria=' + encodeURIComponent(cat));
                    }
                }
            });
        });

        filters.forEach(button => {
            button.addEventListener('click', () => {
                const targetCat = button.dataset.category;

                // Si la página se cargó con filtro del servidor y no tiene todos los productos en el DOM,
                // navegar a la URL adecuada para que el backend entregue los productos correspondientes.
                if (window.finoraIsServerFiltered) {
                    if (targetCat === 'all') {
                        navigateTo(window.finoraCatalogoUrl || '/categorias');
                        return;
                    }
                    if (targetCat === 'ofertas' && !window.location.pathname.includes('/ofertas')) {
                        navigateTo(window.finoraOfertasUrl || '/ofertas');
                        return;
                    }
                    if (targetCat === 'en-stock') {
                        navigateTo((window.finoraCatalogoUrl || '/categorias') + '?en_stock=1');
                        return;
                    }
                    if (targetCat !== 'ofertas' && targetCat !== 'en-stock') {
                        const currentCatParam = new URLSearchParams(window.location.search).get('categoria');
                        if (currentCatParam !== targetCat) {
                            navigateTo((window.finoraCatalogoUrl || '/categorias') + '?categoria=' + encodeURIComponent(targetCat));
                            return;
                        }
                    }
                }

                activeCategory = targetCat;
                setActiveFilterStyles();
                refreshCatalog();
            });
        });

        if (search) {
            search.addEventListener('input', refreshCatalog);

            const headerSearch = document.getElementById('headerSearchInput');
            const mobileHeaderSearch = document.getElementById('mobileHeaderSearchInput');
            const headerForm = document.getElementById('headerSearchForm');
            const mobileHeaderForm = document.getElementById('mobileHeaderSearchForm');

            const handleCatHeaderSearch = (val) => {
                if (search.value !== val) {
                    search.value = val;
                    refreshCatalog();
                    if (val.trim().length >= 1) {
                        document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            };

            if (headerSearch) {
                headerSearch.addEventListener('input', (e) => handleCatHeaderSearch(e.target.value));
            }
            if (mobileHeaderSearch) {
                mobileHeaderSearch.addEventListener('input', (e) => handleCatHeaderSearch(e.target.value));
            }
            if (headerForm) {
                headerForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }
            if (mobileHeaderForm) {
                mobileHeaderForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    document.getElementById('mobileMenuDrawer')?.classList.add('hidden');
                    document.getElementById('catalogo')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }
        }

        setActiveFilterStyles();
        refreshCatalog();
    }

    window.finoraInitCatalogFilters = initFinoraCatalogFilters;
    initFinoraCatalogFilters();

    // Auto-dismiss y botón de cierre para mensajes flash de alerta
    const alerts = document.querySelectorAll('div[role="alert"]');
    alerts.forEach(alert => {
        // Evitar aplicar a la caja de error del login que se maneja via ajax
        if (alert.id === 'loginErrorBox' || alert.id === 'form-validation-alert') return;

        // Mover al body para escapar de cualquier stacking context (ej. contenedores con transform/z-index)
        // y evitar que quede detrás del navbar o de la barra de módulos del panel.
        if (alert.parentElement !== document.body) {
            document.body.appendChild(alert);
        }
        alert.classList.remove('relative');
        alert.classList.add('finora-toast', 'overflow-hidden');

        if (!alert.querySelector('.alert-close-btn')) {
            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'alert-close-btn ml-auto p-1 text-slate-400 hover:text-slate-700 rounded-lg transition-colors cursor-pointer shrink-0';
            closeBtn.innerHTML = '<span class="material-symbols-outlined text-sm">close</span>';
            closeBtn.setAttribute('aria-label', 'Cerrar notificación');
            closeBtn.addEventListener('click', () => {
                alert.classList.add('hide-toast');
                setTimeout(() => alert.remove(), 400);
            });
            alert.appendChild(closeBtn);
        }

        // Auto-dismiss suave tras 5 segundos
        setTimeout(() => {
            if (alert && alert.parentElement && !alert.classList.contains('hide-toast')) {
                alert.classList.add('hide-toast');
                setTimeout(() => alert.remove(), 400);
            }
        }, 5000);
    });

    const optionalLabelObserver = new MutationObserver(mutations => {
        mutations.forEach(mutation => {
            mutation.addedNodes.forEach(node => {
                if (node.nodeType !== Node.ELEMENT_NODE) return;
                const labels = [
                    ...(node.matches?.('label') ? [node] : []),
                    ...(node.querySelectorAll?.('label') || []),
                ];
                labels.forEach(label => {
                    const field = label.querySelector('input:not([type="checkbox"]):not([type="radio"]), select, textarea');
                    if (field && !field.required && !label.textContent.toLowerCase().includes('opcional')) {
                        const optional = document.createElement('span');
                        optional.className = 'ml-1 font-normal text-slate-400';
                        optional.textContent = '(opcional)';
                        label.appendChild(optional);
                    }
                });
            });
        });
    });
    optionalLabelObserver.observe(document.body, { childList: true, subtree: true });

    // Vista previa interactiva al seleccionar una imagen de producto
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    imageInputs.forEach(input => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;

            let previewContainer = input.parentElement.querySelector('.image-file-preview');
            if (!previewContainer) {
                previewContainer = document.createElement('div');
                previewContainer.className = 'image-file-preview mt-3 flex items-center gap-3 p-2.5 bg-slate-50 border border-slate-200 rounded-xl animate-scale-up';
                input.parentElement.appendChild(previewContainer);
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                previewContainer.innerHTML = `
                    <img src="${e.target.result}" alt="Vista previa" class="w-14 h-14 object-cover rounded-lg border border-slate-300 shrink-0">
                    <div class="flex flex-col text-xs text-slate-600 truncate">
                        <span class="font-bold text-finora-navy truncate">${file.name}</span>
                        <span class="text-[10px] text-slate-400">${(file.size / 1024).toFixed(1)} KB</span>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        });
    });
});
