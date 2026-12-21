@php
    /*
     * Correo al cliente cuando cambia el estado del pedido.
     * Escrito para clientes de correo (Gmail, Outlook, celular): tablas + estilos en línea,
     * sin animaciones ni CSS externo. Los degradados llevan color sólido de respaldo (bgcolor)
     * porque Outlook no los muestra.
     */
    $restaurante = $pedido->restaurante;
    $nombre      = explode(' ', trim($pedido->cliente->name ?? ''))[0] ?: 'hola';
    $tE          = (int) ($restaurante->tiempo_entrega_min ?? 0);
    $tiempo      = $tE > 0 ? max(5, $tE - 5) . '–' . ($tE + 5) . ' min' : null;

    $config = match ($pedido->estado) {
        'confirmado' => [
            'emoji' => '✅', 'titulo' => 'Tu pedido fue confirmado', 'color' => '#34D399', 'bg' => '#062A1E',
            'texto' => "{$restaurante->nombre} recibió tu pedido y ya lo está preparando.",
            'preheader' => "{$restaurante->nombre} confirmó tu pedido #{$pedido->id}.",
            'cta' => 'Seguir mi pedido', 'url' => route('cliente.pedidos.show', $pedido),
        ],
        'en_camino' => [
            'emoji' => '🛵', 'titulo' => 'Tu pedido va en camino', 'color' => '#FF8A5C', 'bg' => '#2A1206',
            'texto' => ($pedido->domiciliario?->name ? explode(' ', $pedido->domiciliario->name)[0] . ' ya salió' : 'El domiciliario ya salió')
                       . ' con tu pedido. Puedes ver en el mapa por dónde va.',
            'preheader' => "Tu pedido #{$pedido->id} de {$restaurante->nombre} ya salió hacia tu casa.",
            'cta' => 'Ver en el mapa', 'url' => route('cliente.pedidos.show', $pedido),
        ],
        'entregado' => [
            'emoji' => '🎉', 'titulo' => '¡Tu pedido llegó!', 'color' => '#34D399', 'bg' => '#062A1E',
            'texto' => '¡Buen provecho! Cuéntanos qué tal estuvo: tu calificación ayuda a los negocios de Ubaté.',
            'preheader' => "Tu pedido #{$pedido->id} fue entregado. ¿Qué tal estuvo?",
            'cta' => 'Calificar mi pedido', 'url' => route('cliente.pedidos.show', $pedido),
        ],
        'cancelado' => [
            'emoji' => '❌', 'titulo' => 'Tu pedido fue cancelado', 'color' => '#F87171', 'bg' => '#2A0B0B',
            'texto' => 'Lo sentimos, este pedido no se pudo completar. No se te cobró nada.',
            'preheader' => "Tu pedido #{$pedido->id} de {$restaurante->nombre} fue cancelado.",
            'cta' => 'Ver otros restaurantes', 'url' => route('cliente.restaurantes.index'),
        ],
        default => [
            'emoji' => '📦', 'titulo' => 'Tu pedido se actualizó', 'color' => '#FF8A5C', 'bg' => '#2A1206',
            'texto' => 'Hubo un cambio en el estado de tu pedido.',
            'preheader' => "Hay novedades de tu pedido #{$pedido->id}.",
            'cta' => 'Ver mi pedido', 'url' => route('cliente.pedidos.show', $pedido),
        ],
    };

    // Barra de progreso (no se muestra si se canceló)
    $pasos = ['confirmado' => 'Confirmado', 'en_preparacion' => 'Preparando', 'en_camino' => 'En camino', 'entregado' => 'Entregado'];
    $pos   = array_search($pedido->estado, array_keys($pasos));
    $subtotal = $pedido->items->sum('subtotal');
    $fuente = "'Plus Jakarta Sans','Segoe UI',Helvetica,Arial,sans-serif";
