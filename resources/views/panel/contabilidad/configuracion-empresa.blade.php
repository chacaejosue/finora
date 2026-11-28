<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Empresa y Firmas Oficiales | Módulo Contable</title>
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
<body class="h-full font-sans bg-finora-surface text-finora-navy antialiased flex flex-col min-h-screen">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
            <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/branding/finora-isotipo.png') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Configuración de Empresa y Firmas</span>
                </div>
            </a>
            <a href="{{ route('contabilidad.estados-financieros') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">
                <span class="material-symbols-outlined text-sm">description</span>
                Ver en Estados Financieros
            </a>
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Configuración de Empresa y Firmas Digitales',
            'subtitulo' => 'Personaliza los datos legales (NIT, razón social, tipo societario) y sube firmas en papel blanco con transparencia automática.'
        ])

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

        <!-- Plantilla animada de instrucciones para digitalizar firmas -->
        <section class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs">
            <div class="flex items-center gap-2 mb-4">
                <span class="material-symbols-outlined text-finora-blue">auto_fix_high</span>
                <h2 class="font-heading font-extrabold text-sm text-finora-navy">Guía Rápida para Digitalizar tu Firma con Fondo Transparente</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 flex items-center gap-4">
                    <div class="w-16 h-14 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0 shadow-xs">
                        <svg viewBox="0 0 80 40" class="w-14 h-9">
                            <path d="M10 28 C18 8, 28 34, 38 14 C46 28, 56 12, 70 22" fill="none" stroke="#0e1b2e" stroke-width="2.5" stroke-linecap="round" class="anim-draw"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold text-finora-blue uppercase">1. Firma en Hoja Blanca</div>
                        <p class="text-[11px] text-slate-600 mt-0.5">Usa bolígrafo o marcador oscuro sobre papel blanco liso sin rayas ni cuadrícula.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 flex items-center gap-4">
                    <div class="w-16 h-14 rounded-xl bg-white border border-slate-200 relative overflow-hidden flex items-center justify-center shrink-0 shadow-xs">
                        <span class="material-symbols-outlined text-slate-400 text-2xl">photo_camera</span>
                        <div class="absolute inset-x-1 top-1 h-0.5 bg-finora-cyan anim-scan"></div>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold text-finora-blue uppercase">2. Foto con Buena Luz</div>
                        <p class="text-[11px] text-slate-600 mt-0.5">Toma una foto nítida desde arriba evitando sombras fuertes sobre el papel.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 flex items-center gap-4">
                    <div class="w-16 h-14 rounded-xl checkerboard border border-slate-200 relative overflow-hidden flex items-center justify-center shrink-0 shadow-xs">
                        <div class="absolute inset-0 anim-bg-clear"></div>
                        <svg viewBox="0 0 80 40" class="w-14 h-9 relative z-10">
                            <path d="M10 28 C18 8, 28 34, 38 14 C46 28, 56 12, 70 22" fill="none" stroke="#0e1b2e" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-extrabold text-finora-blue uppercase">3. Fondo Transparente</div>
                        <p class="text-[11px] text-slate-600 mt-0.5">Finora elimina el blanco automáticamente en tu navegador y guarda un PNG limpio.</p>
                    </div>
                </div>
            </div>
        </section>

        <form id="formConfigEmpresa" action="{{ route('contabilidad.configuracion-empresa.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Datos Legales de la Empresa -->
            <section class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs">
                <h3 class="font-heading font-extrabold text-sm text-finora-navy mb-4">1. Datos Legales de la Empresa (Bolivia)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipo Societario</label>
                        <select name="tipo_empresa" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 focus:border-finora-blue outline-none">
                            <option value="UNIPERSONAL" @selected($empresaConfig['tipo'] === 'UNIPERSONAL')>Empresa Unipersonal</option>
                            <option value="SRL" @selected($empresaConfig['tipo'] === 'SRL')>Sociedad de Resp. Ltda. (S.R.L.)</option>
                            <option value="SA" @selected($empresaConfig['tipo'] === 'SA')>Sociedad Anónima (S.A.)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Razón Social</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social', $empresaConfig['razon_social']) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NIT</label>
                        <input type="text" name="nit" value="{{ old('nit', $empresaConfig['nit']) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold text-slate-700 focus:border-finora-blue outline-none"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ciudad / País</label>
                        <input type="text" name="ciudad" value="{{ old('ciudad', $empresaConfig['ciudad']) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                    </div>
                </div>
            </section>

            <!-- Firmas Oficiales con Procesador Canvas -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach([
                    ['prefijo' => 'contador', 'titulo' => '2. Firma del Asesor Contable', 'nombre' => $empresaConfig['contador_nombre'], 'cargo' => $empresaConfig['contador_cargo'], 'url' => $empresaConfig['contador_firma_url'], 'personalizada' => $empresaConfig['contador_firma_personalizada']],
                    ['prefijo' => 'propietario', 'titulo' => '3. Firma de Propietario / Representante Legal', 'nombre' => $empresaConfig['propietario_nombre'], 'cargo' => $empresaConfig['propietario_cargo'], 'url' => $empresaConfig['propietario_firma_url'], 'personalizada' => $empresaConfig['propietario_firma_personalizada']],
                ] as $bloque)
                    @php $p = $bloque['prefijo']; @endphp
                    <section class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading font-extrabold text-sm text-finora-navy">{{ $bloque['titulo'] }}</h3>
                            @if($bloque['personalizada'])
                                <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600 cursor-pointer">
                                    <input type="checkbox" name="eliminar_firma_{{ $p }}" value="1" class="rounded border-rose-300 text-rose-600"/>
                                    Restaurar firma por defecto
                                </label>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo</label>
                                <input type="text" name="{{ $p }}_nombre" value="{{ old($p.'_nombre', $bloque['nombre']) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Cargo / Matrícula</label>
                                <input type="text" name="{{ $p }}_cargo" value="{{ old($p.'_cargo', $bloque['cargo']) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:border-finora-blue outline-none"/>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 p-4 checkerboard flex flex-col items-center justify-center min-h-32">
                            <img id="preview_{{ $p }}" src="{{ $bloque['url'] }}" alt="Vista previa firma {{ $p }}" class="max-h-24 w-auto object-contain"/>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700">Subir Imagen de Firma (JPG / PNG / WebP)</label>
                            <input id="input_{{ $p }}" type="file" name="{{ $p }}_firma" accept="image/png,image/jpeg,image/webp" onchange="cargarFirmaCanvas('{{ $p }}', this)" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-finora-blue hover:file:bg-blue-100 cursor-pointer"/>
                            <div id="controles_{{ $p }}" class="hidden pt-2 space-y-1">
                                <div class="flex items-center justify-between text-[11px] font-semibold text-slate-600">
                                    <span>Sensibilidad de fondo blanco (Umbral)</span>
                                    <span id="umbralVal_{{ $p }}" class="font-mono text-finora-blue">205</span>
                                </div>
                                <input id="umbral_{{ $p }}" type="range" min="120" max="250" value="205" oninput="reprocesarFirma('{{ $p }}')" class="w-full accent-finora-blue cursor-pointer"/>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-xs font-extrabold bg-finora-blue text-white hover:bg-blue-700 shadow-md transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-base">save</span>
                    Guardar Configuración y Firmas
                </button>
            </div>
        </form>
    </main>

    @include('partials.panel-footer')

    <script>
        const firmasOriginales = {};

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
    </script>
</body>
</html>
