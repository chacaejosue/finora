<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Cliente</title>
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
                <a class="inline-flex items-center gap-3.5 group" href="{{ auth()->user()?->rol === 'CONSULTOR' ? route('panel.index') : route('panel.colaborador') }}">
                    <div class="relative w-10 h-10 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-xl font-extrabold tracking-tight text-finora-navy">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-1 tracking-wide">Ficha de Cliente</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
        @include('partials.panel-nav')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="font-heading text-2xl font-extrabold text-finora-navy">
                        {{ $cliente->persona->nombre }} {{ $cliente->persona->apellido }}
                    </h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $cliente->activo ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-700' }}">
                        {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                    @if ($cliente->estado_crediticio === 'MOROSO')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                            Moroso ({{ $cliente->cuotas_vencidas_count }} cuotas vencidas)
                        </span>
                    @elseif ($cliente->estado_crediticio === 'CON_DEUDA')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            Crédito en curso
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Historial al día
                        </span>
                    @endif
                </div>
                <p class="text-xs text-finora-subtle mt-1">
                    Registrado el {{ $cliente->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <div class="bg-slate-50 px-5 py-3.5 rounded-2xl border border-slate-200/80 text-left sm:text-right shrink-0">
                <span class="text-[11px] text-finora-subtle font-semibold block">Deuda Pendiente</span>
                <span class="text-xl font-heading font-extrabold whitespace-nowrap {{ (float) $totalDeuda > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                    @money($totalDeuda)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col gap-4">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                    <h3 class="font-heading font-bold text-sm text-finora-navy">Información de Contacto</h3>
                    <a href="{{ route('panel.clientes.edit', $cliente) }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-cyan-50 text-slate-600 hover:text-[#008da2] text-[11px] font-bold inline-flex items-center gap-1 transition-colors shrink-0">
                        <span class="material-symbols-outlined text-[14px]">edit</span>
                        <span>Editar</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div>
                        <span class="text-finora-subtle block">Teléfono</span>
                        <span class="font-bold text-finora-navy">{{ $cliente->persona->telefono ?? 'Sin teléfono' }}</span>
                    </div>
                    <div>
                        <span class="text-finora-subtle block">Email</span>
                        <span class="font-bold text-finora-navy break-all">{{ $cliente->persona->email ?? 'Sin correo' }}</span>
                    </div>
                    <div>
                        <span class="text-finora-subtle block">Dirección</span>
                        <span class="font-bold text-finora-navy">{{ $cliente->persona->direccion ?? 'Sin dirección' }}</span>
                    </div>
                    <div>
                        <span class="text-finora-subtle block">Observaciones</span>
                        <span class="text-slate-700 italic">{{ $cliente->observaciones ?? 'Ninguna' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col gap-3">
                <h3 class="font-heading font-bold text-sm text-finora-navy border-b border-slate-100 pb-2.5">Acceso del cliente</h3>
                @if ($cliente->persona->usuario)
                    <div class="flex-1 flex flex-col justify-center gap-2">
                        <p class="text-xs text-emerald-700 font-semibold">Este cliente ya puede iniciar sesión en su portal.</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[10px] font-bold text-emerald-800">{{ $cliente->persona->usuario->activo ? 'Acceso activo' : 'Acceso inactivo' }}</span>
                            @if ($cliente->persona->usuario->ultimo_acceso)
                                <span class="text-[11px] text-slate-400">Último acceso: {{ $cliente->persona->usuario->ultimo_acceso->format('d/m/Y H:i') }}</span>
                            @endif
                        </div>
                    </div>
                @elseif(auth()->user()?->rol === 'CONSULTOR')
                    <p class="text-xs text-finora-subtle">Crea una cuenta opcional para que consulte sus pedidos y compras.</p>
                    @if ($errors->has('acceso'))
                        <p class="text-xs text-red-600">{{ $errors->first('acceso') }}</p>
                    @endif
                    <form action="{{ route('panel.clientes.acceso', $cliente) }}" method="POST" class="space-y-2.5">
                        @csrf
                        <input type="email" name="email" value="{{ old('email', $cliente->persona->email) }}" required placeholder="Correo de acceso" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-finora-blue">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="password" name="password" required minlength="6" placeholder="Contraseña inicial" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-finora-blue">
                            <input type="password" name="password_confirmation" required minlength="6" placeholder="Confirmar contraseña" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-finora-blue">
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-finora-royal hover:bg-finora-royal-dark text-white px-3 py-2 text-xs font-bold transition-colors cursor-pointer">Crear acceso</button>
                    </form>
                @else
                    <p class="text-xs text-finora-subtle">Este cliente aún no tiene acceso al portal web.</p>
                @endif
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h3 class="font-heading font-bold text-sm text-finora-navy">Historial de Ventas</h3>
                <span class="text-[11px] font-semibold text-slate-400">{{ $cliente->ventas->count() }} {{ $cliente->ventas->count() === 1 ? 'venta' : 'ventas' }}</span>
            </div>
            @if ($cliente->ventas->count() > 0)
                <div class="overflow-x-auto -mx-2 px-2">
                    <table class="w-full min-w-[560px] text-left text-xs divide-y divide-slate-100">
                        <thead class="bg-[#F8FAFC] text-finora-subtle font-bold uppercase text-[10px]">
                            <tr>
                                <th class="py-2.5 px-3">Venta</th>
                                <th class="py-2.5 px-3 whitespace-nowrap">Fecha</th>
                                <th class="py-2.5 px-3 whitespace-nowrap">Forma de pago</th>
                                <th class="py-2.5 px-3 text-center whitespace-nowrap">Estado</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Total</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Saldo</th>
                                <th class="py-2.5 px-3 text-right whitespace-nowrap">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($cliente->ventas as $v)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-2.5 px-3 font-bold whitespace-nowrap">
                                        <a href="{{ route('panel.ventas.show', $v) }}" class="text-[#008da2] hover:underline">#{{ $v->id }}</a>
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap">{{ $v->fecha->format('d/m/Y') }}</td>
                                    <td class="py-2.5 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px]">{{ \App\Support\EstadoLabel::format($v->forma_pago) }}</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full bg-finora-royal-light border border-finora-royal-border text-finora-royal-dark font-bold text-[10px]">{{ \App\Support\EstadoLabel::format($v->estado) }}</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-bold text-finora-navy whitespace-nowrap">@money($v->total)</td>
                                    <td class="py-2.5 px-3 text-right font-bold whitespace-nowrap {{ (float) $v->saldo_pendiente > 0 ? 'text-rose-600' : 'text-emerald-700' }}">@money($v->saldo_pendiente)</td>
                                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                        <a href="{{ route('panel.ventas.show', $v) }}" class="text-xs font-bold text-[#008da2] hover:underline">Ver &rarr;</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-finora-subtle py-4 text-center">Aún no hay ventas registradas para este cliente.</p>
            @endif
        </div>

    </main>

    @include('partials.panel-footer')
</body>
</html>
