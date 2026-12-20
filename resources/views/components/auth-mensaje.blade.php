@props(['texto' => null, 'tipo' => 'ok'])
@php
    // La app no tiene lang/es: traducimos aquí los mensajes del sistema de contraseñas
    // y verificación que se muestran en estas pantallas. Lo que no esté en la lista sale tal cual.
    $es = [
        'We have emailed your password reset link.'      => 'Listo. Te enviamos un enlace a tu correo para crear una contraseña nueva.',
        "We can't find a user with that email address."  => 'No encontramos una cuenta con ese correo.',
        'Please wait before retrying.'                   => 'Espera un momento antes de volver a intentarlo.',
        'This password reset token is invalid.'          => 'Este enlace ya no es válido o ya se usó. Pide uno nuevo.',
        'Your password has been reset.'                  => 'Tu contraseña se cambió. Ya puedes iniciar sesión.',
        'The provided password is incorrect.'            => 'La contraseña no es correcta.',
        'verification-link-sent'                         => 'Te enviamos un enlace nuevo de verificación a tu correo.',
    ];
    $msg = $texto ? ($es[$texto] ?? $texto) : null;
@endphp
@if($msg)
    <div role="{{ $tipo === 'error' ? 'alert' : 'status' }}"
         {{ $attributes->class([
             'flash-in flex items-start gap-2.5 p-3 rounded-xl text-sm border',
             'bg-emerald-500/10 border-emerald-500/20 text-emerald-300' => $tipo === 'ok',
             'bg-red-500/10 border-red-500/25 text-red-300' => $tipo === 'error',
         ]) }}>
        @if($tipo === 'error')
            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3.75h.008M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        @else
            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5"/></svg>
        @endif
        <span>{{ $msg }}</span>
    </div>
@endif
