{{-- Moto de domicilios en SVG (dibujada mirando a la derecha, centrada en 0,0).
     Va dentro de un <svg>. Opciones: $escala (1.4), $halo (true), $moviendo (true: rebote +
     líneas de velocidad; false: estacionada). Usada en portada, login,
     registro y panel del domiciliario. --}}
<g transform="scale({{ $escala ?? 1.4 }})">
@if($moviendo ?? true)
    {{-- Líneas de velocidad detrás --}}
<g stroke="#fff" stroke-linecap="round" stroke-width="1.2">
    <line x1="-26" y1="-5" x2="-17" y2="-5" opacity="0.5">
        <animate attributeName="x1" dur="0.5s" repeatCount="indefinite" values="-24;-30;-24"/>
    </line>
    <line x1="-29" y1="1" x2="-19" y2="1" opacity="0.35">
        <animate attributeName="x1" dur="0.6s" repeatCount="indefinite" values="-27;-33;-27"/>
    </line>
</g>
    @endif
    {{-- Cuerpo con un leve rebote, como sobre la calle --}}
<g>
    @if($moviendo ?? true)<animateTransform attributeName="transform" type="translate" dur="0.42s" repeatCount="indefinite" values="0 0;0 -0.9;0 0"/>@endif
    @if($halo ?? true)
    <circle r="15" fill="#f25c2e" opacity="0.22"/>
    <circle r="11" fill="#0a0a0b" opacity="0.55"/>
    @endif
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
