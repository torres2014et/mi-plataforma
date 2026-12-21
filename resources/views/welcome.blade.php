<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Plataforma — Domicilios en Ubaté</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..800&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

{{-- Foto del restaurante en 3D detrás de TODA la página: fija, se mueve al
     contrario del mouse, se acerca al bajar y tiene un zoom muy lento
     (interactions.js → initHero3D). --}}
<div class="fondo-foto" aria-hidden="true">
    <div class="fondo-foto-capa" data-scroll-profundo>
        <div class="fondo-foto-capa" data-profundidad="18">
            <img class="hero-foto-img" alt="" fetchpriority="high"
                 src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=2000&q=75">
        </div>
    </div>
    <div class="fondo-foto-velo"></div>
</div>

{{-- ══════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════ --}}
<header x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 24"
        :class="scrolled ? 'bg-zinc-950/75 border-white/[0.08]' : 'bg-transparent border-transparent'"
        class="fixed top-0 left-0 right-0 z-50 border-b backdrop-blur-xl transition-colors duration-200">
    <div class="max-w-6xl mx-auto px-6 h-14 flex items-center justify-between">

        <a href="{{ route('welcome') }}" class="flex items-center gap-2.5">
            <x-application-logo class="w-6 h-6" />
            <span class="font-semibold text-[15px] text-zinc-100 tracking-tight">Mi Plataforma</span>
        </a>

        <nav class="hidden md:flex items-center gap-1">
            <a href="#como-funciona" class="px-3 py-1.5 text-[13px] rounded-md text-zinc-400 hover:text-zinc-100 transition-colors">Cómo funciona</a>
            <a href="#restaurantes"  class="px-3 py-1.5 text-[13px] rounded-md text-zinc-400 hover:text-zinc-100 transition-colors">Restaurantes</a>
            <a href="#negocios"      class="px-3 py-1.5 text-[13px] rounded-md text-zinc-400 hover:text-zinc-100 transition-colors">Para negocios</a>
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary py-1.5 px-3 text-[13px]">Ir a mi panel</a>
            @else
                <a href="{{ route('login') }}"    class="btn-ghost py-1.5 px-3 text-[13px]">Ingresar</a>
                <a href="{{ route('register') }}" class="btn-primary py-1.5 px-3 text-[13px]">Crear cuenta</a>
            @endauth
        </div>
    </div>
</header>

{{-- ══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════ --}}
<section class="relative overflow-hidden min-h-[100svh] flex flex-col" data-hero-luz>
    @include('partials.fondo-animado')
    <?php
        // Negocios reales para la fila de fotos del hero.
        $heroRest = \App\Models\Restaurante::where('activo', true)->whereNotNull('imagen')->orderBy('id')->take(5)->get();
        $heroTotal = \App\Models\Restaurante::where('activo', true)->count();
    ?>

    <div class="relative flex-1 flex flex-col justify-end max-w-6xl w-full mx-auto px-6 pt-32 pb-14 sm:pb-16">

        <p class="intro-fade flex items-center gap-3 text-[13px] text-zinc-400 mb-8" style="--d:40ms">
            <span class="h-px w-8 bg-brand-500" aria-hidden="true"></span>
            Hecho en Ubaté, Cundinamarca
        </p>

        <h1 class="font-semibold text-zinc-50 leading-[0.92] max-w-5xl" style="font-size:clamp(3rem, 9vw, 7.5rem);letter-spacing:-0.055em">
            {{-- Palabra por palabra, saliendo de un desenfoque; retrasos que se acortan. --}}
            <span class="block">@foreach(['El', 'sabor', 'de', 'Ubaté,'] as $i => $w)<span class="blur-in" style="--d:{{ [80, 140, 190, 230][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
            <span class="block text-zinc-500">@foreach(['en', 'tu', 'puerta.'] as $i => $w)<span class="blur-in" style="--d:{{ [300, 340, 370][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
        </h1>

        <div class="intro mt-12 sm:mt-16 pt-8 border-t border-white/[0.1] grid gap-8 md:grid-cols-[1fr_auto] md:items-end" style="--d:300ms;--rise:10px">
            <p class="text-zinc-300 text-lg leading-relaxed max-w-md">
                Los sabores de la capital lechera, hechos por la gente de aquí. Pide a los negocios de tu pueblo y sigue tu pedido en el mapa hasta la puerta.
            </p>

            <div class="flex flex-col gap-5 md:items-end">
                @if($heroRest->isNotEmpty())
                    <a href="#restaurantes" class="group flex items-center gap-3">
                        <span class="flex -space-x-2.5">
                            @foreach($heroRest as $k => $r)
                                <img src="{{ $r->fotoUrl() }}" alt="{{ $r->nombre }}" loading="lazy"
                                     class="w-9 h-9 rounded-full object-cover border-2 border-zinc-950 bg-zinc-800 transition-transform duration-200 group-hover:-translate-y-0.5"
                                     style="transition-delay:{{ $k * 30 }}ms">
                            @endforeach
                        </span>
                        <span class="text-sm text-zinc-400 group-hover:text-zinc-200 transition-colors">
                            <span class="text-zinc-100 font-medium">{{ $heroTotal }} negocios</span> de Ubaté
                        </span>
                    </a>
                @endif
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('register') }}" class="btn-primary px-6 py-3">
                        Pedir ahora
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="#negocios" class="btn-secondary px-6 py-3">Tengo un negocio</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Señal para bajar --}}
    <a href="#como-funciona" class="intro-fade hidden sm:flex absolute bottom-6 left-1/2 -translate-x-1/2 flex-col items-center gap-2 text-[11px] text-zinc-500 hover:text-zinc-300 transition-colors" style="--d:700ms" aria-label="Bajar a Así llega tu pedido">
        <span class="baja-linea block w-px h-9 bg-white/15 overflow-hidden"><span class="block w-full h-1/2 bg-zinc-300"></span></span>
    </a>
