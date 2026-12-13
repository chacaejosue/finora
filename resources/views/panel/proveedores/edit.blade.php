<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Finora | Editar Proveedor</title>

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
                <a class="inline-flex items-center gap-3 group" href="{{ route('panel.proveedores.index') }}">
                    <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/branding/finora-isotipo.svg') }}" alt="Finora" class="h-7 w-auto object-contain group-hover:scale-105 transition-transform"/>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-lg font-extrabold tracking-tight text-finora-navy leading-tight">Finora</span>
                        <span class="text-[10px] font-medium text-finora-subtle -mt-0.5 tracking-wide">Editar Proveedor</span>
                    </div>
                </a>
            </div>
@include('partials.panel-header-actions')
        </div>
    </header>
    @include('partials.panel-nav')

    <main class="flex-1 max-w-lg w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="font-heading text-2xl font-extrabold text-[#0e1b2e]">Editar Proveedor</h1>
                <p class="text-xs text-slate-500 mt-0.5">Actualiza los datos de {{ $proveedor->nombre }}.</p>
            </div>
            <a href="{{ route('panel.proveedores.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Volver</span>
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-soft">
            <form action="{{ route('panel.proveedores.update', $proveedor) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nombre" class="block text-xs font-bold text-[#0e1b2e] mb-1">Nombre <span class="text-rose-500">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" required
                           class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="telefono" class="block text-xs font-bold text-[#0e1b2e] mb-1">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" placeholder="+591 7000 0000"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#0e1b2e] mb-1">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $proveedor->email) }}" placeholder="proveedor@email.com"
                               class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                    </div>
                </div>

                <div>
                    <label for="sitio_web" class="block text-xs font-bold text-[#0e1b2e] mb-1">Sitio web</label>
                    <input type="url" id="sitio_web" name="sitio_web" value="{{ old('sitio_web', $proveedor->sitio_web) }}" placeholder="https://..."
                           class="w-full bg-slate-50/80 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs text-[#0e1b2e] focus:bg-white focus:ring-2 focus:ring-[#008da2] outline-none">
                </div>

                <div class="pt-2">
                    <label for="activo" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <span class="relative inline-flex items-center shrink-0">
                            <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $proveedor->activo) ? 'checked' : '' }} class="peer sr-only">
                            <span class="w-9 h-5 rounded-full bg-slate-200 peer-checked:bg-emerald-500 transition-colors duration-200"></span>
                            <span class="absolute left-0.5 w-4 h-4 rounded-full bg-white shadow-xs transition-transform duration-200 peer-checked:translate-x-4"></span>
                        </span>
                        <span class="text-xs font-semibold text-[#0e1b2e]">Proveedor activo</span>
                    </label>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                    <a href="{{ route('panel.proveedores.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-500 hover:text-[#0e1b2e] hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-bounce px-6 py-2 rounded-full bg-[#008da2] hover:bg-[#007c91] text-white font-heading font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.panel-footer')
</body>
</html>
