<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Períodos Contables</title>
    <link rel="icon" type="image/png" href="{{ asset('images/branding/finora-icono.png') }}"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans bg-finora-surface text-finora-navy antialiased flex flex-col min-h-screen">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <a class="inline-flex items-center gap-3.5 group" href="{{ route('panel.index') }}">
                <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain"/>
                <div class="flex flex-col">
                    <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                    <span class="text-[10px] font-medium text-finora-subtle -mt-1">Períodos Contables</span>
                </div>
            </a>
        
            @include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8 space-y-6">
        @include('panel.contabilidad.header-nav', [
            'titulo' => 'Períodos Contables (' . $anio . ')',
            'subtitulo' => 'Apertura y cierre mensual; los meses cerrados bloquean nuevos asientos.'
        ])

        @if(session('exito'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('exito') }}</div>
        @endif

        <form method="GET" action="{{ route('contabilidad.periodos') }}" class="flex items-center gap-2">
            <label class="text-xs font-bold text-slate-600">Gestión:</label>
            <input type="number" name="anio" value="{{ $anio }}" min="2020" max="2100" class="w-28 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-mono font-bold"/>
            <button type="submit" class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#008da2] hover:bg-[#007c91] text-white shadow-xs transition-colors cursor-pointer">Cambiar Año</button>
        </form>

        @php
            $meses = [1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($periodos as $p)
                @php
                    $fechaPeriodo = \Carbon\Carbon::create($p->anio, $p->mes, 1)->startOfMonth();
                    $esPrevio = $fechaPeriodo->lt($inicioSistema) && $p->estado !== 'CERRADO';
                    $esFuturo = $fechaPeriodo->gt($mesActual) && $p->estado !== 'CERRADO';
                    $deshabilitado = $esPrevio || $esFuturo;
                @endphp
                <div class="bg-white rounded-2xl border {{ $p->estado === 'CERRADO' ? 'border-rose-200 bg-rose-50/20' : ($deshabilitado ? 'border-slate-100 bg-slate-50/60 opacity-75' : 'border-slate-200') }} p-4 flex flex-col justify-between gap-3 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-extrabold text-finora-navy">{{ $meses[$p->mes] ?? $p->mes }} {{ $p->anio }}</div>
                            <div class="text-[10px] text-slate-400">Período {{ sprintf('%02d/%d', $p->mes, $p->anio) }}</div>
                        </div>
                        @if($esPrevio)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Sin uso</span>
                        @elseif($esFuturo)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-cyan-50 text-[#008da2]">Próximo</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $p->estado === 'CERRADO' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ \App\Support\EstadoLabel::format($p->estado) }}
                            </span>
                        @endif
                    </div>
                    @if($p->estado === 'CERRADO' && $p->fecha_cierre)
                        <div class="text-[10px] text-slate-500">Cerrado el {{ $p->fecha_cierre->format('d/m/Y H:i') }}</div>
                    @endif
                    @if($deshabilitado)
                        <div class="w-full py-1.5 rounded-xl text-[11px] font-semibold text-center bg-slate-100 text-slate-400">
                            {{ $esPrevio ? 'Anterior al inicio' : 'Mes aún no iniciado' }}
                        </div>
                    @else
                        <form action="{{ route('contabilidad.periodos.toggle', $p) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full py-1.5 rounded-xl text-xs font-bold {{ $p->estado === 'ABIERTO' ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} transition-colors cursor-pointer">
                                {{ $p->estado === 'ABIERTO' ? 'Cerrar Mes' : 'Reabrir Mes' }}
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </main>

    @include('partials.panel-footer')
</body>
</html>