</section>

{{-- ══════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════ --}}
<section class="border-y border-white/[0.07] bg-zinc-950/55 backdrop-blur-md">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 md:divide-x divide-white/[0.07]">
            @php($numRest = \App\Models\Restaurante::where('activo', true)->count())
            @foreach([
                [$numRest, $numRest === 1 ? 'restaurante de Ubaté' : 'restaurantes de Ubaté'],
                ['< 30',   'minutos en promedio'],
                ['0 %',    'de comisión inicial'],
                ['En vivo', 'seguimiento en el mapa'],
            ] as $k => [$stat, $label])
                <div class="py-8 {{ $k ? 'md:pl-8' : '' }}">
                    <p class="font-mono text-2xl text-zinc-100 tracking-tight" @if(is_int($stat)) data-countup @endif>{{ $stat }}</p>
                    <p class="text-sm text-zinc-500 mt-1">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     RESTAURANTES DESTACADOS
══════════════════════════════════════════════ --}}
<section id="restaurantes" class="py-24 px-6">
    <div class="max-w-7xl mx-auto">

        <div class="flex items-end justify-between mb-4" data-reveal>
            <div>
                <p class="text-zinc-500 text-sm font-mono mb-3">En la plataforma</p>
                <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 mt-1">Restaurantes en Ubaté</h2>
            </div>
            <a href="{{ route('register') }}" class="hidden sm:flex items-center gap-1.5 text-sm font-medium text-zinc-400 hover:text-zinc-100 transition-colors">
                Ver todos <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Category pills --}}
        <div class="flex gap-2 overflow-x-auto scrollbar-hide pb-6 mt-6" data-reveal="fade" data-reveal-delay="40">
            @foreach(['Todos', 'Hamburguesas', 'Pizzas', 'Saludable', 'Pollo', 'Bebidas', 'Rápido'] as $i => $cat)
                <button class="px-3.5 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200
                    {{ $i === 0 ? 'bg-zinc-100 text-zinc-900' : 'bg-zinc-900 text-zinc-500 border border-white/10 hover:border-white/20 hover:text-zinc-200' }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Restaurant cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Card 1 — warm orange gradient --}}
            <div data-reveal data-reveal-delay="60" class="group card overflow-hidden cursor-pointer hover:border-white/15">
                <div class="relative h-48 overflow-hidden" style="background-image:url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=70');background-size:cover;background-position:center">
                    <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(28,8,0,0.55) 0%,rgba(61,21,0,0.40) 55%,rgba(24,8,0,0.70) 100%)"></div>
                    <div class="absolute inset-0" style="background-image:radial-gradient(circle at 30% 55%,rgba(242,92,46,0.28) 0%,transparent 58%),radial-gradient(circle at 78% 20%,rgba(255,160,40,0.18) 0%,transparent 48%)"></div>
                    <div class="absolute inset-0 opacity-15" style="background-image:linear-gradient(rgba(255,255,255,0.07) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.07) 1px,transparent 1px);background-size:24px 24px"></div>
                    <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-zinc-900 to-transparent"></div>
                    <div class="absolute top-4 left-4 right-4 flex justify-between items-start">
                        <span class="bg-black/50 backdrop-blur-sm text-white text-sm font-bold px-3 py-1.5 rounded-full border border-white/10 flex items-center gap-1">
                            ⭐ 4.8 <span class="text-white/40 font-normal">(128)</span>
                        </span>
                        <span class="badge-green bg-zinc-950/70 backdrop-blur">Abierto</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="font-mono text-xs text-zinc-200 bg-zinc-950/70 backdrop-blur border border-white/10 px-2 py-1 rounded-md">25–35 min</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span class="text-white/30 text-[10px] font-black">Hamburguesas</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-zinc-100 text-xl truncate ">BurgerHouse Ubaté</h3>
                            <p class="text-zinc-600 text-base mt-0.5">Hamburguesas · Perros calientes · Combos</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-white/[0.07] flex items-center justify-center font-medium text-zinc-300 shrink-0">B</div>
                    </div>
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/[0.06]">
                        <span class="text-sm text-zinc-600">Mín: <strong class="text-zinc-300">$10.000</strong></span>
                        <span class="badge-orange">Envío gratis</span>
                    </div>
                </div>
            </div>

            {{-- Card 2 — purple gradient --}}
            <div data-reveal data-reveal-delay="120" class="group card overflow-hidden cursor-pointer hover:border-white/15">
                <div class="relative h-48 overflow-hidden" style="background-image:url('https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=70');background-size:cover;background-position:center">
                    <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(10,0,24,0.60) 0%,rgba(32,0,64,0.45) 55%,rgba(13,0,34,0.72) 100%)"></div>
                    <div class="absolute inset-0" style="background-image:radial-gradient(circle at 65% 35%,rgba(139,92,246,0.25) 0%,transparent 55%),radial-gradient(circle at 20% 70%,rgba(242,92,46,0.18) 0%,transparent 48%)"></div>
                    <div class="absolute inset-0 opacity-15" style="background-image:linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);background-size:24px 24px"></div>
                    <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-zinc-900 to-transparent"></div>
                    <div class="absolute top-4 left-4 right-4 flex justify-between items-start">
                        <span class="bg-black/50 backdrop-blur-sm text-white text-sm font-bold px-3 py-1.5 rounded-full border border-white/10 flex items-center gap-1">
                            ⭐ 4.7 <span class="text-white/40 font-normal">(89)</span>
                        </span>
                        <span class="badge-green bg-zinc-950/70 backdrop-blur">Abierto</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="font-mono text-xs text-zinc-200 bg-zinc-950/70 backdrop-blur border border-white/10 px-2 py-1 rounded-md">30–45 min</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span class="text-white/30 text-[10px] font-black">Carnes · Parrilla</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-zinc-100 text-xl truncate ">La Carnita Criolla</h3>
                            <p class="text-zinc-600 text-base mt-0.5">Carnes · Parrilla · Combos</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-white/[0.07] flex items-center justify-center font-medium text-zinc-300 shrink-0">L</div>
                    </div>
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/[0.06]">
                        <span class="text-sm text-zinc-600">Mín: <strong class="text-zinc-300">$15.000</strong></span>
                        <span class="badge-orange">Popular 🔥</span>
                    </div>
                </div>
            </div>

            {{-- Card 3 — green gradient --}}
            <div data-reveal data-reveal-delay="170" class="group card overflow-hidden cursor-pointer hover:border-white/15">
                <div class="relative h-48 overflow-hidden" style="background-image:url('https://images.unsplash.com/photo-1598103442097-8b74394b95c6?auto=format&fit=crop&w=800&q=70');background-size:cover;background-position:center">
                    <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(3,16,0,0.55) 0%,rgba(13,40,0,0.40) 55%,rgba(6,20,0,0.70) 100%)"></div>
                    <div class="absolute inset-0" style="background-image:radial-gradient(circle at 45% 30%,rgba(132,204,22,0.22) 0%,transparent 55%),radial-gradient(circle at 80% 70%,rgba(242,92,46,0.14) 0%,transparent 48%)"></div>
                    <div class="absolute inset-0 opacity-15" style="background-image:linear-gradient(rgba(255,255,255,0.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.06) 1px,transparent 1px);background-size:24px 24px"></div>
                    <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-zinc-900 to-transparent"></div>
                    <div class="absolute top-4 left-4 right-4 flex justify-between items-start">
                        <span class="bg-black/50 backdrop-blur-sm text-white text-sm font-bold px-3 py-1.5 rounded-full border border-white/10 flex items-center gap-1">
                            ⭐ 4.9 <span class="text-white/40 font-normal">(204)</span>
                        </span>
                        <span class="badge-green bg-zinc-950/70 backdrop-blur">Abierto</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="font-mono text-xs text-zinc-200 bg-zinc-950/70 backdrop-blur border border-white/10 px-2 py-1 rounded-md">20–30 min</span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span class="text-white/30 text-[10px] font-black">Pollo asado</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-zinc-100 text-xl truncate ">Pollos Don Luis</h3>
                            <p class="text-zinc-600 text-base mt-0.5">Pollo asado · Pernil · Acompañantes</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-white/[0.07] flex items-center justify-center font-medium text-zinc-300 shrink-0">P</div>
                    </div>
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/[0.06]">
                        <span class="text-sm text-zinc-600">Mín: <strong class="text-zinc-300">$12.000</strong></span>
                        <span class="badge-green">Más pedidos ⭐</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     CÓMO FUNCIONA — un pedido de principio a fin.
     Izquierda: los tres pasos. Derecha: una pantalla que muestra cada paso
     con restaurantes y platos reales. En escritorio avanza con el scroll
     (la sección queda fija mientras bajas); en celular cambia sola.
     interactions.js → initPasos
