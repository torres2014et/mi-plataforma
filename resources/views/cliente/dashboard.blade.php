@php
    $nombreCorto = explode(' ', trim(Auth::user()->name))[0];
    $saludo = match (true) {
        now('America/Bogota')->hour < 12 => 'Buenos días',
        now('America/Bogota')->hour < 19 => 'Buenas tardes',
        default                          => 'Buenas noches',
    };
    $pasosCli = ['pendiente' => 'Recibido', 'confirmado' => 'Confirmado', 'en_preparacion' => 'Preparando', 'en_camino' => 'En camino'];
    $iconoTienda = 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-black text-zinc-100 text-xl">{{ $saludo }}, {{ $nombreCorto }}</h2>
            <p class="text-sm text-zinc-500 mt-0.5">¿Qué se te antoja hoy en Ubaté?</p>
        </div>
    </x-slot>

    <style>
        @keyframes heroFloat   { 0%,100% { transform: translateY(0) rotate(-5deg); } 50% { transform: translateY(-18px) rotate(6deg); } }
        @keyframes heroDrift1  { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-30px,20px) scale(1.12); } }
        @keyframes heroDrift2  { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(26px,-22px) scale(1.15); } }
        @keyframes heroDrift3  { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(20px,24px) scale(1.1); } }
        @keyframes heroPulse   { 0%,100% { opacity:1; } 50% { opacity:.35; } }

        .hero-bg    { background: linear-gradient(135deg,#1c0f09 0%,#0d0d0f 52%,#190a16 100%); }
        .hero-orb   { position:absolute; border-radius:9999px; filter: blur(64px); pointer-events:none; }
        .hero-orb-1 { width:300px; height:300px; background:#F25C2E; opacity:.55; top:-90px; right:-30px; animation: heroDrift1 15s ease-in-out infinite; }
        .hero-orb-2 { width:240px; height:240px; background:#c2410c; opacity:.45; bottom:-110px; left:8%;  animation: heroDrift2 19s ease-in-out infinite; }
        .hero-orb-3 { width:220px; height:220px; background:#7c3aed; opacity:.32; top:24%;  left:42%;    animation: heroDrift3 22s ease-in-out infinite; }
        .hero-emoji { position:absolute; font-size:1.55rem; opacity:.85; filter: drop-shadow(0 8px 12px rgba(0,0,0,.45)); animation: heroFloat 6s ease-in-out infinite; pointer-events:none; }
        @media (min-width:640px) { .hero-emoji { font-size:2.1rem; opacity:.9; } }
        .hero-dot   { animation: heroPulse 1.8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) {
            .hero-orb, .hero-emoji, .hero-dot { animation: none !important; }
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- ── Hero ─────────────────────────────────────────── --}}
            <div class="intro relative overflow-hidden rounded-3xl border border-white/10 shadow-2xl" style="--rise:22px; --dur:700ms">
                <div class="hero-bg absolute inset-0"></div>
                <div class="hero-orb hero-orb-1"></div>
                <div class="hero-orb hero-orb-2"></div>
                <div class="hero-orb hero-orb-3"></div>
                {{-- textura de puntos --}}
                <div class="absolute inset-0 opacity-[0.04]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:22px 22px"></div>

                {{-- emojis flotantes (decorativos) --}}
                <span class="hero-emoji hidden sm:block" style="left:80%;top:16%;animation-delay:0s" aria-hidden="true">🍔</span>
                <span class="hero-emoji hidden sm:block" style="left:90%;top:54%;animation-delay:1.1s" aria-hidden="true">🍕</span>
                <span class="hero-emoji hidden sm:block" style="left:72%;top:78%;animation-delay:2.2s" aria-hidden="true">🌮</span>

                <div class="relative z-10 p-8 sm:p-11 max-w-xl">
                    <span class="intro-fade inline-flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.15em] text-brand-300 bg-brand-500/10 border border-brand-500/25 px-3 py-1.5 rounded-full" style="--d:150ms">
                        <span class="hero-dot w-1.5 h-1.5 rounded-full bg-brand-400"></span>
                        Domicilios en Ubaté
                    </span>

                    <h3 class="mt-5 text-4xl sm:text-5xl font-black text-white leading-[1.05] tracking-tight">
                        <span class="intro-mask"><span class="intro-line" style="--d:220ms">El sabor de Ubaté,</span></span>
                        <span class="intro-mask"><span class="intro-line" style="--d:320ms"><span class="text-gradient">en tu puerta</span> 🛵</span></span>
                    </h3>

                    <p class="intro text-white/55 text-sm sm:text-base mt-4 leading-relaxed max-w-md" style="--d:420ms">
                        Pide a los negocios locales y sigue tu domicilio en tiempo real, con el mapa y el aviso cuando va llegando.
                    </p>

                    {{-- Datos reales (antes decía "Envío gratis" para todos, y no todos lo son) --}}
                    <div class="intro-fade flex flex-wrap items-center gap-2 mt-6" style="--d:500ms">
                        @if($abiertos->isNotEmpty())
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-300 bg-emerald-500/10 border border-emerald-500/25 px-3 py-1.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                {{ $abiertos->count() }} {{ $abiertos->count() === 1 ? 'abierto' : 'abiertos' }} ahora
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-300 bg-brand-500/10 border border-brand-500/20 px-3 py-1.5 rounded-full">
                            🏪 {{ $totalRestaurantes }} {{ $totalRestaurantes === 1 ? 'negocio local' : 'negocios locales' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-300 bg-blue-500/10 border border-blue-500/20 px-3 py-1.5 rounded-full">
                            ⚡ Seguimiento en vivo
                        </span>
                    </div>

                    {{-- CTA --}}
                    <div class="intro flex flex-wrap items-center gap-3 mt-8" style="--d:560ms; --rise:8px">
                        <a href="{{ route('cliente.restaurantes.index') }}" class="btn-primary px-7 py-3.5 text-base">
                            Ver restaurantes
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── Pedido en curso ──────────────────────────────── --}}
            @if($pedidoActivo)
                @php $posCli = array_search($pedidoActivo->estado, array_keys($pasosCli)); @endphp
                <a href="{{ route('cliente.pedidos.show', $pedidoActivo) }}"
                   class="intro card block p-5 sm:p-6 hover:-translate-y-0.5 group relative overflow-hidden !border-brand-500/30" style="--d:200ms">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-brand-500/10 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
                    <div class="relative flex items-center gap-4">
                        @if($pedidoActivo->restaurante?->fotoUrl())
                            <div class="relative w-12 h-12 shrink-0">
                                <img src="{{ $pedidoActivo->restaurante->fotoUrl() }}" alt="" class="w-12 h-12 rounded-xl object-cover">
                                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-500 border-2 border-zinc-900"></span>
                                </span>
                            </div>
                        @else
                            <span class="relative flex h-3 w-3 shrink-0">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-500"></span>
                            </span>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-[11px] font-black uppercase tracking-widest text-brand-400">Tu pedido va en curso</p>
                            <p class="font-black text-white mt-0.5 truncate">
                                {{ $pedidoActivo->restaurante->nombre ?? 'Restaurante' }}
                                <span class="text-zinc-500 font-semibold">· #{{ $pedidoActivo->id }}</span>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-black text-white tabular-nums">${{ number_format($pedidoActivo->total, 0, ',', '.') }}</p>
                            <p class="text-brand-400 text-xs font-bold group-hover:translate-x-0.5 transition-transform">Seguir →</p>
                        </div>
                    </div>

                    {{-- Progreso --}}
                    @if($posCli !== false)
                        <div class="relative flex items-center mt-5" role="list" aria-label="Progreso del pedido">
                            @foreach(array_values($pasosCli) as $i => $nombrePaso)
                                <div class="flex items-center gap-1.5 shrink-0" role="listitem" @if($i === $posCli) aria-current="step" @endif>
                                    <span @class([
                                        'w-2.5 h-2.5 rounded-full',
                                        'bg-brand-500 step-live' => $i === $posCli,
                                        'bg-brand-700' => $i < $posCli,
                                        'bg-zinc-700'  => $i > $posCli,
                                    ])></span>
                                    <span @class([
                                        'text-[11px] font-bold',
                                        'hidden sm:inline' => $i !== $posCli,
                                        'text-brand-400' => $i === $posCli,
                                        'text-zinc-500'  => $i < $posCli,
                                        'text-zinc-600'  => $i > $posCli,
                                    ])>{{ $nombrePaso }}</span>
                                </div>
                                @if(!$loop->last)
                                    <div class="flex-1 h-0.5 mx-2 bg-zinc-800 rounded-full overflow-hidden min-w-3">
                                        @if($i < $posCli)
                                            <div class="step-fill h-full bg-brand-700" style="--d: {{ 400 + $i * 80 }}ms"></div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if($pedidosEnCurso->count() > 1)
                        <p class="relative text-xs text-zinc-500 mt-4">
                            Y {{ $pedidosEnCurso->count() - 1 }} {{ $pedidosEnCurso->count() - 1 === 1 ? 'pedido más' : 'pedidos más' }} en curso — míralos en <span class="text-zinc-300 font-semibold">Mis pedidos</span>.
                        </p>
                    @endif
                </a>
            @endif

            {{-- ── Volver a pedir ───────────────────────────────── --}}
            @if($repetir->isNotEmpty())
                <div>
                    <h3 class="text-xs font-black text-zinc-500 uppercase tracking-widest mb-4" data-reveal="fade">Volver a pedir</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($repetir as $r)
                            <a href="{{ route('cliente.restaurantes.show', $r) }}"
                               data-reveal data-reveal-delay="{{ [0, 60, 110][$loop->index] }}"
                               class="card p-4 flex items-center gap-3 group hover:-translate-y-0.5">
                                @if($r->fotoUrl())
                                    <img src="{{ $r->fotoUrl() }}" alt="" class="w-12 h-12 rounded-xl object-cover shrink-0" loading="lazy">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-zinc-800 shrink-0"></div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="font-bold text-zinc-100 truncate group-hover:text-brand-400 transition-colors">{{ $r->nombre }}</p>
                                    <p class="text-zinc-500 text-xs mt-0.5">Ver el menú otra vez</p>
                                </div>
                                <svg class="w-4 h-4 text-zinc-600 group-hover:text-brand-400 group-hover:translate-x-0.5 shrink-0 transition-[color,transform]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ── Abiertos ahora / mejor calificados ───────────── --}}
            @if($sugeridos->isNotEmpty())
                <div>
                    <div class="flex items-center justify-between mb-4" data-reveal="fade">
                        <h3 class="text-xs font-black text-zinc-500 uppercase tracking-widest flex items-center gap-2">
                            @if($abiertos->isNotEmpty())
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Abiertos ahora
                            @else
                                Mejor calificados
                            @endif
                        </h3>
                        <a href="{{ route('cliente.restaurantes.index') }}" class="text-xs font-semibold text-brand-400 hover:text-brand-300 transition-colors">Ver todos →</a>
                    </div>
                    @if($abiertos->isEmpty())
                        <p class="text-sm text-zinc-500 -mt-2 mb-4">En este momento no hay restaurantes abiertos. Puedes mirar los menús y pedir cuando abran.</p>
                    @endif
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($sugeridos as $r)
                            @php $tE = (int) ($r->tiempo_entrega_min ?? 0); @endphp
                            <a href="{{ route('cliente.restaurantes.show', $r) }}"
                               data-reveal data-reveal-delay="{{ [0, 50, 90, 120, 145, 165][$loop->index] ?? 165 }}"
                               class="card-interactive overflow-hidden group hover:-translate-y-1">
                                <div class="relative h-28 sm:h-36 overflow-hidden bg-zinc-800">
                                    @if($r->fotoUrl())
                                        <img src="{{ $r->fotoUrl() }}" alt="" loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-zinc-600" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconoTienda }}"/></svg>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                    @if($r->promedio_estrellas)
                                        <span class="absolute top-2 right-2 bg-black/55 backdrop-blur-sm text-white text-[11px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                                            <span class="text-amber-400">★</span> {{ number_format($r->promedio_estrellas, 1) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3 sm:p-4">
                                    <p class="font-extrabold text-zinc-100 text-sm sm:text-base truncate group-hover:text-brand-400 transition-colors">{{ $r->nombre }}</p>
                                    <p class="text-[11px] sm:text-xs text-zinc-500 mt-1 flex flex-wrap items-center gap-x-2">
                                        <span>{{ $tE > 0 ? max(5, $tE - 5) . '–' . ($tE + 5) : '25–35' }} min</span>
                                        <span class="{{ $r->costo_domicilio > 0 ? '' : 'text-emerald-400 font-bold' }}">
                                            {{ $r->costo_domicilio > 0 ? 'Domicilio $' . number_format($r->costo_domicilio, 0, ',', '.') : 'Domicilio gratis' }}
                                        </span>
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ── Acceso rápido ────────────────────────────────── --}}
            <div>
                <h3 class="text-xs font-black text-zinc-500 uppercase tracking-widest mb-4" data-reveal="fade">Acceso rápido</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <a href="{{ route('cliente.restaurantes.index') }}"
                       data-reveal data-reveal-delay="0"
                       class="card p-5 flex items-center gap-4 group hover:-translate-y-0.5">
                        <div class="w-12 h-12 bg-gradient-to-br from-brand-400 to-brand-600 rounded-xl flex items-center justify-center text-white shadow-brand-sm shrink-0
                                    group-hover:scale-110 transition-transform duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconoTienda }}"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-zinc-100 group-hover:text-brand-400 transition-colors">Restaurantes</p>
                            <p class="text-zinc-500 text-xs mt-0.5">Busca un local o un plato</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-zinc-600 group-hover:text-brand-400 ml-auto shrink-0 transition-colors">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    <a href="{{ route('cliente.pedidos.index') }}"
                       data-reveal data-reveal-delay="60"
                       class="card p-5 flex items-center gap-4 group hover:-translate-y-0.5">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center text-white shadow-sm shrink-0
                                    group-hover:scale-110 transition-transform duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-zinc-100 group-hover:text-amber-400 transition-colors">Mis pedidos</p>
                            <p class="text-zinc-500 text-xs mt-0.5">Historial y calificaciones</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-zinc-600 group-hover:text-amber-400 ml-auto shrink-0 transition-colors">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>

                    {{-- Seguir pedido: lleva directo al pedido en curso si hay uno --}}
                    <a href="{{ $pedidoActivo ? route('cliente.pedidos.show', $pedidoActivo) : route('cliente.pedidos.index') }}"
                       data-reveal data-reveal-delay="110"
                       class="card p-5 flex items-center gap-4 group hover:-translate-y-0.5">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-sm shrink-0
                                    group-hover:scale-110 transition-transform duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-zinc-100 group-hover:text-emerald-400 transition-colors">Seguir pedido</p>
                            <p class="text-zinc-500 text-xs mt-0.5">
                                {{ $pedidoActivo ? 'Pedido #' . $pedidoActivo->id . ' · ' . $pedidoActivo->estadoLabel() : 'Sin pedidos en curso' }}
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-zinc-600 group-hover:text-emerald-400 ml-auto shrink-0 transition-colors">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