@endphp
<!DOCTYPE html>
<html lang="es" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="dark">
    <meta name="supported-color-schemes" content="dark">
    <title>{{ $config['titulo'] }} · Pedido #{{ $pedido->id }}</title>
    <style>
        @media (max-width: 520px) {
            .px { padding-left: 18px !important; padding-right: 18px !important; }
            .h1 { font-size: 22px !important; }
            .paso-txt { font-size: 9px !important; letter-spacing: 0 !important; }
        }
        a { color: #FF8A5C; }
    </style>
</head>
<body style="margin:0;padding:0;background:#0D0D0F;font-family:{{ $fuente }};-webkit-font-smoothing:antialiased;">

{{-- Texto de vista previa (lo que se ve en la bandeja de entrada, no en el correo) --}}
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#0D0D0F;font-size:1px;line-height:1px;">
    {{ $config['preheader'] }}&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#0D0D0F" style="background:#0D0D0F;">
    <tr>
        <td align="center" style="padding:36px 12px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:560px;">

                {{-- Marca --}}
                <tr>
                    <td align="center" style="padding-bottom:24px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td width="40" height="40" align="center" valign="middle" bgcolor="#F25C2E"
                                    style="width:40px;height:40px;border-radius:11px;background:#F25C2E;background-image:linear-gradient(135deg,#FF7A4D,#D9441C);font-size:20px;line-height:40px;">📍</td>
                                <td style="padding-left:10px;" valign="middle">
                                    <div style="color:#FFFFFF;font-size:17px;font-weight:800;letter-spacing:-0.3px;line-height:1.1;">Mi Plataforma</div>
                                    <div style="color:#F25C2E;font-size:9px;font-weight:800;letter-spacing:2px;text-transform:uppercase;padding-top:2px;">Ubaté · Delivery</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Tarjeta --}}
                <tr>
                    <td bgcolor="#18181B" style="background:#18181B;border:1px solid #2A2A2E;border-radius:18px;overflow:hidden;">

                        {{-- Encabezado del estado --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td class="px" align="center" bgcolor="{{ $config['bg'] }}"
                                    style="background:{{ $config['bg'] }};padding:30px 32px 26px;border-bottom:1px solid #26262A;border-radius:18px 18px 0 0;">
                                    <div style="font-size:42px;line-height:1;">{{ $config['emoji'] }}</div>
                                    <p style="margin:14px 0 0;color:#A1A1AA;font-size:13px;font-weight:600;">Hola, {{ $nombre }}</p>
                                    <h1 class="h1" style="margin:4px 0 0;color:{{ $config['color'] }};font-size:25px;font-weight:800;letter-spacing:-0.5px;line-height:1.2;">
                                        {{ $config['titulo'] }}
                                    </h1>
                                    <p style="margin:10px auto 0;max-width:400px;color:#D4D4D8;font-size:14px;line-height:1.55;">{{ $config['texto'] }}</p>
                                    @if($pedido->estado === 'en_camino' && $tiempo)
                                        <p style="margin:14px 0 0;">
                                            <span style="display:inline-block;background:#3A1A0B;border:1px solid #5C2A12;color:#FFB08F;font-size:12px;font-weight:700;padding:6px 12px;border-radius:999px;">
                                                ⏱ Llega en unos {{ $tiempo }}
                                            </span>
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        {{-- Progreso del pedido --}}
                        @if($pos !== false)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="px" style="padding:22px 32px 4px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                @foreach(array_values($pasos) as $i => $paso)
                                                    @php
                                                        $hecho  = $i <= $pos;
                                                        $actual = $i === $pos;
                                                        $verde  = $pedido->estado === 'entregado';
                                                        $color  = $hecho ? ($verde ? '#34D399' : '#F25C2E') : '#3F3F46';
                                                    @endphp
                                                    <td width="25%" valign="top" align="center" style="padding:0 3px;">
                                                        <div style="height:5px;line-height:5px;font-size:1px;background:{{ $color }};border-radius:3px;">&nbsp;</div>
                                                        <div class="paso-txt" style="padding-top:8px;font-size:10px;letter-spacing:0.3px;font-weight:{{ $actual ? '800' : '600' }};color:{{ $actual ? $color : ($hecho ? '#A1A1AA' : '#52525B') }};">
                                                            {{ $paso }}
                                                        </div>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        {{-- Botón principal --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td class="px" align="center" style="padding:24px 32px 6px;">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td align="center" bgcolor="#F25C2E" style="border-radius:12px;background:#F25C2E;background-image:linear-gradient(135deg,#FF7A4D,#D9441C);">
                                                <a href="{{ $config['url'] }}"
                                                   style="display:inline-block;padding:14px 30px;color:#FFFFFF;font-size:15px;font-weight:800;text-decoration:none;border-radius:12px;font-family:{{ $fuente }};">
                                                    {{ $config['cta'] }} →
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                    @if($pedido->estado === 'entregado')
                                        <p style="margin:10px 0 0;color:#FBBF24;font-size:18px;letter-spacing:4px;">★★★★★</p>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        {{-- Detalle --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td class="px" style="padding:22px 32px 28px;">
                                    <p style="margin:0 0 10px;color:#71717A;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;">
                                        Tu pedido #{{ $pedido->id }}
                                    </p>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#111113"
                                           style="background:#111113;border:1px solid #26262A;border-radius:12px;">
                                        <tr>
                                            <td colspan="2" style="padding:14px 16px;border-bottom:1px solid #222226;">
                                                <span style="color:#FFFFFF;font-size:14px;font-weight:800;">{{ $restaurante->nombre }}</span>
                                                @if($restaurante->telefono)
                                                    <br><span style="color:#71717A;font-size:12px;">Tel. {{ $restaurante->telefono }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @foreach($pedido->items as $item)
                                            <tr>
                                                <td style="padding:10px 16px;color:#D4D4D8;font-size:13px;border-bottom:1px solid #1D1D21;">
                                                    <span style="color:#F25C2E;font-weight:800;">{{ $item->cantidad }}×</span>&nbsp; {{ $item->nombre_producto }}
                                                </td>
                                                <td align="right" style="padding:10px 16px;color:#FFFFFF;font-size:13px;font-weight:700;border-bottom:1px solid #1D1D21;white-space:nowrap;">
                                                    ${{ number_format($item->subtotal, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td style="padding:12px 16px 2px;color:#A1A1AA;font-size:13px;">Subtotal</td>
                                            <td align="right" style="padding:12px 16px 2px;color:#D4D4D8;font-size:13px;white-space:nowrap;">${{ number_format($subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:4px 16px 12px;color:#A1A1AA;font-size:13px;">Domicilio</td>
                                            <td align="right" style="padding:4px 16px 12px;font-size:13px;white-space:nowrap;color:{{ $pedido->costo_domicilio > 0 ? '#D4D4D8' : '#34D399' }};font-weight:{{ $pedido->costo_domicilio > 0 ? '400' : '700' }};">
                                                {{ $pedido->costo_domicilio > 0 ? '$' . number_format($pedido->costo_domicilio, 0, ',', '.') : 'Gratis' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:12px 16px;border-top:1px solid #26262A;color:#FFFFFF;font-size:14px;font-weight:800;">
                                                {{ $pedido->estado === 'cancelado' ? 'Total (no cobrado)' : 'Total' }}
                                            </td>
                                            <td align="right" style="padding:12px 16px;border-top:1px solid #26262A;color:#F25C2E;font-size:18px;font-weight:800;white-space:nowrap;{{ $pedido->estado === 'cancelado' ? 'text-decoration:line-through;' : '' }}">
                                                ${{ number_format($pedido->total, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </table>

                                    @if($pedido->direccion_entrega)
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#111113"
                                               style="margin-top:10px;background:#111113;border:1px solid #26262A;border-radius:12px;">
                                            <tr>
                                                <td style="padding:12px 16px;">
                                                    <div style="color:#71717A;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;">📍 Se entrega en</div>
                                                    <div style="color:#E4E4E7;font-size:13px;padding-top:3px;line-height:1.45;">{{ $pedido->direccion_entrega }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                {{-- Pie --}}
                <tr>
                    <td align="center" style="padding:22px 16px 0;">
                        <p style="margin:0;color:#71717A;font-size:12px;line-height:1.6;">
                            Mi Plataforma · Domicilios de los negocios de Ubaté, Cundinamarca
                        </p>
                        <p style="margin:6px 0 0;color:#52525B;font-size:11px;line-height:1.6;">
                            Te escribimos a {{ $pedido->cliente->email }} porque hiciste este pedido.
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
