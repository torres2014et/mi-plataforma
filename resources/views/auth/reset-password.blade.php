<x-guest-layout>
    <div class="text-center mb-8">
        <div class="intro-pop inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 shadow-brand mb-5 ring-4 ring-brand-500/20" style="--d:180ms">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
        </div>
        <h1 class="text-3xl font-black text-white">Crea tu nueva contraseña</h1>
        <p class="text-zinc-500 text-sm mt-1.5">Usa al menos 8 caracteres. Mejor si mezclas letras y números.</p>
    </div>

    <x-auth-mensaje :texto="$errors->first('email')" tipo="error" class="mb-2" />
    @if(in_array($errors->first('email'), [__('passwords.token'), 'This password reset token is invalid.'], true))
        <p class="text-sm mb-5"><a href="{{ route('password.request') }}" class="font-semibold text-brand-400 hover:text-brand-300 transition-colors">Pedir un enlace nuevo →</a></p>
    @elseif($errors->has('email'))
        <div class="mb-3"></div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5" data-una-vez
          x-data="{
              showPass: false,
              pass: '',
              confirm: '',
              get fuerza() {
                  const p = this.pass;
                  if (!p) return 0;
                  let n = p.length >= 8 ? 1 : 0;
                  if (p.length >= 8 && /[a-z]/.test(p) && /[A-Z]/.test(p)) n++;
                  if (p.length >= 8 && /\d/.test(p)) n++;
                  if (p.length >= 8 && (/[^A-Za-z0-9]/.test(p) || p.length >= 12)) n++;
                  return n;
              },
          }">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Correo (viene del enlace, se puede corregir) --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-zinc-300 mb-1.5">Correo electrónico</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username"
                       class="input pl-11 py-3 {{ $errors->has('email') ? '!border-red-500/50' : '' }}">
            </div>
        </div>

        {{-- Nueva contraseña --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-zinc-300 mb-1.5">Nueva contraseña</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <input id="password" name="password" type="password" x-bind:type="showPass ? 'text' : 'password'"
                       x-model="pass" required autofocus autocomplete="new-password" placeholder="Mínimo 8 caracteres"
                       class="input pl-11 pr-11 py-3 {{ $errors->has('password') ? '!border-red-500/50' : '' }}">
                <button type="button" @click="showPass = !showPass" :aria-label="showPass ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-brand-400 transition-colors p-1">
                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            {{-- Medidor de fuerza (misma escala que el registro y el perfil) --}}
            <div class="mt-2" x-show="pass.length" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="flex gap-1.5">
                    <template x-for="i in 4" :key="i">
                        <div class="h-1 flex-1 rounded-full bg-zinc-800 overflow-hidden">
                            <div class="h-full rounded-full origin-left transition-transform duration-300 ease-out"
                                 :class="['bg-red-500','bg-red-500','bg-amber-400','bg-lime-400','bg-emerald-400'][fuerza]"
                                 :style="`transform: scaleX(${i <= fuerza ? 1 : 0})`"></div>
                        </div>
                    </template>
                </div>
                <p class="text-xs mt-1.5 font-semibold transition-colors"
                   :class="['text-zinc-500','text-red-400','text-amber-400','text-lime-400','text-emerald-400'][fuerza]"
                   x-text="pass.length < 8 ? `Faltan ${8 - pass.length} caracteres` : ['','Débil','Aceptable','Buena','Fuerte'][fuerza]"></p>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-400">
                    {{ str_contains($message, 'confirmation') ? 'Las contraseñas no coinciden.' : (str_contains($message, '8') ? 'La contraseña debe tener al menos 8 caracteres.' : $message) }}
                </p>
            @enderror
        </div>

        {{-- Confirmar --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-zinc-300 mb-1.5">Repite la contraseña</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <input id="password_confirmation" name="password_confirmation" type="password" x-bind:type="showPass ? 'text' : 'password'"
                       x-model="confirm" required autocomplete="new-password" placeholder="Escríbela otra vez"
                       class="input pl-11 py-3">
            </div>
            <p class="text-xs mt-1.5 font-semibold flex items-center gap-1" x-show="confirm.length" x-cloak
               :class="confirm === pass ? 'text-emerald-400' : 'text-zinc-500'">
                <svg x-show="confirm === pass" class="w-3.5 h-3.5 role-pop" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span x-text="confirm === pass ? 'Las contraseñas coinciden' : 'Aún no coinciden'"></span>
            </p>
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-3.5 text-sm font-bold">
            Guardar contraseña nueva
        </button>
    </form>

    <p class="text-center text-sm text-zinc-500 mt-8">
        <a href="{{ route('login') }}" class="font-semibold text-brand-400 hover:text-brand-300 transition-colors">Volver a iniciar sesión</a>
    </p>
</x-guest-layout>
