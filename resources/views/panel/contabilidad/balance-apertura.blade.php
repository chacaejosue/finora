<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Balance de Apertura</title>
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
            <div class="flex items-center gap-3">
                <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Balance de Apertura</span>
                    </div>
                </a>
            </div>

            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8">

        @if (session('exito'))
            <div role="alert" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-center justify-between text-emerald-800 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('exito') }}</span>
                </div>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 text-sm font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Balance de Apertura',
            'subtitulo' => 'Estado patrimonial inicial bajo Norma Contable N.° 1.',
            'accionBoton' => '<button type="button" onclick="abrirModalApertura()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-[#008da2] hover:bg-[#007c91] text-white shadow-sm transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">edit_note</span><span>' . ($asientoApertura ? 'Modificar Apertura' : 'Registrar Balance de Apertura') . '</span></button><button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-all cursor-pointer"><span class="material-symbols-outlined text-sm">print</span>Imprimir</button>'
        ])

        @if($asientoApertura)
            <!-- REPORTE FORMAL DE BALANCE DE APERTURA -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-8 sm:p-12 mb-8 max-w-4xl mx-auto printable-card balance-apertura-report">
                <!-- Encabezado Oficial -->
                <div class="border-b border-slate-200 pb-6 mb-8 balance-apertura-report-header">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-slate-700">{{ $empresaConfig['razon_social'] }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $empresaConfig['es_unipersonal'] ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                {{ $empresaConfig['es_unipersonal'] ? 'Empresa Unipersonal' : 'Sociedad de Resp. Ltda. (S.R.L.)' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap mt-1">
                            <span class="font-semibold">NIT:</span>
                            <div class="relative inline-flex items-center group">
                                <input 
                                    type="text" 
                                    id="headerNitInput" 
                                    value="{{ $empresaConfig['nit'] }}"
                                    maxlength="13" 
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="1234567890"
                                    title="NIT Bolivia: 7 a 13 dígitos numéricos según normativa del SIN. Clic para editar."
                                    class="input-nit-bolivia font-mono font-bold text-slate-800 bg-slate-100 hover:bg-slate-200/70 focus:bg-white px-2 py-0.5 rounded-lg border border-slate-300 focus:border-finora-blue focus:ring-1 focus:ring-finora-blue outline-none transition-all text-xs w-32 tracking-wider print:border-none print:p-0 print:bg-transparent print:w-auto print:font-semibold print:text-slate-500"
                                />
                                <span id="headerNitBadge" class="hidden text-[10px] font-bold px-1.5 py-0.2 rounded border print:hidden"></span>
                            </div>
                            <span>• {{ $empresaConfig['ciudad'] }}</span>
                        </div>
                        <h2 class="text-2xl font-heading font-extrabold text-finora-navy mt-2">
                            BALANCE DE APERTURA
                        </h2>
                        <div class="text-xs font-semibold text-slate-500">
                            Al {{ \Carbon\Carbon::parse($asientoApertura->fecha)->translatedFormat('d \d\e F \d\e Y') }}
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-purple-100 text-purple-800">
                            Comprobante N° {{ $asientoApertura->numero }}
                        </span>
                        <div class="text-[11px] font-semibold text-slate-400 mt-1">Expresado en Bolivianos (Bs)</div>
                    </div>
                </div>

                @php
                    $detalles = $asientoApertura->detalles;
                    $activos = $detalles->filter(fn($d) => $d->cuentaContable->tipo === 'ACTIVO');
                    $pasivos = $detalles->filter(fn($d) => $d->cuentaContable->tipo === 'PASIVO');
                    $patrimonio = $detalles->filter(fn($d) => $d->cuentaContable->tipo === 'PATRIMONIO');

                    $totalActivos = $activos->sum('debe');
                    $totalPasivos = $pasivos->sum('haber');
                    $totalPatrimonio = $patrimonio->sum('haber');
                    $totalPasivoPatrimonio = $totalPasivos + $totalPatrimonio;
                @endphp

                <!-- Cuerpo del Balance: Dos Columnas o Secciones -->
                <div class="balance-apertura-columns mb-8">
                    <!-- Columna Izquierda: ACTIVO -->
                    <div>
                        <div class="border-b-2 border-finora-blue pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-finora-blue uppercase tracking-wide">1. ACTIVO</span>
                            <span class="text-xs font-bold text-slate-400">Monto (Bs)</span>
                        </div>

                        <div class="space-y-2 mb-4">
                            <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">Activo Corriente</div>
                            @forelse($activos->filter(fn($a) => str_starts_with($a->cuentaContable->codigo, '1.1')) as $act)
                                <div class="balance-apertura-line text-xs py-1 border-b border-dashed border-slate-100">
                                    <span class="text-slate-700">{{ $act->cuentaContable->codigo }} {{ $act->cuentaContable->nombre }}</span>
                                    <span class="font-mono font-semibold text-finora-navy">{{ number_format($act->debe, 2, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="text-xs text-slate-400 italic">Sin cuentas corrientes iniciales</div>
                            @endforelse
                        </div>

                        <div class="space-y-2 mb-6">
                            <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">Activo No Corriente</div>
                            @forelse($activos->filter(fn($a) => str_starts_with($a->cuentaContable->codigo, '1.2')) as $act)
                                <div class="balance-apertura-line text-xs py-1 border-b border-dashed border-slate-100">
                                    <span class="text-slate-700">{{ $act->cuentaContable->codigo }} {{ $act->cuentaContable->nombre }}</span>
                                    <span class="font-mono font-semibold text-finora-navy">{{ number_format($act->debe, 2, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="text-xs text-slate-400 italic">Sin bienes de uso iniciales</div>
                            @endforelse
                        </div>

                        <div class="bg-blue-50/70 p-3 rounded-xl flex justify-between items-center font-extrabold text-xs text-finora-blue">
                            <span>TOTAL ACTIVO</span>
                            <span class="font-mono text-sm">Bs {{ number_format($totalActivos, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Columna Derecha: PASIVO Y PATRIMONIO -->
                    <div>
                        <!-- Pasivo -->
                        <div class="border-b-2 border-rose-500 pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-rose-600 uppercase tracking-wide">2. PASIVO</span>
                            <span class="text-xs font-bold text-slate-400">Monto (Bs)</span>
                        </div>

                        <div class="space-y-2 mb-6">
                            @forelse($pasivos as $pas)
                                <div class="balance-apertura-line text-xs py-1 border-b border-dashed border-slate-100">
                                    <span class="text-slate-700">{{ $pas->cuentaContable->codigo }} {{ $pas->cuentaContable->nombre }}</span>
                                    <span class="font-mono font-semibold text-finora-navy">{{ number_format($pas->haber, 2, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="text-xs text-slate-400 italic">Sin obligaciones con terceros (Deuda cero)</div>
                            @endforelse

                            <div class="flex justify-between items-center font-bold text-xs text-slate-700 pt-2 border-t border-slate-200">
                                <span>TOTAL PASIVO</span>
                                <span class="font-mono">Bs {{ number_format($totalPasivos, 2, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Patrimonio -->
                        <div class="border-b-2 border-emerald-500 pb-1 mb-4 flex justify-between items-center">
                            <span class="font-heading font-extrabold text-sm text-emerald-600 uppercase tracking-wide">3. PATRIMONIO</span>
                            <span class="text-xs font-bold text-slate-400">Monto (Bs)</span>
                        </div>

                        <div class="space-y-2 mb-6">
                            @forelse($patrimonio as $pat)
                                <div class="balance-apertura-line text-xs py-1 border-b border-dashed border-slate-100">
                                    <span class="text-slate-700 font-medium">{{ $pat->cuentaContable->codigo }} {{ $pat->cuentaContable->nombre }}</span>
                                    <span class="font-mono font-semibold text-finora-navy">{{ number_format($pat->haber, 2, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="text-xs text-slate-400 italic">Sin {{ strtolower($empresaConfig['nombre_cuenta_capital']) }} registrado</div>
                            @endforelse

                            <div class="flex justify-between items-center font-bold text-xs text-slate-700 pt-2 border-t border-slate-200">
                                <span>TOTAL PATRIMONIO</span>
                                <span class="font-mono">Bs {{ number_format($totalPatrimonio, 2, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="bg-emerald-50/70 p-3 rounded-xl flex justify-between items-center font-extrabold text-xs text-emerald-800">
                            <span>TOTAL PASIVO Y PATRIMONIO</span>
                            <span class="font-mono text-sm">Bs {{ number_format($totalPasivoPatrimonio, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Glosa Oficial -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 mb-10 text-xs text-slate-600">
                    <span class="font-bold text-slate-700">Glosa General:</span> {{ $asientoApertura->glosa }}
                </div>

                <!-- Firmas Oficiales (Asesor Contable y {{ $empresaConfig['es_unipersonal'] ? 'Propietaria' : 'Representante Legal' }}) -->
                <div class="pt-8 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-8 text-center">
                    <!-- 1. Firma Profesional Contable -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <button type="button" onclick="abrirModalFirmaBalance('contador')" class="group relative flex h-16 w-52 items-center justify-center rounded-xl cursor-pointer focus:outline-none focus:ring-2 focus:ring-finora-blue focus:ring-offset-2 print:pointer-events-none" title="Clic para subir o cambiar la firma del asesor contable">
                                <img id="balanceFirmaContador" src="{{ $empresaConfig['contador_firma_url'] }}" alt="Firma Asesor Contable. Clic para subir o cambiar" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs transition-transform group-hover:scale-105"/>
                                <span class="absolute bottom-0 right-0 inline-flex items-center gap-1 rounded-full bg-[#008da2] px-2 py-1 text-[10px] font-extrabold text-white shadow-md print:hidden">
                                    <span class="material-symbols-outlined text-sm">upload</span>
                                </span>
                            </button>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-contador-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['contador_nombre'] }}"
                                placeholder="Nombre del Contador"
                                title="Clic para editar el nombre del Contador"
                            />
                            <input 
                                type="text" 
                                class="input-firma-contador-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['contador_cargo'] }}"
                                placeholder="Cargo y Matrícula"
                                title="Clic para editar el cargo o matrícula"
                            />
                        </div>
                    </div>

                    <!-- 2. Firma {{ $empresaConfig['es_unipersonal'] ? 'Propietaria / Titular' : 'Representante Legal' }} -->
                    <div class="flex flex-col items-center">
                        <div class="relative h-16 w-52 flex items-end justify-center mb-1">
                            <button type="button" onclick="abrirModalFirmaBalance('propietario')" class="group relative flex h-16 w-52 items-center justify-center rounded-xl cursor-pointer focus:outline-none focus:ring-2 focus:ring-finora-blue focus:ring-offset-2 print:pointer-events-none" title="Clic para subir o cambiar la firma del titular">
                                <img id="balanceFirmaPropietario" src="{{ $empresaConfig['propietario_firma_url'] }}" alt="Firma Titular. Clic para subir o cambiar" class="h-16 w-auto object-contain select-none pointer-events-none drop-shadow-xs transition-transform group-hover:scale-105"/>
                                <span class="absolute bottom-0 right-0 inline-flex items-center gap-1 rounded-full bg-[#008da2] px-2 py-1 text-[10px] font-extrabold text-white shadow-md print:hidden">
                                    <span class="material-symbols-outlined text-sm">upload</span>
                                </span>
                            </button>
                        </div>
                        <div class="border-b border-slate-400 w-52 mb-2"></div>
                        <div class="w-full max-w-[240px]">
                            <input 
                                type="text" 
                                class="input-firma-propietaria-nombre text-xs font-bold text-finora-navy text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent"
                                value="{{ $empresaConfig['propietario_nombre'] }}"
                                placeholder="{{ $empresaConfig['es_unipersonal'] ? 'Nombre de la Propietaria' : 'Nombre del Representante Legal' }}"
                                title="Clic para editar el nombre del titular"
                            />
                            <input 
                                type="text" 
                                class="input-firma-propietaria-cargo text-[10px] text-slate-500 text-center w-full bg-transparent hover:bg-slate-50 focus:bg-white rounded px-1.5 py-0.5 border border-transparent hover:border-slate-300 focus:border-finora-blue outline-none transition-all print:border-none print:p-0 print:bg-transparent -mt-0.5"
                                value="{{ $empresaConfig['propietario_cargo'] }}"
                                placeholder="{{ $empresaConfig['es_unipersonal'] ? 'Cargo del titular' : 'Cargo de Representación' }}"
                                title="Clic para editar el cargo"
                            />
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Estado Inicial Sin Apertura (Minimalista) -->
            <div class="bg-white rounded-3xl border border-slate-100 p-8 sm:p-10 text-center max-w-lg mx-auto shadow-soft space-y-5">
                <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-[#008da2] flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-2xl">flag</span>
                </div>
                <div>
                    <h2 class="text-lg font-heading font-extrabold text-[#0e1b2e]">Sin Balance de Apertura</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Declara el capital inicial de tu negocio (caja, inventario y aportes).
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 flex items-center justify-between gap-3 text-left">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Empresa</p>
                        <p class="text-xs font-bold text-[#0e1b2e] truncate">
                            {{ $empresaConfig['razon_social'] }} · {{ $empresaConfig['es_unipersonal'] ? 'Unipersonal' : $empresaConfig['tipo'] }} · NIT {{ $empresaConfig['nit'] }}
                        </p>
                    </div>
                    <a href="{{ route('contabilidad.configuracion-empresa') }}" class="shrink-0 inline-flex items-center gap-1 text-xs font-bold text-[#008da2] hover:underline">
                        <span class="material-symbols-outlined text-sm">tune</span>
                        <span>Configurar</span>
                    </a>
                </div>

                <div>
                    <button type="button" onclick="abrirModalApertura()" class="btn-bounce inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold bg-[#008da2] hover:bg-[#007c91] text-white shadow-sm transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-sm">edit_note</span>
                        <span>Registrar Balance de Apertura</span>
                    </button>
                </div>
            </div>
    @endif

    <div id="modalFirmaBalance" data-finora-modal-portal class="fixed inset-0 z-[10000] hidden items-center justify-center bg-slate-900/70 p-4 backdrop-blur-sm opacity-0" role="dialog" aria-modal="true" aria-labelledby="modalFirmaBalanceTitulo">
        <div class="w-full max-w-xl max-h-[92vh] overflow-y-auto rounded-3xl bg-white p-3 shadow-2xl sm:p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-finora-blue">Firma del balance</p>
                    <h2 id="modalFirmaBalanceTitulo" class="mt-1 font-heading text-lg font-extrabold text-finora-navy">Subir firma</h2>
                    <p class="mt-1 text-xs text-slate-500">La imagen se guardará para este balance y los reportes financieros.</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-4xl text-finora-blue">draw</span>
                    <p class="mt-2 text-xs font-extrabold text-finora-navy">Firma en papel blanco</p>
                </div>
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-4xl text-finora-blue">photo_camera</span>
                    <p class="mt-2 text-xs font-extrabold text-finora-navy">Foto desde arriba</p>
                </div>
                <div class="rounded-2xl border border-cyan-100 bg-cyan-50/60 p-3 text-center">
                    <span class="material-symbols-outlined text-4xl text-finora-blue">upload</span>
                    <p class="mt-2 text-xs font-extrabold text-finora-navy">Sube la imagen</p>
                </div>
            </div>
            <div id="zonaArrastreFirmaBalance" class="mt-4 rounded-2xl border-2 border-dashed border-cyan-300 bg-cyan-50/40 p-4 text-center transition-colors hover:bg-cyan-50">
                <span class="material-symbols-outlined text-5xl text-finora-blue">cloud_upload</span>
                <p class="mt-2 text-sm font-extrabold text-finora-navy">Arrastra tu firma aquí</p>
                <p class="mt-1 text-xs text-slate-500">o selecciona una imagen desde tu dispositivo</p>
                <button type="button" onclick="document.getElementById('modalFirmaBalanceInput').click()" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#008da2] px-4 py-2.5 text-xs font-extrabold text-white hover:bg-[#007c91]">
                    <span class="material-symbols-outlined text-base">folder_open</span> Seleccionar imagen
                </button>
                <input id="modalFirmaBalanceInput" type="file" accept="image/png,image/jpeg,image/webp" class="hidden"/>
                <input id="modalFirmaBalanceToken" type="hidden" value="{{ csrf_token() }}"/>
                <p class="mt-3 text-[10px] font-semibold text-slate-400">PNG, JPG, JPEG o WebP · máximo 2 MB</p>
            </div>
            <div id="modalFirmaBalanceEstado" class="mt-3 hidden rounded-xl px-3 py-2 text-xs font-semibold"></div>
            <div class="mt-4 flex justify-end">
                <button type="button" onclick="cerrarModalFirmaBalance()" class="rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100">Cerrar</button>
            </div>
        </div>
    </div>

    @php
        $cuentaCaja = $cuentasActivo->firstWhere('codigo', '1.1.1.01.01');
        $cuentaBancos = $cuentasActivo->firstWhere('codigo', '1.1.1.02.01');
        $cuentasActivoRestantes = $cuentasActivo->reject(fn($c) => in_array($c->codigo, ['1.1.1.01.01', '1.1.1.02.01']));
    @endphp

    <!-- MODAL FORMULARIO DE REGISTRO / MODIFICACIÓN DE BALANCE DE APERTURA (NIVEL RAÍZ CON Z-INDEX 9999) -->
    <div id="modalApertura" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm p-4 sm:p-6 overflow-y-auto flex items-start sm:items-center justify-center hidden opacity-0 transition-opacity duration-200" style="z-index: 9999;">
        <div class="bg-white rounded-3xl max-w-2xl w-full my-auto shadow-2xl border border-slate-200 overflow-hidden relative">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-xl">flag</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-base text-finora-navy">Registro de Balance de Apertura</h3>
                        <p class="text-[11px] text-slate-500">Norma Contable N.° 1 • El {{ $empresaConfig['nombre_cuenta_capital'] }} se determina como: Activos - Pasivos</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarModalApertura()" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('contabilidad.balance-apertura.store') }}" method="POST" class="p-5 sm:p-6 space-y-5">
                @csrf

                <!-- Datos Generales -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fecha de Inicio <span class="text-rose-500">*</span></label>
                        <input type="date" name="fecha" value="{{ old('fecha', now('America/La_Paz')->toDateString()) }}" required class="w-full text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-finora-blue/20 focus:border-finora-blue"/>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700">NIT Empresa (SIN) <span class="text-rose-500">*</span></label>
                            <span id="modalNitBadge" class="text-[9px] font-extrabold px-1.5 py-0.2 rounded"></span>
                        </div>
                        <input 
                            type="text" 
                            id="modalNitInput" 
                            name="empresa_nit" 
                            value="{{ $empresaConfig['nit'] }}"
                            maxlength="13" 
                            inputmode="numeric" 
                            autocomplete="off"
                            placeholder="Ej. 1234567890" 
                            class="input-nit-bolivia w-full text-xs font-mono font-bold px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-finora-blue/20 focus:border-finora-blue tracking-wider"
                        />
                        <div class="text-[10px] text-slate-400 mt-1 flex items-center justify-between">
                            <span>7 a 13 dígitos numéricos</span>
                            <span id="modalNitCount" class="font-mono text-[9px] text-slate-400">10/13</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Glosa del Comprobante <span class="text-rose-500">*</span></label>
                        <input type="text" name="glosa" value="Balance de Apertura e Inicio de Actividades Comerciales" required class="w-full text-xs font-medium px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-finora-blue/20 focus:border-finora-blue"/>
                    </div>
                </div>

                <!-- 1. Aportes Frecuentes en Dinero (Disponibilidad Inicial) -->
                <div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-finora-navy">1. Disponibilidad Inicial (Caja y Bancos)</span>
                        <span class="text-[11px] text-slate-400">Aportes en efectivo o depósitos</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Caja Moneda Nacional -->
                        <div class="bg-emerald-50/50 border border-emerald-200/80 rounded-2xl p-4 shadow-xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                                    <span class="material-symbols-outlined text-lg">payments</span>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">Caja Moneda Nacional</div>
                                    <div class="text-[10px] text-slate-500 font-mono">1.1.1.01.01 • Efectivo físico</div>
                                </div>
                            </div>
                            <input type="hidden" name="partidas[0][cuenta_contable_id]" value="{{ $cuentaCaja?->id }}"/>
                            <div class="relative mt-2">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Bs</span>
                                <input type="number" step="0.01" min="0" name="partidas[0][monto]" value="0.00" oninput="calcularCapitalSocial()" class="input-monto-activo w-full text-sm font-mono font-bold text-slate-800 pl-9 pr-3 py-2 rounded-xl bg-white border border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"/>
                            </div>
                        </div>

                        <!-- Bancos Moneda Nacional -->
                        <div class="bg-blue-50/50 border border-blue-200/80 rounded-2xl p-4 shadow-xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-finora-blue flex items-center justify-center font-bold">
                                    <span class="material-symbols-outlined text-lg">account_balance</span>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">Bancos Moneda Nacional</div>
                                    <div class="text-[10px] text-slate-500 font-mono">1.1.1.02.01 • Cuentas bancarias</div>
                                </div>
                            </div>
                            <input type="hidden" name="partidas[1][cuenta_contable_id]" value="{{ $cuentaBancos?->id }}"/>
                            <div class="relative mt-2">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Bs</span>
                                <input type="number" step="0.01" min="0" name="partidas[1][monto]" value="0.00" oninput="calcularCapitalSocial()" class="input-monto-activo w-full text-sm font-mono font-bold text-slate-800 pl-9 pr-3 py-2 rounded-xl bg-white border border-blue-300 focus:outline-none focus:ring-2 focus:ring-finora-blue/20 focus:border-finora-blue"/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inventario inicial calculado desde los productos registrados -->
                <div class="mt-3.5 bg-purple-50/60 border border-purple-200/80 rounded-2xl p-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">
                            <span class="material-symbols-outlined text-lg">inventory_2</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-slate-800">Inventario Inicial</div>
                            <div class="text-[10px] text-slate-500">Calculado automáticamente desde los productos con saldo inicial.</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[10px] uppercase tracking-wide font-bold text-purple-700">1.1.3.01.01</div>
                            <div class="font-mono font-extrabold text-purple-800">Bs {{ number_format($valorInventarioInicial, 2, ',', '.') }}</div>
                        </div>
                        <input type="hidden" class="input-monto-activo" value="{{ $valorInventarioInicial }}">
                    </div>
                </div>

                <!-- 2. Partidas Adicionales Dinámicas (Inventarios, Muebles o Deudas) -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <div class="text-xs font-bold text-slate-700">2. Otras Partidas Iniciales (Opcional)</div>
                            <div class="text-[10px] text-slate-400">Si se aporta mercadería inicial, muebles, vehículos u obligaciones.</div>
                        </div>
                        <button type="button" onclick="agregarFilaAdicional()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-sm">add_circle</span>
                            <span>Agregar Partida</span>
                        </button>
                    </div>

                    <div id="contenedorPartidasAdicionales" class="space-y-2">
                        <!-- Las filas dinámicas se insertan aquí vía JavaScript -->
                    </div>
                </div>

                <!-- 3. Resumen Matemático y Capital Social en Tiempo Real -->
                <div class="bg-gradient-to-r from-slate-50 to-blue-50/40 p-4 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs space-y-1.5 w-full sm:w-auto">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 font-medium">Total Activos:</span>
                            <span id="lblTotalActivos" class="font-mono font-bold text-finora-blue">Bs 0.00</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 font-medium">Total Pasivos:</span>
                            <span id="lblTotalPasivos" class="font-mono font-bold text-rose-600">Bs 0.00</span>
                        </div>
                    </div>
                    <div class="text-right w-full sm:w-auto bg-white px-5 py-3 rounded-2xl border border-slate-200/80 shadow-xs">
                        <div class="text-[10px] uppercase tracking-wider font-extrabold text-slate-400">{{ $empresaConfig['nombre_cuenta_capital'] }} Computado (3.1.1.01.01)</div>
                        <div id="lblCapitalSocial" class="text-xl font-heading font-extrabold text-emerald-700">Bs 0.00</div>
                    </div>
                </div>

                <div class="rounded-2xl bg-amber-50/80 border border-amber-200/80 px-4 py-2.5 text-[11px] font-medium text-amber-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-base text-amber-600 shrink-0">info</span>
                    <span>Revisa el stock inicial y los costos antes de confirmar. Después de la apertura, los nuevos ingresos se registran por Compras o Ajustes de Inventario.</span>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalApertura()" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#008da2] text-white hover:bg-[#007c91] shadow-md transition-all cursor-pointer">
                        Guardar y Asentar Comprobante de Apertura
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- Plantilla HTML oculta para nuevas filas adicionales -->
    <template id="tplFilaAdicional">
        <div class="fila-adicional flex flex-wrap sm:flex-nowrap items-center gap-2 bg-slate-50/80 p-2.5 rounded-xl border border-slate-200">
            <div class="w-full sm:w-auto sm:flex-1 min-w-[180px] relative picker-apertura-wrap">
                <input type="hidden" name="partidas[__INDEX__][cuenta_contable_id]" value="" data-tipo="ACTIVO" class="select-cuenta-adicional"/>
                <div class="relative">
                    <span class="material-symbols-outlined text-sm text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text" autocomplete="off" placeholder="Buscar cuenta (activo o pasivo)..."
                           onfocus="abrirPickerApertura(this)" oninput="filtrarPickerApertura(this)"
                           class="input-apertura-search w-full text-xs font-semibold pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 focus:outline-none focus:border-finora-cyan bg-white"/>
                </div>
                <div class="dropdown-apertura hidden absolute z-50 left-0 right-0 mt-1 max-h-48 overflow-y-auto rounded-xl bg-white border border-slate-200 shadow-xl divide-y divide-slate-100"></div>
            </div>
            <div class="w-36 relative">
                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-400">Bs</span>
                <input type="number" step="0.01" min="0" name="partidas[__INDEX__][monto]" value="0.00" oninput="calcularCapitalSocial()" class="input-monto-adicional w-full text-xs font-mono font-bold text-slate-800 pl-8 pr-2 py-1.5 rounded-lg bg-white border border-slate-200 focus:outline-none focus:border-finora-cyan text-right"/>
            </div>
            <button type="button" onclick="eliminarFilaAdicional(this)" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" title="Quitar partida">
                <span class="material-symbols-outlined text-base">delete</span>
            </button>
        </div>
    </template>

    @php
        $cuentasAperturaJson = $cuentasActivoRestantes
            ->map(fn($c) => ['id' => $c->id, 'codigo' => $c->codigo, 'nombre' => $c->nombre, 'tipo' => 'ACTIVO'])
            ->merge($cuentasPasivo->map(fn($c) => ['id' => $c->id, 'codigo' => $c->codigo, 'nombre' => $c->nombre, 'tipo' => 'PASIVO']))
            ->values();
    @endphp
    <script>
        var cuentasAperturaDisponibles = @json($cuentasAperturaJson);

        function normTextoApertura(t) {
            return (t || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        function abrirPickerApertura(inputEl) {
            document.querySelectorAll('.dropdown-apertura').forEach(d => d.classList.add('hidden'));
            filtrarPickerApertura(inputEl, true);
        }

        function filtrarPickerApertura(inputEl, mostrarTodo = false) {
            const wrap = inputEl.closest('.picker-apertura-wrap');
            const box = wrap.querySelector('.dropdown-apertura');
            const q = mostrarTodo ? '' : normTextoApertura(inputEl.value.trim());
            const matches = cuentasAperturaDisponibles.filter(c => !q || normTextoApertura(`${c.codigo} ${c.nombre} ${c.tipo}`).includes(q)).slice(0, 25);

            if (matches.length === 0) {
                box.innerHTML = '<div class="px-3 py-2 text-xs text-slate-400">Sin cuentas coincidentes</div>';
            } else {
                box.innerHTML = matches.map(c => `
                    <button type="button" onmousedown="seleccionarCuentaApertura(this, ${c.id}, '${c.tipo}', '${c.codigo} — ${c.nombre.replace(/'/g, "\\'")}')"
                            class="w-full text-left px-3 py-2 hover:bg-cyan-50/70 transition-colors flex items-center justify-between gap-2 text-xs cursor-pointer">
                        <span class="truncate"><strong class="font-mono text-finora-navy">${c.codigo}</strong> — ${c.nombre}</span>
                        <span class="shrink-0 text-[9px] font-bold px-1.5 py-0.5 rounded ${c.tipo === 'PASIVO' ? 'bg-rose-50 text-rose-700' : 'bg-cyan-50 text-[#008da2]'}">${c.tipo}</span>
                    </button>
                `).join('');
            }
            box.classList.remove('hidden');
        }

        function seleccionarCuentaApertura(btn, id, tipo, label) {
            const wrap = btn.closest('.picker-apertura-wrap');
            const hidden = wrap.querySelector('.select-cuenta-adicional');
            hidden.value = id;
            hidden.setAttribute('data-tipo', tipo);
            wrap.querySelector('.input-apertura-search').value = label;
            wrap.querySelector('.dropdown-apertura').classList.add('hidden');
            calcularCapitalSocial();
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.picker-apertura-wrap')) {
                document.querySelectorAll('.dropdown-apertura').forEach(d => d.classList.add('hidden'));
            }
        });

        var indicePartida = 2;
        var firmaBalanceTipo = null;

        function abrirModalApertura() {
            const modal = document.getElementById('modalApertura');
            if (!modal) return;
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden', 'is-closing');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
            });
        }

        function cerrarModalApertura() {
            const modal = document.getElementById('modalApertura');
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0', 'is-closing');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('is-closing');
            }, 240);
        }

        function abrirModalFirmaBalance(tipo) {
            firmaBalanceTipo = tipo;
            document.getElementById('modalFirmaBalanceTitulo').textContent = tipo === 'contador'
                ? 'Subir firma del asesor contable'
                : 'Subir firma del propietario o representante legal';
            document.getElementById('modalFirmaBalanceInput').value = '';
            const estado = document.getElementById('modalFirmaBalanceEstado');
            estado.className = 'mt-3 hidden rounded-xl px-3 py-2 text-xs font-semibold';
            const modal = document.getElementById('modalFirmaBalance');
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden', 'is-closing');
            modal.classList.add('flex', 'opacity-0');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
            });
        }

        function cerrarModalFirmaBalance() {
            const modal = document.getElementById('modalFirmaBalance');
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0', 'is-closing');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex', 'is-closing');
                firmaBalanceTipo = null;
            }, 240);
        }

        function mostrarEstadoFirmaBalance(texto, error = false) {
            const estado = document.getElementById('modalFirmaBalanceEstado');
            estado.textContent = texto;
            estado.className = error
                ? 'mt-3 rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700'
                : 'mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700';
        }

        function prepararFirmaBalance(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onerror = () => reject(new Error('No se pudo leer la imagen.'));
                reader.onload = event => {
                    const img = new Image();
                    img.onerror = () => reject(new Error('La imagen no es válida.'));
                    img.onload = () => {
                        const maxW = 700;
                        const scale = img.width > maxW ? maxW / img.width : 1;
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(img.width * scale));
                        canvas.height = Math.max(1, Math.round(img.height * scale));
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                        const data = imageData.data;
                        const umbral = 205;

                        for (let i = 0; i < data.length; i += 4) {
                            const lum = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
                            if (lum >= umbral) {
                                data[i + 3] = 0;
                            } else if (lum >= umbral - 35) {
                                data[i + 3] = Math.round(data[i + 3] * ((umbral - lum) / 35));
                            }
                        }

                        ctx.putImageData(imageData, 0, 0);
                        canvas.toBlob(blob => blob ? resolve(blob) : reject(new Error('No se pudo procesar la imagen.')), 'image/png');
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        async function procesarFirmaBalance(file) {
            if (!file || !firmaBalanceTipo) return;
            const tipos = ['image/png', 'image/jpeg', 'image/webp'];
            if (!tipos.includes(file.type) || file.size > 2 * 1024 * 1024) {
                mostrarEstadoFirmaBalance('Selecciona una imagen PNG, JPG o WebP de máximo 2 MB.', true);
                return;
            }

            mostrarEstadoFirmaBalance('Procesando y guardando la firma…');
            try {
                const blob = await prepararFirmaBalance(file);
                const datos = new FormData();
                datos.append('_token', document.getElementById('modalFirmaBalanceToken').value);
                datos.append('tipo_firma', firmaBalanceTipo);
                datos.append('firma', blob, `firma-${firmaBalanceTipo}.png`);

                const respuesta = await fetch(@json(route('contabilidad.configuracion-empresa.firma')), {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });
                const resultado = await respuesta.json();
                if (!respuesta.ok) throw new Error(resultado.message || 'No se pudo guardar la firma.');

                const imagen = document.getElementById(firmaBalanceTipo === 'contador' ? 'balanceFirmaContador' : 'balanceFirmaPropietario');
                imagen.src = `${resultado.url}${resultado.url.includes('?') ? '&' : '?'}v=${Date.now()}`;
                mostrarEstadoFirmaBalance('Firma guardada correctamente.');
                setTimeout(cerrarModalFirmaBalance, 900);
            } catch (error) {
                mostrarEstadoFirmaBalance(error.message || 'No se pudo guardar la firma.', true);
            }
        }

        document.getElementById('modalFirmaBalanceInput').addEventListener('change', event => procesarFirmaBalance(event.target.files[0]));
        const zonaArrastreFirmaBalance = document.getElementById('zonaArrastreFirmaBalance');
        ['dragenter', 'dragover'].forEach(nombre => zonaArrastreFirmaBalance.addEventListener(nombre, event => {
            event.preventDefault();
            zonaArrastreFirmaBalance.classList.add('bg-cyan-100');
        }));
        ['dragleave', 'drop'].forEach(nombre => zonaArrastreFirmaBalance.addEventListener(nombre, event => {
            event.preventDefault();
            zonaArrastreFirmaBalance.classList.remove('bg-cyan-100');
        }));
        zonaArrastreFirmaBalance.addEventListener('drop', event => procesarFirmaBalance(event.dataTransfer.files[0]));
        document.getElementById('modalFirmaBalance').addEventListener('click', event => {
            if (event.target.id === 'modalFirmaBalance') cerrarModalFirmaBalance();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') cerrarModalFirmaBalance();
        });

        // ==========================================
        // CONTROL Y VALIDACIÓN DE NIT BOLIVIA (SIN)
        // Normativa Servicio de Impuestos Nacionales:
        // - Solo numérico (0-9)
        // - Longitud habitual: 7 a 13 dígitos
        // ==========================================
        const DEFAULT_NIT = @json($empresaConfig['nit'] ?? '1234567890');


        function initNitBolivia() {
            const savedNit = localStorage.getItem('finora_empresa_nit') || DEFAULT_NIT;
            syncNitValues(savedNit);

            document.querySelectorAll('.input-nit-bolivia').forEach(input => {
                // 1. Filtrar caracteres alfanuméricos al escribir o cambiar
                input.addEventListener('input', function() {
                    let clean = this.value.replace(/\D/g, '');
                    if (clean.length > 13) {
                        clean = clean.slice(0, 13);
                    }
                    this.value = clean;
                    localStorage.setItem('finora_empresa_nit', clean);
                    syncNitValues(clean, this);
                });

                // 2. Prevenir teclear letras, espacios o signos directamente
                input.addEventListener('keydown', function(e) {
                    const allowedKeys = ['Backspace', 'Tab', 'Enter', 'Delete', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
                    if (allowedKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                        return;
                    }
                    if (!/^[0-9]$/.test(e.key)) {
                        e.preventDefault();
                    }
                });

                // 3. Prevenir pegar texto con caracteres inválidos
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text');
                    const clean = pasted.replace(/\D/g, '').slice(0, 13);
                    this.value = clean;
                    localStorage.setItem('finora_empresa_nit', clean);
                    syncNitValues(clean, this);
                });
            });
        }

        function syncNitValues(valor, origen = null) {
            document.querySelectorAll('.input-nit-bolivia').forEach(input => {
                if (input !== origen && input.value !== valor) {
                    input.value = valor;
                }
            });

            const len = valor.length;
            const esValido = len >= 7 && len <= 13;

            // Feedback en cabecera del reporte oficial
            const headerBadge = document.getElementById('headerNitBadge');
            if (headerBadge) {
                if (len === 0) {
                    headerBadge.className = 'text-[10px] font-bold px-1.5 py-0.2 rounded bg-rose-50 text-rose-700 border border-rose-200 print:hidden';
                    headerBadge.innerText = 'Requerido';
                    headerBadge.classList.remove('hidden');
                } else if (!esValido) {
                    headerBadge.className = 'text-[10px] font-bold px-1.5 py-0.2 rounded bg-amber-50 text-amber-700 border border-amber-200 print:hidden';
                    headerBadge.innerText = `${len}/13 (mín. 7)`;
                    headerBadge.classList.remove('hidden');
                } else {
                    headerBadge.className = 'text-[10px] font-bold px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 print:hidden';
                    headerBadge.innerText = 'NIT Válido';
                    headerBadge.classList.remove('hidden');
                }
            }

            // Feedback en formulario modal
            const modalBadge = document.getElementById('modalNitBadge');
            const modalCount = document.getElementById('modalNitCount');
            if (modalBadge) {
                if (esValido) {
                    modalBadge.className = 'text-[9px] font-extrabold px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800';
                    modalBadge.innerText = 'Válido';
                } else if (len === 0) {
                    modalBadge.className = 'text-[9px] font-extrabold px-1.5 py-0.2 rounded bg-rose-100 text-rose-800';
                    modalBadge.innerText = 'Requerido';
                } else {
                    modalBadge.className = 'text-[9px] font-extrabold px-1.5 py-0.2 rounded bg-amber-100 text-amber-800';
                    modalBadge.innerText = 'Incompleto';
                }
            }
            if (modalCount) {
                modalCount.innerText = `${len}/13 dígitos`;
            }
        }

        function initFirmasOficiales() {
            const defaultPropietarioNombre = @json($empresaConfig['propietario_nombre'] ?? 'Lic. María');
            const defaultPropietarioCargo = @json($empresaConfig['propietario_cargo'] ?? 'Propietaria • Consultora Natura');
            const firmas = [
                { selector: '.input-firma-contador-nombre', storage: 'finora_firma_contador_nombre', defaultVal: 'Lic. Carlos Morales' },
                { selector: '.input-firma-contador-cargo', storage: 'finora_firma_contador_cargo', defaultVal: 'Asesor Contable Externo (Mat. CAUB 4821)' },
                { selector: '.input-firma-propietaria-nombre', storage: 'finora_firma_propietaria_nombre', defaultVal: defaultPropietarioNombre },
                { selector: '.input-firma-propietaria-cargo', storage: 'finora_firma_propietaria_cargo', defaultVal: defaultPropietarioCargo },
            ];

            firmas.forEach(f => {
                const saved = localStorage.getItem(f.storage) || f.defaultVal;
                document.querySelectorAll(f.selector).forEach(el => {
                    el.value = saved;
                    el.addEventListener('input', function() {
                        localStorage.setItem(f.storage, this.value);
                        document.querySelectorAll(f.selector).forEach(other => {
                            if (other !== this) other.value = this.value;
                        });
                    });
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            initNitBolivia();
            initFirmasOficiales();
        });

        function agregarFilaAdicional() {
            const tpl = document.getElementById('tplFilaAdicional').innerHTML;
            const rendered = tpl.replace(/__INDEX__/g, indicePartida++);
            const contenedor = document.getElementById('contenedorPartidasAdicionales');
            const div = document.createElement('div');
            div.innerHTML = rendered;
            contenedor.appendChild(div.firstElementChild);
            calcularCapitalSocial();
        }

        function eliminarFilaAdicional(btn) {
            btn.closest('.fila-adicional').remove();
            calcularCapitalSocial();
        }

        function calcularCapitalSocial() {
            let totalActivos = 0;
            let totalPasivos = 0;

            // 1. Sumar Caja y Bancos (Activos principales)
            document.querySelectorAll('.input-monto-activo').forEach(input => {
                totalActivos += parseFloat(input.value) || 0;
            });

            // 2. Sumar filas adicionales dinámicas
            document.querySelectorAll('.fila-adicional').forEach(fila => {
                const select = fila.querySelector('.select-cuenta-adicional');
                const input = fila.querySelector('.input-monto-adicional');
                const monto = parseFloat(input?.value) || 0;
                const tipo = select?.getAttribute('data-tipo') || select?.options?.[select.selectedIndex]?.getAttribute('data-tipo');

                if (tipo === 'PASIVO') {
                    totalPasivos += monto;
                } else {
                    totalActivos += monto;
                }
            });

            let capitalSocial = Math.max(0, totalActivos - totalPasivos);

            document.getElementById('lblTotalActivos').innerText = 'Bs ' + totalActivos.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('lblTotalPasivos').innerText = 'Bs ' + totalPasivos.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('lblCapitalSocial').innerText = 'Bs ' + capitalSocial.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
    </main>

    @include('partials.panel-footer')
</body>
</html>