══════════════════════════════════════════════ --}}
<?php
    // Bloque PHP normal (no la directiva de Blade): choca con las directivas de una línea de más arriba.
    $pasoRest = \App\Models\Restaurante::where('activo', true)->orderBy('id')->take(4)->get();
    $pasoElegido = $pasoRest->first();
    $pasoPlatos = $pasoElegido
        ? $pasoElegido->productosDisponibles()->orderBy('id')->take(3)->get(['id', 'nombre', 'precio'])
        : collect();
    $pasoSubtotal = $pasoPlatos->sum('precio');
    $pasoDomicilio = (float) ($pasoElegido->costo_domicilio ?? 0);
    $pasos = [
        ['Elige el restaurante', 'Busca entre los negocios de Ubaté y mira su menú con los precios de siempre.'],
        ['Arma tu pedido', 'Agrega los platos, revisa el total y confirma la dirección de entrega.'],
        ['Recíbelo en la puerta', 'Un domiciliario del municipio lo lleva. Lo ves avanzar en el mapa.'],
    ];
?>
<section id="como-funciona" class="relative bg-zinc-950/45 backdrop-blur-sm border-y border-white/[0.07]" data-pasos>
    <div class="md:h-[250vh]">
        <div class="md:sticky md:top-0 md:h-screen flex items-center px-6 py-24 md:py-0">
            <div class="max-w-6xl mx-auto w-full grid md:grid-cols-[1fr_1.05fr] gap-12 md:gap-20 items-center">

                {{-- Pasos --}}
                <div>
                    <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 leading-[1.05]" style="letter-spacing:-0.035em" data-reveal>
                        Así llega<br><span class="text-zinc-500">tu pedido.</span>
                    </h2>

                    <ol class="mt-10 relative">
                        {{-- Riel con el avance --}}
                        <span class="absolute left-[7px] top-2 bottom-2 w-px bg-white/[0.08]" aria-hidden="true"></span>
                        <span data-pasos-riel class="absolute left-[7px] top-2 bottom-2 w-px bg-brand-500 origin-top" style="transform:scaleY(0)" aria-hidden="true"></span>

                        @foreach($pasos as $i => [$titulo, $texto])
                            <li class="relative pl-10 paso" data-paso="{{ $i }}">
                                <span class="paso-punto absolute left-0 top-[1.15rem] w-[15px] h-[15px] rounded-full border border-white/20 bg-zinc-950" aria-hidden="true"></span>
                                <button type="button" class="paso-boton block w-full text-left py-3.5 focus-visible:outline-none" data-paso-ir="{{ $i }}">
                                    <span class="paso-titulo block text-2xl sm:text-[28px] font-semibold tracking-tight">{{ $titulo }}</span>
                                    <span class="collapse-rows paso-texto">
                                        <span class="block overflow-hidden">
                                            <span class="block text-zinc-400 text-base leading-relaxed pt-2 max-w-sm">{{ $texto }}</span>
                                        </span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Pantalla --}}
                <div class="relative" data-reveal="fade">
                    <div class="pasos-pantalla relative mx-auto max-w-[26rem] rounded-2xl border border-white/[0.09] bg-zinc-950/85 backdrop-blur-xl shadow-[0_40px_120px_-30px_rgba(0,0,0,0.9)] overflow-hidden">
                        <div class="flex items-center gap-1.5 px-4 h-10 border-b border-white/[0.06]">
                            <span class="w-2 h-2 rounded-full bg-zinc-700"></span><span class="w-2 h-2 rounded-full bg-zinc-700"></span><span class="w-2 h-2 rounded-full bg-zinc-700"></span>
                            <span data-pasos-url class="ml-3 text-[11px] font-mono text-zinc-500 truncate">mi-plataforma / restaurantes</span>
                        </div>

                        <div class="relative h-[25rem]">

                            {{-- Escena 1: elegir --}}
                            <div class="escena p-5" data-escena="0">
                                <div class="flex items-center gap-2 h-10 px-3 rounded-lg bg-zinc-900 border border-white/[0.07] text-sm text-zinc-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
                                    <span class="escena-escribe">Pollo, pizza, asados…</span>
                                </div>
                                <ul class="mt-4 space-y-2">
                                    @foreach($pasoRest as $k => $r)
                                        <li class="escena-item flex items-center gap-3 p-2.5 rounded-xl border {{ $pasoElegido && $r->id === $pasoElegido->id ? 'escena-elegido border-white/[0.07]' : 'border-transparent' }}" style="--i:{{ $k }}">
                                            @if($r->fotoUrl())
                                                <img src="{{ $r->fotoUrl() }}" alt="" loading="lazy" class="w-11 h-11 rounded-lg object-cover bg-zinc-800">
                                            @else
                                                <span class="w-11 h-11 rounded-lg bg-zinc-800"></span>
                                            @endif
                                            <span class="min-w-0 flex-1">
                                                <span class="block text-zinc-100 text-sm font-medium truncate">{{ $r->nombre }}</span>
                                                <span class="block text-zinc-500 text-xs mt-0.5">{{ max(5, ($r->tiempo_entrega_min ?? 30) - 5) }}–{{ ($r->tiempo_entrega_min ?? 30) + 5 }} min · {{ (float) $r->costo_domicilio > 0 ? 'Domicilio $'.number_format($r->costo_domicilio, 0, ',', '.') : 'Domicilio gratis' }}</span>
                                            </span>
                                            @if($pasoElegido && $r->id === $pasoElegido->id)
                                                <span class="escena-check w-6 h-6 rounded-full bg-brand-500 flex items-center justify-center shrink-0">
                                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="m5 12 5 5 9-10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- Escena 2: pedir --}}
                            <div class="escena p-5 flex flex-col" data-escena="1">
                                <p class="text-zinc-500 text-xs">Tu pedido en</p>
                                <p class="text-zinc-100 font-medium">{{ $pasoElegido->nombre ?? 'Tu restaurante' }}</p>
                                <ul class="mt-4 divide-y divide-white/[0.06] border-y border-white/[0.06]">
                                    @foreach($pasoPlatos as $k => $plato)
                                        <li class="escena-item flex items-center justify-between gap-3 py-3 text-sm" style="--i:{{ $k }}">
                                            <span class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-5 h-5 rounded bg-zinc-800 text-zinc-300 text-[11px] font-mono flex items-center justify-center shrink-0">1</span>
                                                <span class="text-zinc-200 truncate">{{ $plato->nombre }}</span>
                                            </span>
                                            <span class="font-mono text-zinc-400 shrink-0">${{ number_format($plato->precio, 0, ',', '.') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <dl class="mt-4 space-y-1.5 text-sm">
                                    <div class="flex justify-between text-zinc-500"><dt>Subtotal</dt><dd class="font-mono">${{ number_format($pasoSubtotal, 0, ',', '.') }}</dd></div>
                                    <div class="flex justify-between text-zinc-500"><dt>Domicilio</dt><dd class="font-mono">{{ $pasoDomicilio > 0 ? '$'.number_format($pasoDomicilio, 0, ',', '.') : 'Gratis' }}</dd></div>
                                    <div class="flex justify-between text-zinc-100 font-medium pt-1.5"><dt>Total</dt><dd class="font-mono">${{ number_format($pasoSubtotal + $pasoDomicilio, 0, ',', '.') }}</dd></div>
                                </dl>
                                <div class="mt-auto">
                                    <p class="text-zinc-500 text-xs mb-2 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                        Entregar en tu dirección
                                    </p>
                                    <span class="escena-boton btn-primary w-full justify-center">Confirmar pedido</span>
                                </div>
                            </div>

                            {{-- Escena 3: recibir --}}
                            <div class="escena p-5 flex flex-col" data-escena="2">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-zinc-500 text-xs">Pedido de {{ $pasoElegido->nombre ?? 'tu restaurante' }}</p>
                                        <p class="text-zinc-100 font-medium">Va en camino</p>
                                    </div>
                                    <span class="badge-blue">En camino</span>
                                </div>
                                <div class="relative mt-4 flex-1 rounded-xl overflow-hidden bg-zinc-900 border border-white/[0.06]">
                                    <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,0.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.035) 1px,transparent 1px);background-size:22px 22px"></div>
                                    <?php $pasoRuta = 'M 40 196 C 110 196 100 120 170 116 S 250 160 290 110 S 300 60 330 52'; ?>
                                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 370 240" preserveAspectRatio="xMidYMid meet" fill="none" aria-hidden="true">
                                        <path d="{{ $pasoRuta }}" stroke="#f25c2e" stroke-opacity="0.4" stroke-width="1.5" stroke-dasharray="4 4"/>
                                        <path d="{{ $pasoRuta }}" pathLength="1" stroke="#f25c2e" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="1 1" stroke-dashoffset="1">
                                            <animate attributeName="stroke-dashoffset" dur="7s" repeatCount="indefinite" calcMode="spline" values="1;0;0" keyTimes="0;0.8;1" keySplines="0.45 0 0.55 1;0 0 1 1"/>
                                        </path>
                                        <g transform="translate(40 196)">
                                            <rect x="-12" y="-21" width="24" height="19" rx="1.5" fill="#1c1c20" stroke="#52525b"/>
                                            <path d="M -14 -22 L 14 -22 L 12 -15 L -12 -15 Z" fill="#f25c2e"/>
                                            <rect x="-2.5" y="-10" width="5" height="8" rx="1" fill="#0a0a0b"/>
                                        </g>
                                        <g transform="translate(330 52)">
                                            <rect x="-10" y="-12" width="20" height="12" rx="1" fill="#1c1c20" stroke="#a1a1aa"/>
                                            <path d="M -13 -11 L 0 -22 L 13 -11" stroke="#f4f4f5" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
                                            <rect x="-2.5" y="-7.5" width="5" height="7.5" rx="0.6" fill="#0a0a0b"/>
                                        </g>
                                        <g opacity="0">
                                            <animateMotion dur="7s" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;0.8;1" keySplines="0.45 0 0.55 1;0 0 1 1" path="{{ $pasoRuta }}"/>
                                            <animate attributeName="opacity" dur="7s" repeatCount="indefinite" values="0;1;1;0;0" keyTimes="0;0.04;0.8;0.88;1"/>
                                            @include('partials.moto-svg', ['escala' => 1.2])
                                        </g>
                                    </svg>
                                </div>
                                <div class="flex items-center justify-between pt-4">
                                    <p class="text-zinc-400 text-sm">Domiciliario de Ubaté · moto</p>
                                    <p class="font-mono text-zinc-100 text-sm">{{ $pasoElegido->tiempo_entrega_min ?? 30 }} min</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     TESTIMONIOS
