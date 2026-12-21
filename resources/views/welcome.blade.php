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
        /* Cuadrícula fina que se desvanece (fondo del hero, estilo Vercel). */
        .hero-grid {
            background-image:
                linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 0%, #000 30%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 0%, #000 30%, transparent 75%);
        }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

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
<section class="relative overflow-hidden bg-zinc-950" data-hero-luz>
    {{-- Fondo animado: luces que flotan, rayos desde arriba, cuadrícula con destellos. --}}
    <div class="aurora" aria-hidden="true">
        <div class="aurora-rayos"></div>
        <div class="aurora-luz aurora-luz-1"></div>
        <div class="aurora-luz aurora-luz-2"></div>
        <div class="aurora-luz aurora-luz-3"></div>
    </div>
    <div class="hero-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="pulsos" aria-hidden="true">
        {{-- Cada destello va sobre una línea de la cuadrícula de 64px (top/left múltiplos de 64). --}}
        @foreach([[128, 7, 0], [320, 9, 2.5], [512, 8, 5.2], [256, 11, 7.4]] as [$top, $t, $d])
            <span class="pulso-x" style="top:{{ $top }}px;--t:{{ $t }}s;--d:{{ $d }}s"></span>
        @endforeach
        @foreach([[384, 6, 1.2], [832, 7.5, 3.8], [1152, 6.5, 6.1], [640, 8, 9]] as [$left, $t, $d])
            <span class="pulso-y" style="left:{{ $left }}px;--t:{{ $t }}s;--d:{{ $d }}s"></span>
        @endforeach
    </div>
    <div class="hero-luz absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="relative max-w-6xl mx-auto px-6 pt-36 pb-20 lg:pt-44">
        <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-16 items-center">

            {{-- Texto --}}
            <div>
                <a href="#como-funciona" class="intro-fade inline-flex items-center gap-2 text-[13px] text-zinc-400 border border-white/10 bg-white/[0.03] hover:border-white/20 hover:text-zinc-200 transition-colors rounded-full pl-2 pr-3 py-1 mb-8">
                    <span class="relative flex h-2 w-2 ml-1">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    Entregando ahora en Ubaté, Cundinamarca
                    <span class="text-zinc-600" aria-hidden="true">→</span>
                </a>

                <h1 class="font-semibold text-zinc-50 leading-[0.98] mb-6" style="font-size:clamp(2.75rem, 6vw, 5.25rem);letter-spacing:-0.05em">
                    {{-- Palabra por palabra, saliendo de un desenfoque; retrasos que se acortan. --}}
                    <span class="block">@foreach(['El', 'sabor', 'de', 'Ubaté,'] as $i => $w)<span class="blur-in" style="--d:{{ [80, 140, 190, 230][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
                    <span class="block text-zinc-500">@foreach(['en', 'tu', 'puerta.'] as $i => $w)<span class="blur-in" style="--d:{{ [300, 340, 370][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
                </h1>

                <p class="intro text-zinc-400 text-lg leading-relaxed mb-10 max-w-md" style="--d:260ms;--rise:10px">
                    Los restaurantes del municipio, sin intermediarios nacionales y con cada pedido en el mapa, en tiempo real.
                </p>

                <div class="intro flex flex-wrap items-center gap-3 mb-12" style="--d:340ms;--rise:8px">
                    <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5">
                        Pedir ahora
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="#negocios" class="btn-secondary px-5 py-2.5">Tengo un negocio</a>
                </div>

                <div class="intro flex flex-wrap gap-x-5 gap-y-2 text-[13px] text-zinc-500" style="--d:420ms;--rise:6px">
                    @foreach(['Hamburguesas', 'Pizzas', 'Pollo', 'Asados', 'Bebidas'] as $tag)
                        <a href="{{ route('register') }}" class="hover:text-zinc-200 transition-colors">{{ $tag }}</a>
                    @endforeach
                </div>
            </div>

            {{-- Vista previa del seguimiento --}}
            <div class="intro hidden sm:block max-w-lg w-full mx-auto lg:max-w-none lg:mx-0" style="--d:200ms;--rise:24px;--dur:800ms">
                <div class="beam-border rounded-2xl border border-white/[0.08] bg-zinc-900/80 backdrop-blur p-1.5 shadow-[0_40px_120px_-30px_rgba(0,0,0,0.9)]">
                    <div class="rounded-xl border border-white/[0.06] bg-zinc-950 overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-white/[0.06]">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-zinc-800"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-zinc-800"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-zinc-800"></span>
                            </div>
                            <span class="font-mono text-[11px] text-zinc-600">pedido #47</span>
                        </div>

                        <div class="p-5 space-y-5">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-zinc-500 text-xs">Tu pedido</p>
                                    <p class="text-zinc-100 font-medium mt-0.5">Combo especial · El Pollo Don Luis</p>
                                </div>
                                <span class="badge-green">En camino</span>
                            </div>

                            <div>
                                <div class="grid grid-cols-4 gap-1.5">
                                    @foreach(['Confirmado', 'Preparando', 'En camino', 'Entregado'] as $i => $paso)
                                        <div>
                                            <div class="h-1 rounded-full {{ $i < 2 ? 'bg-zinc-300' : ($i === 2 ? 'bg-zinc-800 overflow-hidden' : 'bg-zinc-800') }}">
                                                @if($i === 2)<div class="intro-bar h-full bg-brand-500 rounded-full" style="width:60%;--d:700ms"></div>@endif
                                            </div>
                                            <p class="text-[10px] mt-1.5 {{ $i <= 2 ? 'text-zinc-400' : 'text-zinc-600' }}">{{ $paso }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="h-40 rounded-lg relative overflow-hidden bg-zinc-900 border border-white/[0.05]">
                                <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,0.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.035) 1px,transparent 1px);background-size:22px 22px"></div>
                                <div class="absolute top-1/2 left-0 right-0 h-px bg-zinc-800"></div>
                                <div class="absolute left-1/3 top-0 bottom-0 w-px bg-zinc-800"></div>
                                <div class="absolute left-2/3 top-0 bottom-0 w-px bg-zinc-800"></div>
                                {{-- Mapa: ruta + moto que la recorre (todo en un SVG sin deformar). --}}
                                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 420 160" preserveAspectRatio="xMidYMid meet" fill="none" aria-hidden="true">
                                    {{-- Ruta pendiente (punteada) --}}
                                    <path class="intro-draw" style="--d:850ms" d="M 50 96 C 120 96 135 40 205 42 S 315 88 370 80" stroke="#f25c2e" stroke-opacity="0.45" stroke-width="1.5" stroke-dasharray="4 4"/>
                                    {{-- Tramo ya recorrido: se llena detrás de la moto --}}
                                    <path d="M 50 96 C 120 96 135 40 205 42 S 315 88 370 80" pathLength="1" stroke="#f25c2e" stroke-width="2" stroke-linecap="round" stroke-dasharray="1 1" stroke-dashoffset="1">
                                        <animate attributeName="stroke-dashoffset" dur="6s" begin="1.6s" repeatCount="indefinite" calcMode="spline"
                                                 values="1;0;0" keyTimes="0;0.8;1" keySplines="0.65 0 0.35 1;0 0 1 1"/>
                                        <animate attributeName="opacity" dur="6s" begin="1.6s" repeatCount="indefinite"
                                                 values="1;1;1;0" keyTimes="0;0.8;0.92;1"/>
                                    </path>
                                    {{-- Restaurante (origen) y casa (destino) --}}
                                    <circle cx="50" cy="96" r="9" fill="#a1a1aa" opacity="0.15"/>
                                    <circle cx="50" cy="96" r="4.5" fill="#71717a"/>
                                    <circle cx="370" cy="80" r="9" fill="#fff" opacity="0.12">
                                        <animate attributeName="r" dur="2s" repeatCount="indefinite" values="7;12;7"/>
                                        <animate attributeName="opacity" dur="2s" repeatCount="indefinite" values="0.18;0;0.18"/>
                                    </circle>
                                    <circle cx="370" cy="80" r="4.5" fill="#f4f4f5"/>

                                    {{-- La moto: sigue la ruta e inclina con la curva (rotate="auto"). --}}
                                    <g opacity="0">
                                        <animateMotion dur="6s" begin="1.6s" repeatCount="indefinite" rotate="auto" calcMode="spline"
                                                       keyPoints="0;1;1" keyTimes="0;0.8;1" keySplines="0.65 0 0.35 1;0 0 1 1"
                                                       path="M 50 96 C 120 96 135 40 205 42 S 315 88 370 80"/>
                                        <animate attributeName="opacity" dur="6s" begin="1.6s" repeatCount="indefinite"
                                                 values="0;1;1;0;0" keyTimes="0;0.05;0.84;0.92;1"/>
                                        <g transform="scale(1.4)">
                                        {{-- Líneas de velocidad detrás --}}
                                        <g stroke="#fff" stroke-linecap="round" stroke-width="1.2">
                                            <line x1="-26" y1="-5" x2="-17" y2="-5" opacity="0.5">
                                                <animate attributeName="x1" dur="0.5s" repeatCount="indefinite" values="-24;-30;-24"/>
                                            </line>
                                            <line x1="-29" y1="1" x2="-19" y2="1" opacity="0.35">
                                                <animate attributeName="x1" dur="0.6s" repeatCount="indefinite" values="-27;-33;-27"/>
                                            </line>
                                        </g>
                                        {{-- Cuerpo con un leve rebote, como sobre la calle --}}
                                        <g>
                                            <animateTransform attributeName="transform" type="translate" dur="0.42s" repeatCount="indefinite" values="0 0;0 -0.9;0 0"/>
                                            <circle r="15" fill="#f25c2e" opacity="0.14"/>
                                            {{-- Ruedas --}}
                                            <circle cx="-8" cy="5" r="4" fill="#0a0a0b" stroke="#f4f4f5" stroke-width="1.6"/>
                                            <circle cx="9" cy="5" r="4" fill="#0a0a0b" stroke="#f4f4f5" stroke-width="1.6"/>
                                            {{-- Caja de domicilios --}}
                                            <rect x="-14" y="-11" width="9" height="8" rx="1.5" fill="#f25c2e"/>
                                            {{-- Chasis, asiento y manubrio --}}
                                            <path d="M -8 5 L -4 0 L 4 0 L 9 5" stroke="#f25c2e" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M -6 -2 L 1 -2" stroke="#f4f4f5" stroke-width="2.6" stroke-linecap="round"/>
                                            <path d="M 4 0 L 7 -8 L 10 -8" stroke="#f4f4f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            {{-- Conductor --}}
                                            <path d="M -2 -3 L 1 -9 L 6 -7" stroke="#d4d4d8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="1.5" cy="-12.5" r="2.8" fill="#f25c2e" stroke="#0a0a0b" stroke-width="0.8"/>
                                        </g>
                                        </g>
                                    </g>
                                </svg>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-zinc-300 text-xs font-medium">CM</div>
                                    <div>
                                        <p class="text-zinc-200 text-sm font-medium leading-none">Carlos M.</p>
                                        <p class="text-zinc-500 text-xs mt-1">Domiciliario · moto</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-mono text-zinc-100 text-sm">8 min</p>
                                    <p class="text-zinc-600 text-[11px]">llega aprox.</p>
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
     STATS BAR
