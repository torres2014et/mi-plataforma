<x-guest-layout>
    @php $enviado = in_array(session('status'), [__('passwords.sent'), 'We have emailed your password reset link.'], true); @endphp

    {{-- Encabezado --}}
    <div class="text-center mb-8">
        <div class="intro-pop inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 shadow-brand mb-5 ring-4 ring-brand-500/20" style="--d:180ms">
            @if($enviado)
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.981l7.5-4.039a2.25 2.25 0 012.134 0l7.5 4.039a2.25 2.25 0 011.183 1.98V19.5z"/></svg>
            @else
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg>
            @endif
        </div>
        <h1 class="text-3xl font-black text-white">{{ $enviado ? 'Revisa tu correo' : '¿Olvidaste tu contraseña?' }}</h1>
        <p class="text-zinc-500 text-sm mt-1.5 max-w-sm mx-auto">
            @if($enviado)
                Abre el enlace que te enviamos para crear una contraseña nueva. Si no lo ves, mira en la carpeta de spam.
            @else
                Escribe el correo de tu cuenta y te enviamos un enlace para crear una nueva.
            @endif
        </p>
    </div>

    <x-auth-mensaje :texto="session('status')" class="mb-5" />
    <x-auth-mensaje :texto="$errors->first('email')" tipo="error" class="mb-5" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" data-una-vez>
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-zinc-300 mb-1.5">Correo electrónico</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required @unless($enviado) autofocus @endunless
                       autocomplete="email" placeholder="tu@correo.com"
                       class="input pl-11 py-3 {{ $errors->has('email') ? '!border-red-500/50' : '' }}">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-3.5 text-sm font-bold">
            {{ $enviado ? 'Enviar el enlace otra vez' : 'Enviarme el enlace' }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
        </button>
    </form>

    <p class="text-center text-sm text-zinc-500 mt-8">
        ¿Ya la recordaste?
        <a href="{{ route('login') }}" class="font-semibold text-brand-400 hover:text-brand-300 transition-colors">Volver a iniciar sesión</a>
    </p>
</x-guest-layout>
