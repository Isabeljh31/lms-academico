<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    {{-- Profesor y Estudiante comparten el mismo diseño nuevo; Supervisor conserva el suyo. --}}
    @php $nuevoDiseno = auth()->user()->hasRole('profesor') || auth()->user()->hasRole('estudiante'); @endphp
    @if ($nuevoDiseno)
        @php
            $enfoque = 'focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[color:var(--p700)]';
            $etiquetaCampo = 'text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]';
            $campo = 'mt-1.5 block min-h-11 w-full rounded-[10px] border-[1.5px] border-[#E0D8C8] bg-white px-3.5 text-sm text-[var(--p900)] focus:border-[var(--p700)] focus:outline-none focus:ring-1 focus:ring-[var(--p700)]';
        @endphp
        <header>
            <h2 class="text-[22px] font-extrabold tracking-[-0.02em] text-[var(--p900)]">Actualizar contraseña</h2>
            <p class="mt-1 text-[13.5px] text-[#6B6559]">Usa una contraseña segura que no utilices en otros sitios.</p>
        </header>

        <form wire:submit="updatePassword" class="mt-5 space-y-5">
            <div>
                <label for="update_password_current_password" class="{{ $etiquetaCampo }}">Contraseña actual</label>
                <input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="{{ $campo }}">
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div x-data="{ clave: '' }">
                <label for="update_password_password" class="{{ $etiquetaCampo }}">Nueva contraseña</label>
                <input wire:model="password" id="update_password_password" name="password" type="password" x-on:input="clave = $event.target.value" autocomplete="new-password" class="{{ $campo }}">
                <x-requisitos-password />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="update_password_password_confirmation" class="{{ $etiquetaCampo }}">Confirmar contraseña</label>
                <input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $campo }}">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-[10px] bg-[var(--p900)] px-5 text-sm font-bold text-white transition-colors hover:bg-[var(--p800)] motion-reduce:transition-none {{ $enfoque }}">Guardar</button>
                <x-action-message class="me-3" on="password-updated">Guardado.</x-action-message>
            </div>
        </form>
    @else
        <header>
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Actualizar contraseña
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Usa una contraseña segura que no utilices en otros sitios.
            </p>
        </header>

        <form wire:submit="updatePassword" class="mt-6 space-y-6">
            <div>
                <x-input-label for="update_password_current_password" value="Contraseña actual" />
                <x-text-input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div x-data="{ clave: '' }">
                <x-input-label for="update_password_password" value="Nueva contraseña" />
                <x-text-input wire:model="password" id="update_password_password" name="password" type="password" x-on:input="clave = $event.target.value" class="mt-1 block w-full" autocomplete="new-password" />
                <x-requisitos-password />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" value="Confirmar contraseña" />
                <x-text-input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Guardar</x-primary-button>

                <x-action-message class="me-3" on="password-updated">
                    Guardado.
                </x-action-message>
            </div>
        </form>
    @endif
</section>