══════════════════════════════════════════════ --}}
<section class="border-y border-white/[0.07] bg-zinc-950">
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
<section id="restaurantes" class="bg-zinc-950 py-24 px-6">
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
     CÓMO FUNCIONA
══════════════════════════════════════════════ --}}
<section id="como-funciona" class="bg-zinc-950 py-24 px-6 border-y border-white/[0.07]">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-16" data-reveal>
            <p class="text-zinc-500 text-sm font-mono mb-3">Sin complicaciones</p>
            <h2 class="text-4xl sm:text-5xl font-semibold text-zinc-50 mt-2">Pide en 3 pasos</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
            {{-- Connector --}}
            <div class="hidden md:block absolute top-14 left-[34%] right-[34%] h-px bg-gradient-to-r from-transparent via-brand-500/25 to-transparent z-0 pointer-events-none"></div>

            @foreach([
                ['1', 'Elige tu restaurante', 'Explora los negocios de Ubaté, su menú y precios directos sin intermediarios.', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['2', 'Haz tu pedido',        'Agrega lo que quieras, confirma tu dirección. Todo en menos de 2 minutos.',         'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ['3', 'Recíbelo en casa',     'Un domiciliario local lo lleva a tu puerta. Síguelo en tiempo real.',                'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
            ] as [$num, $title, $desc, $path])
                <div class="relative z-10 card p-8 text-center group hover:-translate-y-1 transition-all duration-300" data-reveal data-reveal-delay="{{ [1 => 70, 2 => 130, 3 => 180][(int) $num] }}">
                    <div class="relative mb-6 flex justify-center">
                        <div class="w-16 h-16 rounded-2xl bg-zinc-900 border border-white/[0.08] flex items-center justify-center">
                            <svg class="w-7 h-7 text-zinc-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $path }}"/>
                            </svg>
                        </div>
                        <div class="absolute -top-3 -right-1 w-7 h-7 bg-zinc-950 text-zinc-400 font-mono rounded-full flex items-center justify-center text-xs border border-white/15">{{ $num }}</div>
                    </div>
                    <h3 class="font-semibold text-zinc-100 text-xl mb-3">{{ $title }}</h3>
                    <p class="text-zinc-500 text-base leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     TESTIMONIOS
══════════════════════════════════════════════ --}}
<section class="bg-zinc-950 py-24 px-6">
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
<section id="negocios" class="bg-zinc-950 py-24 px-6 overflow-hidden border-y border-white/[0.07]">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Dashboard mockup (pure CSS) --}}
            <div class="relative order-2 lg:order-1" data-reveal data-reveal-delay="120">
                
                <div class="relative bg-zinc-900 border border-white/10 rounded-xl overflow-hidden shadow-[0_40px_120px_-30px_rgba(0,0,0,0.9)]">
                    {{-- Window chrome --}}
                    <div class="bg-zinc-950 px-5 py-3.5 border-b border-white/[0.07] flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-500/70"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500/70"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500/70"></div>
                        </div>
                        <span class="text-zinc-600 text-xs font-medium">Panel del restaurante — BurgerHouse</span>
                        <div class="flex items-center gap-1.5">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-green-400 text-[11px] font-bold">En vivo</span>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        {{-- Stat grid --}}
                        <div class="grid grid-cols-3 gap-3">
                            @foreach([
                                ['24',    'Pedidos hoy',  'from-brand-600 to-orange-500'],
                                ['$180K', 'Ingresos',     'from-purple-700 to-violet-600'],
                                ['4.9★',  'Rating',       'from-emerald-700 to-teal-600'],
                            ] as [$v, $l, $g])
                            <div class="bg-zinc-950 border border-white/[0.07] rounded-lg p-4">
                                <p class="font-mono text-zinc-100 text-xl leading-none">{{ $v }}</p>
                                <p class="text-white/55 text-[11px] mt-1.5 font-semibold">{{ $l }}</p>
                            </div>
                            @endforeach
                        </div>

                        {{-- Bar chart --}}
                        <div class="bg-white/[0.03] border border-white/[0.05] rounded-2xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-zinc-400 text-xs font-semibold">Pedidos esta semana</span>
                                <span class="text-brand-400 text-xs font-black">+24% ↑</span>
                            </div>
                            <div class="flex items-end gap-1.5 h-14">
                                @foreach([35,55,40,70,60,85,75] as $i => $h)
                                <div class="flex-1 rounded-t-md" style="height:{{ $h }}%;background:{{ $i === 5 ? '#f25c2e' : 'rgba(255,255,255,0.07)' }}"></div>
                                @endforeach
                            </div>
                            <div class="flex mt-2">
                                @foreach(['L','M','X','J','V','S','D'] as $d)
                                <span class="text-zinc-700 text-[10px] flex-1 text-center font-medium">{{ $d }}</span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Orders list --}}
                        <div class="space-y-2">
                            @foreach([
                                ['Combo 2x1',           '$28.000', 'Preparando', 'text-yellow-400 bg-yellow-400/10 border-yellow-400/20'],
                                ['Hamburguesa clásica', '$15.000', 'Confirmado', 'text-blue-400 bg-blue-400/10 border-blue-400/20'],
                            ] as [$name, $price, $status, $cls])
                            <div class="flex items-center justify-between bg-zinc-800/40 border border-white/[0.04] rounded-xl px-4 py-3">
                                <div>
                                    <p class="text-white text-xs font-bold">{{ $name }}</p>
                                    <p class="text-zinc-600 text-[10px] mt-0.5">Hace 3 min</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-zinc-200 text-xs font-black">{{ $price }}</span>
                                    <span class="text-[10px] font-bold px-2 py-1 rounded-full border {{ $cls }}">{{ $status }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Floating savings badge --}}
                <div class="absolute -top-5 -left-5 bg-zinc-900 border border-white/10 rounded-xl px-4 py-3 text-zinc-100">
                    <p class="text-[11px] font-semibold opacity-75">Ahorras vs. apps nacionales</p>
                    <p class="text-2xl font-black leading-tight">~30%</p>
                    <p class="text-[11px] opacity-60">en comisiones</p>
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
                    Las plataformas nacionales cobran hasta el 30% por pedido. Con Mi Plataforma controlás tus precios, tu menú y tu logística — directamente.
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
<section class="relative py-28 px-6 overflow-hidden bg-zinc-950">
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
<footer class="bg-zinc-950 px-6 pt-16 pb-8 border-t border-white/[0.07]">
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
                    La primera plataforma de domicilios diseñada para los negocios y clientes de Ubaté, Cundinamarca. Sin intermediarios nacionales.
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
