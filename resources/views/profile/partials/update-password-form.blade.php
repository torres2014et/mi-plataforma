<section>
    <header class="mb-6">
        <h3 class="form-section-title">Cambiar contraseña</h3>
        <p class="mt-2 text-sm text-zinc-500">
            Usa una contraseña larga y aleatoria para mantener tu cuenta segura.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5" data-una-vez
          x-data="{
              showCurrent: false, showNew: false, showConfirm: false,
              pass: '', confirm: '',
              {{-- Misma escala que el registro (auth/register.blade.php) --}}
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
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-semibold text-zinc-300 mb-1.5">
                Contraseña actual
            </label>
            <div class="relative">
                <input id="update_password_current_password" name="current_password"
                       type="password" x-bind:type="showCurrent ? 'text' : 'password'"
                       class="input pr-11" autocomplete="current-password"
                       placeholder="Tu contraseña actual"/>
                <button type="button" @click="showCurrent = !showCurrent"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-brand-400 transition-colors p-1">
                    <svg x-show="!showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs text-red-400" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-semibold text-zinc-300 mb-1.5">
                Nueva contraseña
            </label>
            <div class="relative">
                <input id="update_password_password" name="password"
                       type="password" x-bind:type="showNew ? 'text' : 'password'"
                       class="input pr-11" autocomplete="new-password" x-model="pass"
                       placeholder="Mínimo 8 caracteres"/>
                <button type="button" @click="showNew = !showNew"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-brand-400 transition-colors p-1">
                    <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showNew" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            {{-- Medidor de fuerza --}}
            <div class="mt-2" x-show="pass.length" x-cloak aria-live="polite"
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
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs text-red-400" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-zinc-300 mb-1.5">
                Confirmar nueva contraseña
            </label>
            <div class="relative">
                <input id="update_password_password_confirmation" name="password_confirmation"
                       type="password" x-bind:type="showConfirm ? 'text' : 'password'"
                       class="input pr-11" autocomplete="new-password" x-model="confirm"
                       placeholder="Repite la nueva contraseña"/>
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-brand-400 transition-colors p-1">
                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            <p class="text-xs mt-1.5 font-semibold flex items-center gap-1" x-show="confirm.length" x-cloak aria-live="polite"
               :class="confirm === pass ? 'text-emerald-400' : 'text-zinc-500'"
               x-text="confirm === pass ? '✓ Coinciden' : 'Aún no coinciden'"></p>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs text-red-400" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn-primary">Actualizar contraseña</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                   x-init="setTimeout(() => show = false, 3000)" role="status"
                   class="flash-in text-sm text-emerald-400 font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    Actualizada
                </p>
            @endif
        </div>
    </form>
</section>
