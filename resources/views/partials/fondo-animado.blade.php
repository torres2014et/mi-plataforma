{{-- Fondo animado "Noche" (portada, login y registro): luces que flotan, rayos
     desde arriba, cuadrícula con destellos y luz que sigue al mouse.
     El contenedor padre necesita `relative overflow-hidden` y `data-hero-luz`. --}}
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
