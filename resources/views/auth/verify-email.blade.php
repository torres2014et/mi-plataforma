<x-guest-layout>
    <div class="text-center mb-8">
        <div class="intro-pop inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 shadow-brand mb-5 ring-4 ring-brand-500/20" style="--d:180ms">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
        </div>
        <h1 class="text-3xl font-black text-white">Confirma tu correo</h1>
        <p class="text-zinc-500 text-sm mt-1.5 max-w-sm mx-auto">
            ¡Gracias por registrarte! Te enviamos un enlace a
            <span class="text-zinc-300 font-semibold break-all">{{ auth()->user()?->email }}</span>.
            Ábrelo para activar tu cuenta.
        </p>
    </div>

    <x-auth-mensaje :texto="session('status')" class="mb-5" />

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}" data-una-vez>
            @csrf
            <button type="submit" class="btn-primary w-full justify-center py-3.5 text-sm font-bold">
                Enviar el enlace otra vez
            </button>
        </form>

        <p class="text-center text-xs text-zinc-500">¿No lo ves? Revisa la carpeta de spam o de promociones.</p>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="text-center mt-8">
        @csrf
        <button type="submit" class="text-sm font-semibold text-zinc-500 hover:text-zinc-300 transition-colors">
            Cerrar sesión
        </button>
    </form>
</x-guest-layout>