══════════════════════════════════════════════ --}}
<section class="py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-14" data-reveal>
            <p class="text-zinc-500 text-sm font-mono mb-3">Lo que dicen</p>
            <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 mt-2">Clientes de Ubaté</h2>
            <p class="text-zinc-600 text-lg mt-3 max-w-lg mx-auto">Personas reales que ya piden con nosotros</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="card p-7 hover:-translate-y-1 transition-all duration-300" data-reveal="fade" data-reveal-delay="60">
                <div class="flex gap-1 mb-5">@for ($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                <p class="text-zinc-400 text-base leading-relaxed mb-6">"Me parece increíble que ahora pueda pedir comida sin salir de casa. El domiciliario llegó súper rápido y el combo venía tal y como lo pedí."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-zinc-800 border border-white/[0.07] rounded-full flex items-center justify-center font-medium text-zinc-300 text-sm">LA</div>
                    <div><p class="text-base font-bold text-white">Laura Abril</p><p class="text-sm text-zinc-700">Ubaté, Cundinamarca</p></div>
                </div>
            </div>

            <div data-reveal="fade" data-reveal-delay="120" class="card p-7 md:-translate-y-3 hover:-translate-y-4 transition-all duration-300" style="border-color:rgba(242,92,46,0.18);box-shadow:0 0 0 1px rgba(242,92,46,0.12),0 4px 28px rgba(0,0,0,0.45)">
                <div class="flex gap-1 mb-5">@for ($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                <p class="text-zinc-400 text-base leading-relaxed mb-6">"Por fin una plataforma que apoya a los negocios del pueblo. El seguimiento en tiempo real da mucha tranquilidad. Ya pedí tres veces esta semana."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-zinc-800 border border-white/[0.07] rounded-full flex items-center justify-center font-medium text-zinc-300 text-sm">CM</div>
                    <div><p class="text-base font-bold text-white">Carlos Moreno</p><p class="text-sm text-zinc-700">Ubaté, Cundinamarca</p></div>
                </div>
            </div>

            <div class="card p-7 hover:-translate-y-1 transition-all duration-300" data-reveal="fade" data-reveal-delay="170">
                <div class="flex gap-1 mb-5">@for ($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                <p class="text-zinc-400 text-base leading-relaxed mb-6">"El envío fue rápido y la comida llegó calientica. Además siento que estoy apoyando a los restaurantes del municipio. 100% recomendado."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-zinc-800 border border-white/[0.07] rounded-full flex items-center justify-center font-medium text-zinc-300 text-sm">SR</div>
                    <div><p class="text-base font-bold text-white">Sandra Rojas</p><p class="text-sm text-zinc-700">Ubaté, Cundinamarca</p></div>
                </div>
            </div>

        </div>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-6 text-center sm:text-left">
            <div>
                <p class="text-4xl sm:text-5xl font-semibold text-zinc-50">4.9</p>
                <div class="flex gap-1 justify-center sm:justify-start mt-1">@for ($i = 0; $i < 5; $i++)<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
            </div>
            <div class="hidden sm:block w-px h-12 bg-white/10"></div>
            <p class="text-zinc-600 text-base max-w-xs leading-relaxed">Calificación promedio basada en pedidos realizados en Ubaté durante el piloto.</p>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     PARA NEGOCIOS
══════════════════════════════════════════════ --}}
<section id="negocios" class="bg-zinc-950/45 backdrop-blur-sm py-24 px-6 overflow-hidden border-y border-white/[0.07]">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Vista de ejemplo del panel del restaurante (con el nombre y los platos
                 reales del primer negocio). Llega un pedido nuevo cada pocos segundos. --}}
            <?php
                $panelRest = \App\Models\Restaurante::where('activo', true)->orderBy('id')->first();
                $panelPlatos = $panelRest
                    ? $panelRest->productosDisponibles()->orderBy('id')->take(3)->get(['nombre', 'precio'])
                    : collect();
                $panelSemana = [38, 52, 44, 63, 58, 81, 72];
                $pts = collect($panelSemana)->map(fn ($v, $i) => [round($i * (300 / 6), 1), round(96 - $v, 1)]);
                $panelLinea = 'M ' . $pts->map(fn ($p) => $p[0] . ' ' . $p[1])->implode(' L ');
                $panelArea = $panelLinea . ' L 300 110 L 0 110 Z';
                $ultimo = $pts->last();
            ?>
            <div class="relative order-2 lg:order-1" data-reveal data-reveal-delay="120">
                <div class="relative rounded-2xl border border-white/[0.09] bg-zinc-950/85 backdrop-blur-xl overflow-hidden shadow-[0_40px_120px_-30px_rgba(0,0,0,0.9)]">
                    <div class="flex items-center justify-between px-5 h-11 border-b border-white/[0.06]">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-zinc-700"></span><span class="w-2 h-2 rounded-full bg-zinc-700"></span><span class="w-2 h-2 rounded-full bg-zinc-700"></span>
                            <span class="ml-3 text-[11px] font-mono text-zinc-500 truncate">panel / {{ \Illuminate\Support\Str::slug($panelRest->nombre ?? 'mi-restaurante') }}</span>
                        </div>
                        <span class="text-[11px] text-zinc-600">Vista de ejemplo</span>
                    </div>

                    <div class="p-6">
                        {{-- Ventas + curva de la semana --}}
                        <div class="flex items-end justify-between gap-4">
                            <div>
                                <p class="text-zinc-500 text-xs">Ventas de la semana</p>
                                <p class="font-mono text-zinc-50 text-3xl mt-1 tracking-tight">$1.240.000</p>
                            </div>
                            <div class="flex gap-6 text-right">
                                <div><p class="font-mono text-zinc-100 text-lg leading-none">86</p><p class="text-zinc-500 text-[11px] mt-1">pedidos</p></div>
                                <div><p class="font-mono text-zinc-100 text-lg leading-none">31 min</p><p class="text-zinc-500 text-[11px] mt-1">entrega prom.</p></div>
                            </div>
                        </div>

                        <svg class="panel-curva mt-5 w-full h-28 overflow-visible" viewBox="0 0 300 110" preserveAspectRatio="none" fill="none" data-dibuja aria-hidden="true">
                            <defs>
                                <linearGradient id="panelRelleno" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#f25c2e" stop-opacity="0.14"/>
                                    <stop offset="1" stop-color="#f25c2e" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            @foreach([28, 56, 84] as $gy)
                                <path d="M0 {{ $gy }} H300" stroke="#ffffff" stroke-opacity="0.05" vector-effect="non-scaling-stroke"/>
                            @endforeach
                            <path class="panel-area" d="{{ $panelArea }}" fill="url(#panelRelleno)"/>
                            <path class="panel-linea" d="{{ $panelLinea }}" pathLength="1" stroke="#f25c2e" stroke-width="2" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                        </svg>
                        <div class="relative">
                            <span class="panel-punto absolute w-2.5 h-2.5 rounded-full bg-brand-500 border-2 border-zinc-950" style="right:-5px;top:-{{ round((110 - $ultimo[1]) / 110 * 112 + 5) }}px"></span>
                        </div>
                        <div class="flex justify-between mt-2 text-[10px] text-zinc-600 font-mono">
                            @foreach(['L','M','X','J','V','S','D'] as $d)<span>{{ $d }}</span>@endforeach
                        </div>

                        {{-- Pedidos: llega uno nuevo arriba, en bucle --}}
                        <div class="mt-6 border-t border-white/[0.06]">
                            @if($panelPlatos->isNotEmpty())
                                <div class="panel-nuevo grid">
                                    <div class="overflow-hidden min-h-0">
                                        <div class="flex items-center justify-between gap-3 py-3 border-b border-white/[0.06]">
                                            <div class="min-w-0 flex items-center gap-3">
                                                <span class="w-1.5 h-1.5 rounded-full bg-brand-500 shrink-0"></span>
                                                <div class="min-w-0">
                                                    <p class="text-zinc-100 text-sm truncate">Nuevo pedido · {{ $panelPlatos->first()->nombre }}</p>
                                                    <p class="text-zinc-500 text-[11px] mt-0.5">Ahora mismo</p>
                                                </div>
                                            </div>
                                            <span class="badge-orange shrink-0">Pendiente</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @foreach($panelPlatos->skip(1) as $k => $plato)
                                <div class="flex items-center justify-between gap-3 py-3 border-b border-white/[0.06] last:border-0">
                                    <div class="min-w-0">
                                        <p class="text-zinc-300 text-sm truncate">{{ $plato->nombre }}</p>
                                        <p class="text-zinc-600 text-[11px] mt-0.5">Hace {{ $k === 1 ? 4 : 12 }} min</p>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="font-mono text-zinc-400 text-sm">${{ number_format($plato->precio, 0, ',', '.') }}</span>
                                        <span class="{{ $k === 1 ? 'badge-orange' : 'badge-blue' }}">{{ $k === 1 ? 'Preparando' : 'En camino' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Nota flotante --}}
                <div class="absolute -bottom-6 -right-3 sm:-right-6 rounded-xl border border-white/10 bg-zinc-900/90 backdrop-blur-md px-4 py-3 shadow-[0_20px_60px_-20px_rgba(0,0,0,0.9)]">
                    <p class="flex items-center gap-2 text-zinc-100 text-sm font-medium"><span class="h-px w-5 bg-brand-500"></span>Cada venta se queda en Ubaté</p>
                </div>
            </div>

            {{-- Text --}}
            <div class="order-1 lg:order-2" data-reveal>
                <p class="text-zinc-500 text-sm font-mono mb-3">Para negocios locales</p>
                <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 leading-tight mb-5">
                    Haz crecer tu restaurante<br>
                    <span class="text-gradient">sin pagar fortunas</span>
                </h2>
                <p class="text-zinc-500 text-lg leading-relaxed mb-8">
                    Tus clientes ya te conocen: ahora te encuentran desde el celular. Tú manejas tus precios, tu menú y tus domicilios, y cada venta se queda en el pueblo.
                </p>

                <div class="space-y-4 mb-10">
                    @foreach([
                        'Gestiona tu catálogo de productos en minutos',
                        'Recibe y confirma pedidos en tiempo real',
                        'Control total sin depender de intermediarios',
                        'Piloto inicial con establecimientos en Ubaté',
                    ] as $item)
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-brand-500/12 border border-brand-500/25 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-zinc-300 text-base">{{ $item }}</p>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('login') }}" class="btn-primary px-8 py-4 text-base rounded-2xl">
                    Ingresar como restaurante
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     CTA FINAL
══════════════════════════════════════════════ --}}
<section class="relative py-28 px-6 overflow-hidden">
    {{-- Background atmosphere --}}
    <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(ellipse 80% 60% at 50% 50%,rgba(242,92,46,0.10) 0%,transparent 70%)"></div>
    <div class="absolute inset-0 pointer-events-none" style="background-image:radial-gradient(circle at 1px 1px,rgba(255,255,255,0.03) 1px,transparent 0);background-size:32px 32px"></div>
    {{-- Decorative rings --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-white/[0.04] rounded-full pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] border border-white/[0.05] rounded-full pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[200px] h-[200px] border border-brand-500/10 rounded-full pointer-events-none"></div>

    <div class="relative max-w-3xl mx-auto text-center" data-reveal>
        <p class="text-zinc-500 text-sm font-mono mb-3">Comienza hoy</p>
        <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 mb-5 leading-tight">
            Empieza a pedir<br>en Ubaté ahora mismo
        </h2>
        <p class="text-zinc-600 text-xl mb-12 max-w-xl mx-auto leading-relaxed">
            Únete a la primera plataforma de delivery pensada para los negocios y clientes de Ubaté, Cundinamarca
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center gap-2.5 px-6 py-3 bg-zinc-50 text-zinc-900 font-medium rounded-lg hover:bg-white transition-colors duration-300 text-lg">
                Crear cuenta gratis
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white/[0.04] border border-white/10 text-zinc-100 font-medium rounded-lg hover:bg-white/[0.08] transition-colors duration-200 text-lg">
                Ya tengo cuenta
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════ --}}
<footer class="bg-zinc-950/80 backdrop-blur-md px-6 pt-16 pb-8 border-t border-white/[0.07]">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/[0.07]">

            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5 mb-4">
                    <x-application-logo class="w-9 h-9" />
                    <div>
                        <p class="text-white font-black text-xl leading-none">Mi Plataforma</p>
                        <p class="text-zinc-600 text-sm mt-0.5">Ubaté, Cundinamarca</p>
                    </div>
                </div>
                <p class="text-zinc-700 text-base leading-relaxed max-w-xs">
                    La plataforma de domicilios hecha en Ubaté, Cundinamarca, para los negocios y las familias del pueblo.
                </p>
            </div>

            <div>
                <p class="text-white font-bold text-sm mb-5">Plataforma</p>
                <div class="space-y-3">
                    <a href="{{ route('register') }}"   class="block text-zinc-600 text-base hover:text-white transition-colors">Registrarse</a>
                    <a href="{{ route('login') }}"      class="block text-zinc-600 text-base hover:text-white transition-colors">Iniciar sesión</a>
                    <a href="#como-funciona"            class="block text-zinc-600 text-base hover:text-white transition-colors">Cómo funciona</a>
                </div>
            </div>

            <div>
                <p class="text-white font-bold text-sm mb-5">Actores</p>
                <div class="space-y-3">
                    <a href="{{ route('register') }}" class="block text-zinc-600 text-base hover:text-white transition-colors">Para clientes</a>
                    <a href="{{ route('login') }}"    class="block text-zinc-600 text-base hover:text-white transition-colors">Para restaurantes</a>
                    <a href="{{ route('login') }}"    class="block text-zinc-600 text-base hover:text-white transition-colors">Para domiciliarios</a>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-zinc-800 text-sm">© {{ date('Y') }} Mi Plataforma. Hecho en Ubaté, Cundinamarca.</p>
            <div class="flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-zinc-800 text-sm">Sistema operativo</span>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
