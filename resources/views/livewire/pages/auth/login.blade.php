<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest-login')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        // authenticate() normaliza el correo y luego valida el formulario.
        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 6px">
        <h1 style="margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; color: var(--p900)">Bienvenido de nuevo</h1>
        <p style="margin: 0; font-size: 15px; color: #6B7773">Ingresa con tu correo institucional para continuar.</p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form wire:submit="login" style="display: flex; flex-direction: column; gap: 14px">
        {{-- Correo electrónico --}}
        <div style="display: flex; flex-direction: column; gap: 6px">
            <label for="email" style="font-size: 13px; font-weight: 700; color: var(--p900)">Correo electrónico</label>
            <div style="position: relative; display: flex; align-items: center">
                <x-icono nombre="sobre" class="h-[18px] w-[18px]" style="position: absolute; left: 14px; color: #9AA19B; pointer-events: none" />
                <input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username"
                    class="inp"
                    style="width: 100%; box-sizing: border-box; min-height: 48px; padding: 0 14px 0 42px; border-radius: 12px; border: 1.5px solid var(--sec2); font-size: 15px; color: var(--ink); background: #FFFFFF" />
            </div>
            <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
        </div>

        {{-- Contraseña --}}
        <div style="display: flex; flex-direction: column; gap: 6px" x-data="{ verPassword: false }">
            <div style="display: flex; align-items: baseline; justify-content: space-between">
                <label for="password" style="font-size: 13px; font-weight: 700; color: var(--p900)">Contraseña</label>
                @if (Route::has('password.request'))
                    <a class="lnk" style="font-size: 13px; font-weight: 600; color: #6B7773" href="{{ route('password.request') }}" wire:navigate>
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
            <div style="position: relative; display: flex; align-items: center">
                <x-icono nombre="llave" class="h-[18px] w-[18px]" style="position: absolute; left: 14px; color: #9AA19B; pointer-events: none" />
                <input wire:model="form.password" id="password" :type="verPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    class="inp"
                    style="width: 100%; box-sizing: border-box; min-height: 48px; padding: 0 44px 0 42px; border-radius: 12px; border: 1.5px solid var(--sec2); font-size: 15px; color: var(--ink); background: #FFFFFF" />
                <button type="button" class="eye" @click="verPassword = ! verPassword"
                    style="position: absolute; right: 6px; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 10px; color: #6B7773"
                    :aria-label="verPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                    <x-icono x-show="! verPassword" nombre="ojo" class="h-[18px] w-[18px]" />
                    <x-icono x-show="verPassword" x-cloak nombre="ojo-tachado" class="h-[18px] w-[18px]" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
        </div>

        {{-- Recuérdame --}}
        <label for="remember" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #55625E; cursor: pointer">
            <input wire:model="form.remember" id="remember" type="checkbox" name="remember"
                style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid var(--sec2); accent-color: var(--p800)">
            Recuérdame en este dispositivo
        </label>

        <button type="submit" class="go" wire:loading.attr="disabled" wire:target="login"
            style="min-height: 50px; padding: 0 24px; border-radius: 14px; border: none; background: var(--mostaza); color: var(--p900); font-size: 15px; font-weight: 700; text-align: center; cursor: pointer">
            <span wire:loading.remove wire:target="login">
                Iniciar sesión
                <svg class="arr" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: -4px; margin-left: 6px"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </span>
            <span wire:loading wire:target="login">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="display: inline-block; vertical-align: -4px; margin-right: 6px; animation: spin 0.8s linear infinite"><path d="M12 2a10 10 0 0 1 10 10" /></svg>
                Ingresando…
            </span>
        </button>
    </form>
</div>
