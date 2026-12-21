<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Mi Plataforma') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..800&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Splash del scooter (una sola vez por sesión de navegador — ver script abajo). */
        #mp-splash{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;background:#0A0A0B;overflow:hidden;transition:opacity .45s ease;}
        html.mp-no-splash #mp-splash{display:none!important;}
        #mp-splash .orb{position:absolute;border-radius:9999px;filter:blur(60px);animation:mpOrb 9s ease-in-out infinite;}
        #mp-splash .orb-a{top:-6rem;left:-6rem;width:18rem;height:18rem;background:rgba(242,92,46,.22);}
        #mp-splash .orb-b{bottom:-6rem;right:-4rem;width:20rem;height:20rem;background:rgba(249,115,22,.12);animation-duration:13s;animation-direction:reverse;}
        @keyframes mpOrb{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-20px) scale(1.08)}66%{transform:translate(-20px,12px) scale(.93)}}
        #mp-splash .mp-linea{position:absolute;height:3px;border-radius:9999px;background:linear-gradient(90deg,transparent,rgba(242,92,46,.7),transparent);opacity:0;animation:mpLinea 1.1s ease-out forwards;}
        @keyframes mpLinea{0%{opacity:0;transform:translateX(30px) scaleX(.3)}25%{opacity:1}100%{opacity:0;transform:translateX(-70px) scaleX(1)}}
        #mp-splash .mp-scooter{font-size:4rem;line-height:1;display:inline-block;transform:translateX(-160px) scale(.8) rotate(-8deg);opacity:0;animation:mpScooterIn 1s cubic-bezier(.22,1.4,.36,1) forwards;filter:drop-shadow(0 10px 18px rgba(242,92,46,.35));}
        @keyframes mpScooterIn{0%{transform:translateX(-160px) scale(.8) rotate(-8deg);opacity:0}55%{transform:translateX(12px) scale(1.06) rotate(0);opacity:1}75%{transform:translateX(-6px) scale(1)}100%{transform:translateX(0) scale(1)}}
        #mp-splash .mp-fade{opacity:0;transform:translateY(10px);animation:mpFadeUp .6s ease-out forwards;}
        @keyframes mpFadeUp{to{opacity:1;transform:translateY(0)}}
    </style>
    <script>
        // Evita el "flash" del splash en páginas repetidas dentro de la misma
        // pestaña: si ya se mostró en esta sesión, lo ocultamos por CSS antes
        // de pintar (ver clase `mp-no-splash` arriba).
        try {
            if (sessionStorage.getItem('mp_splash_shown')) {
                document.documentElement.classList.add('mp-no-splash');
            } else {
                // El splash va a mostrarse: la entrada de la página espera
                // a que se retire (ver .mp-splash-activo en app.css).
                document.documentElement.classList.add('mp-splash-activo');
            }
        } catch (e) {}
    </script>
</head>
<body class="font-sans antialiased">

{{-- Splash tipo app (scooter acelerando), una sola vez por sesión del navegador —
     misma idea que `app_movil/lib/features/splash/splash_screen.dart`. --}}
<div id="mp-splash">
    <div class="relative flex flex-col items-center">
        <div class="relative h-20 flex items-center justify-center">
            <div class="mp-linea" style="width:70px;top:38%;animation-delay:.05s"></div>
            <div class="mp-linea" style="width:50px;top:55%;animation-delay:.15s"></div>
            <div class="mp-linea" style="width:38px;top:68%;animation-delay:.25s"></div>
            <span class="mp-scooter">🛵</span>
        </div>
        <div class="mp-fade mt-5" style="animation-delay:.95s">
            <x-application-logo class="w-14 h-14 mx-auto" />
        </div>
        <p class="mp-fade mt-4 text-zinc-100 font-semibold text-lg tracking-tight" style="animation-delay:1.25s">Mi Plataforma</p>
        <p class="mp-fade mt-1 text-zinc-500 text-xs font-mono" style="animation-delay:1.4s">Ubaté · Domicilios</p>
    </div>
</div>
<script>
    (function () {
        var el = document.getElementById('mp-splash');
        if (!el) return;
        var yaVisto = false;
        try { yaVisto = !!sessionStorage.getItem('mp_splash_shown'); } catch (e) {}
        if (yaVisto) { el.remove(); return; }
        try { sessionStorage.setItem('mp_splash_shown', '1'); } catch (e) {}
        setTimeout(function () {
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 450);
        }, 2100);
    })();
