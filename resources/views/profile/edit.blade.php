@php
    $usuario = auth()->user();
    $rolUsuario = $usuario->getRoleNames()->first() ?? 'cliente';
    $rolInfo = [
        'cliente'      => ['Cliente',      'from-brand-500 to-brand-700',     'badge-orange'],
        'restaurante'  => ['Restaurante',  'from-amber-500 to-amber-700',     'badge-orange'],
        'domiciliario' => ['Domiciliario', 'from-emerald-500 to-emerald-700', 'badge-green'],
        'admin'        => ['Administrador','from-blue-500 to-blue-700',       'badge-blue'],
    ][$rolUsuario] ?? ['Usuario', 'from-zinc-500 to-zinc-700', 'badge-gray'];
    $iniciales = collect(preg_split('/\s+/', trim($usuario->name)))->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-black text-white text-xl">Mi perfil</h2>
            <p class="text-sm text-zinc-500 mt-0.5">Gestiona la información de tu cuenta</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Resumen de la cuenta --}}
            <div class="intro card relative overflow-hidden p-6 sm:p-8" style="--rise:18px">
                <div class="absolute -top-24 -right-16 w-64 h-64 rounded-full bg-gradient-to-br {{ $rolInfo[1] }} opacity-20 blur-3xl pointer-events-none" aria-hidden="true"></div>
                <div class="relative flex items-center gap-5">
                    <div class="intro-pop w-16 h-16 sm:w-20 sm:h-20 shrink-0 rounded-2xl bg-gradient-to-br {{ $rolInfo[1] }} flex items-center justify-center text-white text-2xl sm:text-3xl font-black shadow-card-lg ring-1 ring-white/15" style="--d:120ms" aria-hidden="true">
                        {{ $iniciales ?: '?' }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-xl sm:text-2xl font-black text-white truncate">{{ $usuario->name }}</p>
                            <span class="{{ $rolInfo[2] }}">{{ $rolInfo[0] }}</span>
                        </div>
                        <p class="text-zinc-400 text-sm mt-0.5 truncate">{{ $usuario->email }}</p>
                        <p class="text-zinc-600 text-xs mt-1.5">Miembro desde {{ $usuario->created_at->locale('es')->isoFormat('MMMM [de] YYYY') }}</p>
                    </div>
                </div>
            </div>

            <div class="card p-6 sm:p-8" data-reveal data-reveal-delay="60">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card p-6 sm:p-8" data-reveal data-reveal-delay="110">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card p-6 sm:p-8 !border-red-900/40" data-reveal data-reveal-delay="150">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
