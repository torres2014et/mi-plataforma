{{-- Escena de un domicilio en SVG: restaurante → ruta → casa.
     $modo: 'ciclo' (la moto llega y aparece el check; login/registro),
            'preparando' (humo y moto esperando en el restaurante),
            'en_camino' (la moto recorre la ruta una y otra vez). --}}
<?php
    $modo = $modo ?? 'ciclo';
    $ruta = 'M 34 92 C 92 92 96 46 156 48 S 236 96 286 78 S 318 44 330 44';
    $dur = $modo === 'en_camino' ? 11 : 9;
?>
<svg viewBox="0 0 360 112" class="w-full h-auto" fill="none">
    <path d="{{ $ruta }}" stroke="#3f3f46" stroke-width="1.5" stroke-dasharray="3 5" stroke-linecap="round"/>
    @if($modo !== 'preparando')
<path d="{{ $ruta }}" pathLength="1" stroke="#f25c2e" stroke-width="2" stroke-linecap="round" stroke-dasharray="1 1" stroke-dashoffset="1">
        <animate attributeName="stroke-dashoffset" dur="{{ $dur }}s" repeatCount="indefinite" calcMode="spline"
                 values="1;0;0" keyTimes="0;0.75;1" keySplines="0.45 0 0.55 1;0 0 1 1"/>
        <animate attributeName="opacity" dur="{{ $dur }}s" repeatCount="indefinite" values="1;1;0;0" keyTimes="0;0.86;0.95;1"/>
    </path>
@endif

    {{-- Restaurante con humo de cocina --}}
    <g transform="translate(34 92)">
        <g stroke="#a1a1aa" stroke-width="1.3" stroke-linecap="round" opacity="{{ $modo === 'preparando' ? '0.9' : '0.5' }}">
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
            @if($modo === 'ciclo')<animate attributeName="fill" dur="9s" repeatCount="indefinite" values="#3f3f46;#3f3f46;#fbbf24;#fbbf24;#3f3f46" keyTimes="0;0.75;0.77;0.95;1"/>@endif
        </rect>
        @if($modo === 'ciclo')
<g transform="translate(13 -21)" opacity="0">
            <animate attributeName="opacity" dur="9s" repeatCount="indefinite" values="0;0;1;1;0" keyTimes="0;0.75;0.79;0.93;1"/>
            <circle r="5.5" fill="#34d399"/>
            <path d="M -2.4 0.1 L -0.6 1.9 L 2.6 -1.6" stroke="#0a0a0b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
@endif
    </g>

    {{-- Moto: estacionada junto al restaurante (preparando) o recorriendo la ruta --}}
    @if($modo === 'preparando')
        <g transform="translate(66 92)">
            @include('partials.moto-svg', ['escala' => 1.05, 'moviendo' => false])
        </g>
    @else
        <g opacity="0">
            <animateMotion dur="{{ $dur }}s" repeatCount="indefinite" rotate="auto" calcMode="spline"
                           keyPoints="0;1;1" keyTimes="0;0.75;1" keySplines="0.45 0 0.55 1;0 0 1 1" path="{{ $ruta }}"/>
            <animate attributeName="opacity" dur="{{ $dur }}s" repeatCount="indefinite" values="0;1;1;0;0" keyTimes="0;0.04;0.76;0.84;1"/>
            @include('partials.moto-svg', ['escala' => 1.05])
        </g>
    @endif
</svg>
