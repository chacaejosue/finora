<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Empresa y Firmas</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .checkerboard {
            background-image:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0;
        }
        @keyframes drawSignature {
            0% { stroke-dashoffset: 180; }
            60%, 100% { stroke-dashoffset: 0; }
        }
        @keyframes scanLine {
            0% { transform: translateY(0); opacity: 0.2; }
            50% { transform: translateY(44px); opacity: 1; }
            100% { transform: translateY(0); opacity: 0.2; }
        }
        @keyframes fadeWhiteBg {
            0%, 30% { background-color: #ffffff; }
            70%, 100% { background-color: transparent; }
        }
        .anim-draw { stroke-dasharray: 180; animation: drawSignature 3s ease-in-out infinite; }
        .anim-scan { animation: scanLine 2.4s ease-in-out infinite; }
        .anim-bg-clear { animation: fadeWhiteBg 3s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased flex flex-col min-h-screen">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Configuración de Empresa</span>
                </div>
            </a>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Configuración de Empresa</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Datos legales de tu empresa y firmas oficiales para reportes.
                </p>
            </div>
        </div>

        @if(session('exito'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('exito') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="formConfigEmpresa" action="{{ route('contabilidad.configuracion-empresa.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Datos de la Empresa -->
            <section class="bg-white rounded-3xl border border-slate-100 p-6 shadow-soft space-y-4">
                <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-slate-400">Datos de la Empresa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#0e1b2e] mb-1">Tipo de Empresa</label>
                        <select name="tipo_empresa" class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-semibold text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                            <option value="UNIPERSONAL" @selected($empresaConfig['tipo'] === 'UNIPERSONAL')>Unipersonal</option>
                            <option value="SRL" @selected($empresaConfig['tipo'] === 'SRL')>S.R.L.</option>
                            <option value="SA" @selected($empresaConfig['tipo'] === 'SA')>S.A.</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0e1b2e] mb-1">Razón Social</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social', $empresaConfig['razon_social']) }}" required class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-medium text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0e1b2e] mb-1">NIT</label>
                        <input type="text" name="nit" value="{{ old('nit', $empresaConfig['nit']) }}" required class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-mono font-bold text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0e1b2e] mb-1">Ciudad / País</label>
                        <input type="text" name="ciudad" value="{{ old('ciudad', $empresaConfig['ciudad']) }}" required class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-medium text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label class="block text-xs font-bold text-[#0e1b2e] mb-1">WhatsApp Comercial / Pedidos</label>
                        <input type="text" name="whatsapp_telefono" value="{{ old('whatsapp_telefono', $empresaConfig['whatsapp_telefono']) }}" placeholder="+59170000000" class="w-full sm:max-w-xs rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-mono font-semibold text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                        <p class="text-[11px] text-slate-400 mt-1">Se usa en los botones de WhatsApp del catálogo, carrito y portal del cliente (incluye código de país, ej. <span class="font-mono">+59170000000</span>).</p>
                    </div>
                </div>
            </section>

            <!-- Firmas Oficiales -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @foreach([
                    ['prefijo' => 'contador', 'titulo' => 'Firma del Asesor Contable', 'nombre' => $empresaConfig['contador_nombre'], 'cargo' => $empresaConfig['contador_cargo'], 'url' => $empresaConfig['contador_firma_url'], 'personalizada' => $empresaConfig['contador_firma_personalizada']],
                    ['prefijo' => 'propietario', 'titulo' => 'Firma del Propietario / Representante', 'nombre' => $empresaConfig['propietario_nombre'], 'cargo' => $empresaConfig['propietario_cargo'], 'url' => $empresaConfig['propietario_firma_url'], 'personalizada' => $empresaConfig['propietario_firma_personalizada']],
                ] as $bloque)
                    @php $p = $bloque['prefijo']; @endphp
                    <section class="bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-soft space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-heading font-bold text-xs uppercase tracking-wider text-slate-400">{{ $bloque['titulo'] }}</h3>
                            @if($bloque['personalizada'])
                                <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600 cursor-pointer">
                                    <input type="checkbox" name="eliminar_firma_{{ $p }}" value="1" class="rounded border-rose-300 text-rose-600"/>
                                    <span>Restaurar</span>
                                </label>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-[#0e1b2e] mb-1">Nombre completo</label>
                                <input type="text" name="{{ $p }}_nombre" value="{{ old($p.'_nombre', $bloque['nombre']) }}" required class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-medium text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#0e1b2e] mb-1">Cargo / Matrícula</label>
                                <input type="text" name="{{ $p }}_cargo" value="{{ old($p.'_cargo', $bloque['cargo']) }}" required class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 px-3 py-2 text-xs font-medium text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none"/>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 p-3 checkerboard flex flex-col items-center justify-center min-h-28 gap-2">
                            <button type="button" onclick="abrirModalFirma('{{ $p }}')" class="group relative flex min-h-16 w-full items-center justify-center rounded-xl cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#008da2]" title="Clic para subir o cambiar la firma">
                                <img id="preview_{{ $p }}" src="{{ $bloque['url'] }}" alt="Firma {{ $p }}" class="max-h-16 w-auto object-contain transition-transform group-hover:scale-105"/>
                            </button>
                            <button type="button" onclick="abrirModalFirma('{{ $p }}')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 border border-slate-200 text-[11px] font-bold text-[#0e1b2e] hover:border-[#008da2] hover:text-[#008da2] shadow-2xs transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-sm">upload</span>
                                <span>Cambiar firma</span>
                            </button>
                        </div>

                        <input id="input_{{ $p }}" type="file" name="{{ $p }}_firma" accept="image/png,image/jpeg,image/webp" onchange="cargarFirmaCanvas('{{ $p }}', this)" class="hidden"/>
                        <div id="controles_{{ $p }}" class="hidden space-y-1">
                            <div class="flex items-center justify-between text-[11px] font-semibold text-slate-600">
                                <span>Umbral fondo blanco</span>
                                <span id="umbralVal_{{ $p }}" class="font-mono text-[#008da2]">205</span>
                            </div>
                            <input id="umbral_{{ $p }}" type="range" min="120" max="250" value="205" oninput="reprocesarFirma('{{ $p }}')" class="w-full accent-[#008da2] cursor-pointer"/>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-bounce inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold bg-[#008da2] hover:bg-[#007c91] text-white shadow-sm transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    <span>Guardar Configuración</span>
                </button>
            </div>
        </form>

    <div id="modalFirma" data-finora-modal-portal="1" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="modalFirmaTitulo">
        <div class="w-full max-w-xl max-h-[92vh] overflow-y-auto rounded-3xl bg-white p-4 shadow-2xl sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#008da2]">Carga de firma</p>
                    <h2 id="modalFirmaTitulo" class="mt-1 font-heading text-lg font-extrabold text-finora-navy">Subir firma</h2>
                    <p class="mt-1 text-xs text-slate-500">Usa únicamente una firma sobre papel blanco limpio.</p>
                </div>
                <button type="button" onclick="cerrarModalFirma()" class="p-1.5 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-3xl text-[#008da2]">draw</span>
                    <p class="mt-1.5 text-xs font-extrabold text-finora-navy">1. Firma</p>
                    <p class="mt-0.5 text-[11px] text-slate-600">Tinta oscura sobre hoja blanca.</p>
                </div>
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-3xl text-[#008da2]">photo_camera</span>
                    <p class="mt-1.5 text-xs font-extrabold text-finora-navy">2. Fotografía</p>
                    <p class="mt-0.5 text-[11px] text-slate-600">Desde arriba y bien iluminada.</p>
                </div>
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-3xl text-[#008da2]">upload</span>
                    <p class="mt-1.5 text-xs font-extrabold text-finora-navy">3. Sube</p>
                    <p class="mt-0.5 text-[11px] text-slate-600">Selecciona o arrastra aquí.</p>
                </div>
            </div>
            <div id="zonaArrastreFirma" class="mt-4 rounded-2xl border-2 border-dashed border-cyan-300 bg-cyan-50/40 p-5 text-center transition-colors hover:bg-cyan-50">
                <span class="material-symbols-outlined text-4xl text-[#008da2]">cloud_upload</span>
                <p class="mt-2 text-sm font-extrabold text-finora-navy">Arrastra tu firma aquí</p>
                <p class="mt-1 text-xs text-slate-500">o selecciona una imagen desde tu dispositivo</p>
                <button type="button" onclick="document.getElementById('modalFirmaInput').click()" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white px-5 py-2.5 text-xs font-extrabold text-finora-navy shadow-sm hover:shadow-md cursor-pointer">
                    <span class="material-symbols-outlined text-base">folder_open</span> Seleccionar imagen
                </button>
                <input id="modalFirmaInput" type="file" accept="image/png,image/jpeg,image/webp" class="hidden"/>
                <p class="mt-3 text-[10px] font-semibold text-slate-400">PNG, JPG, JPEG o WebP · máximo 2 MB</p>
            </div>
            <div id="modalFirmaEstado" class="mt-3 hidden rounded-xl px-3 py-2 text-xs font-semibold"></div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="cerrarModalFirma()" class="rounded-full px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        var firmasOriginales = {};
        var firmaModalPrefijo = null;

        function abrirModalFirma(prefijo) {
            firmaModalPrefijo = prefijo;
            document.getElementById('modalFirmaTitulo').textContent = prefijo === 'contador' ? 'Subir firma del asesor contable' : 'Subir firma del propietario o representante legal';
            document.getElementById('modalFirmaInput').value = '';
            document.getElementById('modalFirmaEstado').classList.add('hidden');
            const modal = document.getElementById('modalFirma');
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
            });
        }

        function cerrarModalFirma() {
            const modal = document.getElementById('modalFirma');
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0', 'is-closing');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex', 'is-closing');
            }, 240);
            firmaModalPrefijo = null;
        }

        function procesarArchivoModal(file) {
            if (!file || !firmaModalPrefijo) return;
            const tipos = ['image/png', 'image/jpeg', 'image/webp'];
            const estado = document.getElementById('modalFirmaEstado');
            if (!tipos.includes(file.type) || file.size > 2 * 1024 * 1024) {
                estado.textContent = 'Selecciona una imagen PNG, JPG o WebP de máximo 2 MB.';
                estado.className = 'mt-3 rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700';
                return;
            }
            const input = document.getElementById(`input_${firmaModalPrefijo}`);
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            cargarFirmaCanvas(firmaModalPrefijo, input);
            estado.textContent = 'Imagen procesada. Revisa la vista previa y pulsa “Guardar Configuración y Firmas”.';
            estado.className = 'mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700';
        }

        function cargarFirmaCanvas(prefijo, inputEl) {
            const file = inputEl.files && inputEl.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = new Image();
                img.onload = function () {
                    firmasOriginales[prefijo] = img;
                    document.getElementById(`controles_${prefijo}`).classList.remove('hidden');
                    reprocesarFirma(prefijo);
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        }

        function reprocesarFirma(prefijo) {
            const img = firmasOriginales[prefijo];
            if (!img) return;

            const umbral = parseInt(document.getElementById(`umbral_${prefijo}`).value, 10);
            document.getElementById(`umbralVal_${prefijo}`).textContent = umbral;

            const maxW = 700;
            const scale = img.width > maxW ? (maxW / img.width) : 1;
            const w = Math.max(1, Math.round(img.width * scale));
            const h = Math.max(1, Math.round(img.height * scale));

            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, w, h);

            const imageData = ctx.getImageData(0, 0, w, h);
            const data = imageData.data;

            let minX = w, minY = h, maxX = 0, maxY = 0;
            let hayTinta = false;

            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    const idx = (y * w + x) * 4;
                    const r = data[idx], g = data[idx + 1], b = data[idx + 2];
                    const lum = 0.299 * r + 0.587 * g + 0.114 * b;

                    if (lum >= umbral) {
                        data[idx + 3] = 0;
                    } else if (lum >= umbral - 35) {
                        const factor = (umbral - lum) / 35;
                        data[idx + 3] = Math.round(data[idx + 3] * factor);
                    }

                    if (data[idx + 3] > 10) {
                        hayTinta = true;
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }

            ctx.putImageData(imageData, 0, 0);

            let exportCanvas = canvas;
            if (hayTinta) {
                const pad = 8;
                const sx = Math.max(0, minX - pad);
                const sy = Math.max(0, minY - pad);
                const sw = Math.min(w - sx, (maxX - minX) + pad * 2);
                const sh = Math.min(h - sy, (maxY - minY) + pad * 2);
                const trimmed = document.createElement('canvas');
                trimmed.width = sw;
                trimmed.height = sh;
                trimmed.getContext('2d').drawImage(canvas, sx, sy, sw, sh, 0, 0, sw, sh);
                exportCanvas = trimmed;
            }

            exportCanvas.toBlob(function (blob) {
                if (!blob) return;
                document.getElementById(`preview_${prefijo}`).src = URL.createObjectURL(blob);
                const dt = new DataTransfer();
                dt.items.add(new File([blob], `firma-${prefijo}.png`, { type: 'image/png' }));
                document.getElementById(`input_${prefijo}`).files = dt.files;
            }, 'image/png');
        }

        document.getElementById('modalFirmaInput')?.addEventListener('change', function () {
            procesarArchivoModal(this.files[0]);
        });
        var zonaArrastreFirma = document.getElementById('zonaArrastreFirma');
        if (zonaArrastreFirma) {
            ['dragenter', 'dragover'].forEach(eventName => zonaArrastreFirma.addEventListener(eventName, event => {
                event.preventDefault();
                zonaArrastreFirma.classList.add('bg-cyan-100');
            }));
            ['dragleave', 'drop'].forEach(eventName => zonaArrastreFirma.addEventListener(eventName, event => {
                event.preventDefault();
                zonaArrastreFirma.classList.remove('bg-cyan-100');
            }));
            zonaArrastreFirma.addEventListener('drop', event => procesarArchivoModal(event.dataTransfer.files[0]));
        }
        if (!window._finoraEmpresaEscBound) {
            window._finoraEmpresaEscBound = true;
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') cerrarModalFirma();
            });
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
