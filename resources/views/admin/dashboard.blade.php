<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-black text-white text-xl">Panel de Administración</h2>
                <p class="text-sm text-zinc-500 mt-0.5">Visión general de la plataforma · Ubaté</p>
            </div>
            <span class="badge-orange">Admin</span>
        </div>
    </x-slot>

    <style>
        @keyframes heroReveal  { from { opacity:0; transform: translateY(22px); } to { opacity:1; transform: translateY(0); } }
        @keyframes heroPulse   { 0%,100% { opacity:1; } 50% { opacity:.35; } }

        .hero-card  { animation: heroReveal .7s cubic-bezier(.22,1,.36,1) both; }
        .hero-bg { background:#131315; }
        .hero-dot   { animation: heroPulse 1.8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) {
            .hero-card, .hero-dot { animation: none !important; }
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- ── Hero ─────────────────────────────────────────── --}}
            <div class="hero-card relative overflow-hidden rounded-xl border border-white/[0.07]">
                <div class="hero-bg absolute inset-0"></div>

                {{-- Mapa de Ubaté en vivo: calles, la plaza con la catedral, un punto
                     por negocio activo y motos recorriendo las calles (una por pedido
                     en curso, hasta 4). Todo en SVG. --}}
                <?php
                    $calles = 'M0 40H400M0 100H400M0 160H400M0 220H400M60 0V260M140 0V260M220 0V260M300 0V260M370 0V260';
                    $puntosRest = [[100,40],[220,70],[300,40],[60,130],[180,100],[260,160],[140,190],[340,130],[60,220],[220,220],[300,220],[100,160]];
                    $nRest = min(count($puntosRest), $stats['restaurantes']);
                    $rutas = [
                        'M 100 40 H 140 V 100 H 220 V 160 H 300',
                        'M 340 130 V 100 H 300 V 40 H 220 V 70',
                        'M 60 220 H 140 V 160 H 220 V 220 H 300',
                        'M 60 130 H 60 V 100 H 140 V 40 H 220',
                    ];
                    $nMotos = min(count($rutas), $mapa['pedidosEnCurso']);
                ?>
                <div class="admin-mapa absolute inset-y-0 right-0 w-1/2 hidden md:block pointer-events-none" aria-hidden="true">
                    <svg class="w-full h-full" viewBox="0 -10 400 280" preserveAspectRatio="xMaxYMid meet" fill="none">
                        {{-- Manzanas y calles --}}
                        <path d="{{ $calles }}" stroke="#ffffff" stroke-opacity="0.06" stroke-width="10"/>
                        <path d="{{ $calles }}" stroke="#ffffff" stroke-opacity="0.05" stroke-width="1" stroke-dasharray="3 6"/>

                        {{-- Plaza central con la catedral --}}
                        <g transform="translate(180 130)">
                            <circle r="22" fill="#f25c2e" opacity="0.06"/>
                            <circle class="mapa-onda" r="22" stroke="#f25c2e" stroke-opacity="0.35"/>
                            <rect x="-16" y="-16" width="32" height="32" rx="3" fill="#18181b" stroke="#3f3f46"/>
                            <path d="M -8 8 V -2 L -5 -6 L -2 -2 V 8 M 2 8 V -2 L 5 -6 L 8 -2 V 8 M -2 2 H 2 M -8 8 H 8" stroke="#d4d4d8" stroke-width="1.2" stroke-linejoin="round"/>
                            <path d="M -5 -6 V -9 M 5 -6 V -9" stroke="#d4d4d8" stroke-width="1"/>
                        </g>

                        {{-- Negocios activos --}}
                        @for($k = 0; $k < $nRest; $k++)
                            <g transform="translate({{ $puntosRest[$k][0] }} {{ $puntosRest[$k][1] }})">
                                <g class="mapa-pin" style="animation-delay:{{ 200 + $k * 60 }}ms">
                                    <circle r="7" fill="#f25c2e" opacity="0.12"/>
                                    <rect x="-3.5" y="-3.5" width="7" height="7" rx="1.5" fill="#f25c2e"/>
                                </g>
                            </g>
                        @endfor

                        {{-- Motos en camino --}}
                        @for($k = 0; $k < $nMotos; $k++)
                            <path d="{{ $rutas[$k] }}" stroke="#f25c2e" stroke-opacity="0.25" stroke-width="1.5" stroke-dasharray="2 4"/>
                            <g>
                                <animateMotion dur="{{ [9, 11, 10, 12][$k] }}s" begin="{{ $k * 1.3 }}s" repeatCount="indefinite" calcMode="spline"
                                               keyPoints="0;1" keyTimes="0;1" keySplines="0.45 0 0.55 1" path="{{ $rutas[$k] }}"/>
                                <circle r="9" fill="#f25c2e" opacity="0.18"/>
                                <circle r="4" fill="#f25c2e" stroke="#0a0a0b" stroke-width="1.5"/>
                            </g>
                        @endfor
                    </svg>
                    <div class="absolute bottom-4 right-5 flex flex-wrap justify-end gap-x-4 gap-y-1 text-[11px] text-zinc-400">
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-sm bg-brand-500"></span>{{ $stats['restaurantes'] }} negocios</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-brand-500"></span>{{ $mapa['pedidosEnCurso'] }} {{ $mapa['pedidosEnCurso'] === 1 ? 'pedido' : 'pedidos' }} en curso</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>{{ $mapa['domisDisponibles'] }} {{ $mapa['domisDisponibles'] === 1 ? 'domiciliario disponible' : 'domiciliarios disponibles' }}</span>
                    </div>
                </div>


                <div class="relative z-10 p-8 sm:p-10 max-w-xl">
                    <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-300 bg-white/[0.04] border border-white/10 px-2.5 py-1 rounded-full">
                        <span class="hero-dot w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        Centro de control · Ubaté
                    </span>

                    <h3 class="mt-5 text-4xl sm:text-5xl font-black text-white leading-[1.05] tracking-tight">
                        Hola, <span class="text-gradient">{{ explode(' ', auth()->user()->name)[0] }}</span>
                    </h3>

                    <p class="text-white/55 text-sm sm:text-base mt-4 leading-relaxed max-w-md">
                        Supervisa la actividad de la plataforma y gestiona los usuarios y negocios de Ubaté desde un solo lugar.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-8">
                        <a href="{{ route('admin.usuarios.index') }}" class="btn-primary px-7 py-3.5 text-base">
                            Gestionar usuarios
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>
                        <span class="text-white/45 text-sm font-semibold">
                            <span class="text-white font-black">{{ $stats['usuarios'] }}</span> usuarios ·
                            <span class="text-white font-black">{{ $stats['restaurantes'] }}</span> negocios
                        </span>
                    </div>
                </div>
            </div>

            {{-- Stat cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="stat-card card-interactive bg-zinc-900 border border-white/[0.07]" data-reveal data-reveal-delay="0">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
                    <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white/90">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <p class="text-white/60 text-xs font-semibold">Usuarios totales</p>
                    <p class="text-3xl font-black text-white mt-1" data-countup>{{ $stats['usuarios'] }}</p>
                    <p class="text-white/40 text-xs mt-2">Registros en la plataforma</p>
                </div>

                <div class="stat-card card-interactive bg-zinc-900 border border-white/[0.07]" data-reveal data-reveal-delay="60">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
                    <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white/90">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/>
                        </svg>
                    </div>
                    <p class="text-white/60 text-xs font-semibold">Restaurantes activos</p>
                    <p class="text-3xl font-black text-white mt-1" data-countup>{{ $stats['restaurantes'] }}</p>
                    <p class="text-white/40 text-xs mt-2">Negocios registrados</p>
                </div>

                <div class="stat-card card-interactive bg-zinc-900 border border-white/[0.07]" data-reveal data-reveal-delay="120">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
                    <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white/90">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                    </div>
                    <p class="text-white/60 text-xs font-semibold">Pedidos hoy</p>
                    <p class="text-3xl font-black text-white mt-1" data-countup>{{ $stats['pedidosHoy'] }}</p>
                    <p class="text-white/40 text-xs mt-2">
                        {{ $stats['pedidosHoy'] === 0 ? 'Sin actividad todavía' : 'Pedidos del día' }}
                    </p>
                </div>

                <div class="stat-card card-interactive bg-zinc-900 border border-white/[0.07]" data-reveal data-reveal-delay="170">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
                    <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white/90">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                        </svg>
                    </div>
                    <p class="text-white/60 text-xs font-semibold">Ingresos hoy</p>
                    <p class="text-3xl font-black text-white mt-1" data-countup>
                        ${{ number_format($stats['ingresosHoy'], 0, ',', '.') }}
                    </p>
                    <p class="text-white/40 text-xs mt-2">Solo pedidos entregados</p>
                </div>
            </div>

            {{-- ── Pedidos de la semana + Top restaurantes ───────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                @php
                    $maxPed      = max(array_column($pedidosSemana, 'pedidos')) ?: 1;
                    $totalSemana = array_sum(array_column($pedidosSemana, 'pedidos'));
                    $ingSemana   = array_sum(array_column($pedidosSemana, 'ingresos'));
                @endphp
                <div class="card p-6 lg:col-span-3">
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <h3 class="font-bold text-zinc-100">Pedidos de los últimos 7 días</h3>
                            <p class="text-xs text-zinc-500 mt-0.5">Toda la plataforma</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-black text-white tabular-nums">{{ $totalSemana }}</p>
                            <p class="text-[11px] text-zinc-500 font-semibold">${{ number_format($ingSemana, 0, ',', '.') }} entregados</p>
                        </div>
                    </div>

                    <div class="flex items-end justify-between gap-2 h-44">
                        @foreach($pedidosSemana as $dia)
                            <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group"
                                 title="{{ $dia['fecha'] }}: {{ $dia['pedidos'] }} pedidos · ${{ number_format($dia['ingresos'], 0, ',', '.') }} entregados">
                                <span class="text-[11px] font-bold tabular-nums {{ $dia['pedidos'] > 0 ? 'text-zinc-300' : 'text-zinc-700' }}">{{ $dia['pedidos'] }}</span>
                                <div class="bar-grow w-full rounded-t-lg transition-colors duration-200
                                            {{ $dia['esHoy'] ? 'bg-zinc-200' : 'bg-zinc-700 group-hover:bg-zinc-600' }}"
                                     style="height: {{ max(4, ($dia['pedidos'] / $maxPed) * 100) }}%; --d: {{ 150 + $loop->index * 45 }}ms"></div>
                                <span class="text-[11px] font-bold {{ $dia['esHoy'] ? 'text-blue-400' : 'text-zinc-500' }}">{{ $dia['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6 lg:col-span-2">
                    <h3 class="font-bold text-zinc-100">Restaurantes destacados</h3>
                    <p class="text-xs text-zinc-500 mt-0.5 mb-5">Pedidos entregados · últimos 30 días</p>

                    @if($topRestaurantes->isEmpty())
                        <div class="flex flex-col items-center justify-center text-center py-8">
                            <div class="w-12 h-12 bg-zinc-800 rounded-xl flex items-center justify-center mb-3 text-xl">🏆</div>
                            <p class="text-zinc-400 text-sm font-semibold">Aún no hay entregas este mes</p>
                            <p class="text-zinc-600 text-xs mt-1">Aquí verás qué negocios mueven más pedidos.</p>
                        </div>
                    @else
                        @php $maxEnt = $topRestaurantes->max('entregados') ?: 1; @endphp
                        <div class="space-y-4">
                            @foreach($topRestaurantes as $i => $r)
                                <div>
                                    <div class="flex items-center justify-between gap-3 mb-1.5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            @if($r->fotoUrl())
                                                <img src="{{ $r->fotoUrl() }}" alt="" class="w-7 h-7 rounded-lg object-cover shrink-0" loading="lazy">
                                            @else
                                                <span class="w-7 h-7 rounded-lg bg-zinc-800 shrink-0"></span>
                                            @endif
                                            <span class="text-sm font-semibold text-zinc-200 truncate">{{ $r->nombre }}</span>
                                            @if($i === 0)
                                                <span class="text-xs" aria-label="Primer lugar">🏆</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-bold text-zinc-300 shrink-0 tabular-nums">{{ $r->entregados }}</span>
                                    </div>
                                    <div class="h-1.5 bg-zinc-800 rounded-full overflow-hidden">
                                        <div class="intro-bar h-full rounded-full {{ $i === 0 ? 'bg-brand-500' : 'bg-zinc-600' }}"
                                             style="width: {{ max(6, ($r->entregados / $maxEnt) * 100) }}%; --d: {{ 250 + $i * 70 }}ms"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Actividad reciente --}}
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-white/[0.08] flex items-center justify-between">
                    <h3 class="font-bold text-white">Actividad reciente</h3>
                    @if($actividadReciente->isNotEmpty())
                        <span class="badge-gray">Últimos {{ $actividadReciente->count() }} pedidos</span>
                    @else
                        <span class="badge-gray">Sin registros</span>
                    @endif
                </div>

                @if($actividadReciente->isEmpty())
                    <div class="flex flex-col items-center justify-center py-14 text-center px-6">
                        <div class="w-16 h-16 bg-zinc-800 rounded-2xl flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-zinc-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                            </svg>
                        </div>
                        <p class="font-semibold text-zinc-400">No hay actividad registrada todavía</p>
                        <p class="text-sm text-zinc-600 mt-1 max-w-xs">Los pedidos de la plataforma aparecerán aquí.</p>
                    </div>
                @else
                    @foreach($actividadReciente as $pedido)
                        <div class="flex items-center gap-4 px-6 py-4 border-b border-white/[0.04] last:border-0 hover:bg-white/[0.02] transition-colors">
                            {{-- Foto del restaurante --}}
                            @if($pedido->restaurante?->fotoUrl())
                                <img src="{{ $pedido->restaurante->fotoUrl() }}" alt="" class="w-10 h-10 rounded-xl object-cover shrink-0" loading="lazy">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-zinc-800 flex items-center justify-center shrink-0 text-zinc-400 font-black text-xs">#{{ $pedido->id }}</div>
                            @endif

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-zinc-200 truncate">
                                    {{ $pedido->cliente->name ?? 'Cliente' }}
                                    <span class="text-zinc-500 font-normal">en</span>
                                    {{ $pedido->restaurante->nombre ?? 'Restaurante' }}
                                </p>
                                <p class="text-xs text-zinc-600 mt-0.5">
                                    Pedido #{{ $pedido->id }} · {{ $pedido->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <span class="{{ $pedido->estadoBadgeClass() }} shrink-0">
                                {{ $pedido->estadoLabel() }}
                            </span>

                            {{-- Total --}}
                            <span class="font-bold text-zinc-300 text-sm shrink-0 w-20 text-right tabular-nums">
                                ${{ number_format($pedido->total, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