</script>

<div class="min-h-screen flex relative overflow-hidden bg-zinc-950" data-hero-luz>
    @include('partials.fondo-animado')


    {{-- ── Panel izquierdo — Marca (diseño "Noche": foto en blanco y negro, sin brillos) ── --}}
    <div class="hidden lg:flex lg:w-5/12 relative flex-col overflow-hidden border-r border-white/[0.07]">
        <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80"
             alt="" class="absolute inset-0 w-full h-full object-cover grayscale opacity-[0.16]">
        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/90 via-zinc-950/40 to-transparent"></div>

        <div class="relative z-10 flex flex-col justify-between h-full p-10">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5">
                <x-application-logo class="w-7 h-7" />
                <span class="text-zinc-100 font-semibold text-[15px] tracking-tight">Mi Plataforma</span>
                <span class="text-zinc-700" aria-hidden="true">/</span>
                <span class="text-zinc-500 text-sm">Ubaté</span>
            </a>

            <div>
                <h2 class="text-[40px] font-semibold text-zinc-50 leading-[1.05] mb-4" style="letter-spacing:-0.04em">
                    <span class="block">@foreach(['El', 'sabor', 'de', 'Ubaté,'] as $i => $w)<span class="blur-in" style="--d:{{ [0, 60, 110, 150][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
                    <span class="block text-zinc-500">@foreach(['en', 'tu', 'puerta.'] as $i => $w)<span class="blur-in" style="--d:{{ [210, 250, 280][$i] }}ms">{{ $w }}</span>{{ $loop->last ? '' : ' ' }}@endforeach</span>
                </h2>
                <p class="intro text-zinc-400 text-[15px] leading-relaxed mb-8 max-w-sm" style="--d:200ms;--rise:8px">
                    La plataforma de domicilios pensada para los negocios y clientes del municipio.
                </p>

                {{-- Un domicilio de verdad, en pequeño: sale del restaurante, recorre
                     la ruta y llega a la casa (check verde). Bucle de 9 s, en SVG. --}}
                <div class="intro mb-8 -mx-1" style="--d:240ms;--rise:8px" aria-hidden="true">
                    <svg viewBox="0 0 360 112" class="w-full h-auto" fill="none">
                        <path d="M 34 92 C 92 92 96 46 156 48 S 236 96 286 78 S 318 44 330 44" stroke="#3f3f46" stroke-width="1.5" stroke-dasharray="3 5" stroke-linecap="round"/>
                        <path d="M 34 92 C 92 92 96 46 156 48 S 236 96 286 78 S 318 44 330 44" pathLength="1" stroke="#f25c2e" stroke-width="2" stroke-linecap="round" stroke-dasharray="1 1" stroke-dashoffset="1">
                            <animate attributeName="stroke-dashoffset" dur="9s" repeatCount="indefinite" calcMode="spline"
                                     values="1;0;0" keyTimes="0;0.75;1" keySplines="0.45 0 0.55 1;0 0 1 1"/>
                            <animate attributeName="opacity" dur="9s" repeatCount="indefinite" values="1;1;0;0" keyTimes="0;0.86;0.95;1"/>
                        </path>

                        {{-- Restaurante con humo de cocina --}}
                        <g transform="translate(34 92)">
                            <g stroke="#a1a1aa" stroke-width="1.3" stroke-linecap="round" opacity="0.6">
                                <path d="M -5 -27 q -2.5 -3 0 -6 t 0 -6"><animateTransform attributeName="transform" type="translate" dur="1.6s" repeatCount="indefinite" values="0 2;0 -2;0 2"/></path>
                                <path d="M 1 -28 q -2.5 -3 0 -6 t 0 -6"><animateTransform attributeName="transform" type="translate" dur="1.9s" repeatCount="indefinite" values="0 -1;0 2;0 -1"/></path>
                                <path d="M 7 -27 q -2.5 -3 0 -6 t 0 -6"><animateTransform attributeName="transform" type="translate" dur="1.7s" repeatCount="indefinite" values="0 1;0 -2;0 1"/></path>
                            </g>
                            <rect x="-12" y="-21" width="24" height="19" rx="1.5" fill="#1c1c20" stroke="#52525b" stroke-width="1"/>
                            <path d="M -14 -22 L 14 -22 L 12 -15 L -12 -15 Z" fill="#f25c2e"/>
                            <path d="M -7 -22 L -6.4 -15 M 0 -22 L 0 -15 M 7 -22 L 6.4 -15" stroke="#0a0a0b" stroke-width="1.3" opacity="0.45"/>
                            <rect x="-9.5" y="-12" width="5" height="4" rx="0.6" fill="#fbbf24" opacity="0.85"/>
                            <rect x="4.5" y="-12" width="5" height="4" rx="0.6" fill="#fbbf24" opacity="0.85"/>
                            <rect x="-2.5" y="-10" width="5" height="8" rx="1" fill="#0a0a0b"/>
                        </g>

                        {{-- Casa: enciende la ventana y aparece el check al llegar --}}
                        <g transform="translate(330 44)">
                            <rect x="-10" y="-12" width="20" height="12" rx="1" fill="#1c1c20" stroke="#a1a1aa" stroke-width="1"/>
                            <path d="M -13 -11 L 0 -22 L 13 -11" stroke="#f4f4f5" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
                            <rect x="-2.5" y="-7.5" width="5" height="7.5" rx="0.6" fill="#0a0a0b"/>
                            <rect x="-8" y="-9" width="4" height="3.5" rx="0.5" fill="#3f3f46"/>
                            <rect x="4" y="-9" width="4" height="3.5" rx="0.5" fill="#3f3f46">
                                <animate attributeName="fill" dur="9s" repeatCount="indefinite" values="#3f3f46;#3f3f46;#fbbf24;#fbbf24;#3f3f46" keyTimes="0;0.75;0.77;0.95;1"/>
                            </rect>
                            <g transform="translate(13 -21)" opacity="0">
                                <animate attributeName="opacity" dur="9s" repeatCount="indefinite" values="0;0;1;1;0" keyTimes="0;0.75;0.79;0.93;1"/>
                                <circle r="5.5" fill="#34d399"/>
                                <path d="M -2.4 0.1 L -0.6 1.9 L 2.6 -1.6" stroke="#0a0a0b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                        </g>

                        {{-- Moto por la ruta --}}
                        <g opacity="0">
                            <animateMotion dur="9s" repeatCount="indefinite" rotate="auto" calcMode="spline"
                                           keyPoints="0;1;1" keyTimes="0;0.75;1" keySplines="0.45 0 0.55 1;0 0 1 1" path="M 34 92 C 92 92 96 46 156 48 S 236 96 286 78 S 318 44 330 44"/>
                            <animate attributeName="opacity" dur="9s" repeatCount="indefinite" values="0;1;1;0;0" keyTimes="0;0.04;0.76;0.84;1"/>
                            @include('partials.moto-svg', ['escala' => 1.05])
                        </g>
                    </svg>
                </div>

                <dl class="intro grid grid-cols-1 border-t border-white/[0.07]" style="--d:280ms;--rise:8px">
                    @foreach([
                        ['Restaurantes locales', 'Sin comisiones abusivas'],
                        ['Seguimiento en vivo', 'Cada pedido, en el mapa'],
                        ['Domiciliarios de Ubaté', 'Gente que conoce el municipio'],
                    ] as [$title, $sub])
                        <div class="flex items-baseline justify-between gap-4 py-3.5 border-b border-white/[0.07]">
                            <dt class="text-zinc-200 text-sm font-medium">{{ $title }}</dt>
                            <dd class="text-zinc-500 text-sm text-right">{{ $sub }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <p class="text-zinc-600 text-xs font-mono">© {{ date('Y') }} Mi Plataforma · Ubaté, Cundinamarca</p>
        </div>
    </div>

    {{-- ── Panel derecho — Formulario ─────────────────── --}}
    <div class="flex-1 flex flex-col relative overflow-hidden">

        <div class="lg:hidden relative z-10 flex items-center justify-between px-6 pt-6 pb-2 border-b border-white/[0.07]">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5">
                <x-application-logo class="w-7 h-7" />
                <span class="text-zinc-100 font-semibold text-[15px] tracking-tight">Mi Plataforma</span>
            </a>
            <a href="{{ route('welcome') }}" class="text-xs text-zinc-500 hover:text-zinc-200 transition-colors">← Inicio</a>
        </div>

        <div class="flex-1 flex items-center justify-center px-6 py-10 relative z-10">
            <div class="intro w-full max-w-md" style="--d:100ms;--rise:14px;--dur:550ms">
                {{ $slot }}
            </div>
        </div>
    </div>

</div>
</body>
</html>
