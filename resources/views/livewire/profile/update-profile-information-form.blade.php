<?php

use App\Services\Multimedia\SubidorArchivos;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

/**
 * Mi perfil. Los datos de identidad (nombres, apellidos, DNI, correo
 * institucional, sede/facultad) se muestran de solo lectura: solo el
 * Supervisor los edita desde Usuarios, y el cambio queda en la auditoría
 * (ERS RF-14, RF-96). El usuario cambia su foto y sus datos de contacto
 * (celular, correo personal y, si es estudiante, los de su apoderado).
 */
new class extends Component
{
    use WithFileUploads;

    public ?UploadedFile $foto = null;

    /** Celular y correo personal: datos de contacto, no de identidad (ver clase). El usuario los edita él mismo. */
    public string $celular = '';

    public string $correoPersonal = '';

    /** Solo estudiante: datos de contacto del apoderado, igual de editables que los suyos propios. */
    public string $apoderadoNombre = '';

    public string $apoderadoCelular = '';

    public function mount(): void
    {
        $usuario = Auth::user();
        $this->celular = (string) $usuario->celular;
        $this->correoPersonal = (string) $usuario->correo_personal;
        $this->apoderadoNombre = (string) $usuario->apoderado_nombre;
        $this->apoderadoCelular = (string) $usuario->apoderado_celular;
    }

    /**
     * Actualiza la foto de perfil del usuario autenticado.
     */
    public function updateProfileInformation(SubidorArchivos $subidor): void
    {
        $this->validate(
            ['foto' => ['required', 'image', 'max:4096']],
            [
                'foto.required' => 'Selecciona una imagen para tu foto de perfil.',
                'foto.image' => 'La foto debe ser una imagen (JPG, PNG, GIF o WEBP).',
                'foto.max' => 'La foto no puede pesar más de 4 MB.',
            ],
        );

        $user = Auth::user();

        $anterior = $user->avatar_url;
        $user->avatar_url = $subidor->subir($this->foto, 'avatars', 'foto');
        $user->save();
        $subidor->eliminar($anterior);

        $this->foto = null;

        $this->dispatch('profile-updated', name: $user->name, avatar_url: $user->fotoUrl());
    }

    /**
     * Celular y correo personal: a diferencia de nombres/apellidos/DNI/correo
     * institucional, son datos de contacto, no de identidad, así que el
     * propio usuario los edita (mismas reglas que usa el Supervisor). Para el
     * estudiante incluye además los datos de contacto de su apoderado.
     */
    public function actualizarContacto(): void
    {
        $esEstudiante = Auth::user()->hasRole('estudiante');

        $this->validate([
            'celular' => ['nullable', 'regex:/^9\d{8}$/'],
            'correoPersonal' => ['nullable', 'email', 'max:255'],
            ...($esEstudiante ? [
                'apoderadoNombre' => ['nullable', 'string', 'max:120'],
                'apoderadoCelular' => ['nullable', 'regex:/^9\d{8}$/'],
            ] : []),
        ], [
            'celular.regex' => 'El celular debe tener 9 dígitos y empezar en 9.',
            'apoderadoCelular.regex' => 'El celular del apoderado debe tener 9 dígitos y empezar en 9.',
        ]);

        Auth::user()->update([
            'celular' => $this->celular ?: null,
            'correo_personal' => $this->correoPersonal ?: null,
            ...($esEstudiante ? [
                'apoderado_nombre' => $this->apoderadoNombre ?: null,
                'apoderado_celular' => $this->apoderadoCelular ?: null,
            ] : []),
        ]);

        $this->dispatch('contacto-actualizado');
    }
}; ?>

<section>
    @php
        $esProfesorVista = auth()->user()->hasRole('profesor');
        $esEstudianteVista = auth()->user()->hasRole('estudiante');
        // Profesor y Estudiante comparten el mismo diseño nuevo; Supervisor conserva el suyo.
        $nuevoDiseno = $esProfesorVista || $esEstudianteVista;
        $usuario = auth()->user();
    @endphp
    @if ($nuevoDiseno)
        @php
            $enfoque = 'focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[color:var(--p700)]';
            $etiquetaCampo = 'text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]';
            $cajaSoloLectura = 'mt-1.5 flex min-h-11 w-full items-center rounded-[10px] border-[1.5px] border-[#E0D8C8] bg-[#F7F4EE] px-3.5 text-sm text-[var(--p900)]';
            $campoEditable = 'mt-1.5 block min-h-11 w-full rounded-[10px] border-[1.5px] border-[#E0D8C8] bg-white px-3.5 text-sm text-[var(--p900)] focus:border-[var(--p700)] focus:outline-none focus:ring-1 focus:ring-[var(--p700)]';
        @endphp
        <header>
            <h2 class="text-[22px] font-extrabold tracking-[-0.02em] text-[var(--p900)]">Información de perfil</h2>
            <p class="mt-1 text-[13.5px] text-[#6B6559]">Puedes cambiar tu foto. Si algún dato es incorrecto, solicita la corrección al Supervisor.</p>
        </header>

        <form wire:submit="updateProfileInformation" class="mt-5 space-y-5">
            <div class="flex items-center gap-4">
                <img src="{{ $foto ? $foto->temporaryUrl() : $usuario->fotoUrl() }}" alt="Foto de perfil"
                    class="h-16 w-16 shrink-0 rounded-full object-cover ring-2 ring-[var(--p700)]">
                <div class="flex-1">
                    <label for="foto" class="{{ $etiquetaCampo }}">Foto de perfil</label>
                    <input wire:model="foto" id="foto" type="file" accept="image/*"
                        class="mt-1.5 block w-full text-sm text-[#6B6559] file:mr-4 file:rounded-[8px] file:border-0 file:bg-[var(--p900)] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[var(--p800)] {{ $enfoque }}">
                    <div wire:loading wire:target="foto" class="mt-1 text-xs text-[#6B6559]">Subiendo…</div>
                    <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ([
                    'Nombres' => $usuario->nombres,
                    'Apellidos' => $usuario->apellidos,
                    'DNI' => $usuario->dni,
                    'Correo electrónico' => $usuario->email,
                    ...($esEstudianteVista ? [
                        'Sede' => $usuario->sede?->nombre,
                        'Facultad' => $usuario->facultad?->nombre,
                    ] : []),
                ] as $etiqueta => $valor)
                    <div>
                        <dt class="{{ $etiquetaCampo }}">{{ $etiqueta }}</dt>
                        <dd class="{{ $cajaSoloLectura }}">{{ $valor ?: 'Sin registrar' }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="flex items-center gap-4">
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-[10px] bg-[var(--p900)] px-5 text-sm font-bold text-white transition-colors hover:bg-[var(--p800)] motion-reduce:transition-none {{ $enfoque }}">Guardar foto</button>
                <x-action-message class="me-3" on="profile-updated">Guardado.</x-action-message>
            </div>
        </form>

        <div class="mt-6 border-t border-[#ECE6DA] pt-5">
            <h3 class="text-[13px] font-bold uppercase tracking-[0.08em] text-[#6B6559]">Datos de contacto</h3>
            <p class="mt-1 text-[13.5px] text-[#6B6559]">A diferencia de tus datos de identidad, puedes actualizarlos tú mismo.</p>

            <form wire:submit="actualizarContacto" class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="celular" class="{{ $etiquetaCampo }}">Celular</label>
                    <input wire:model="celular" id="celular" type="tel" inputmode="numeric" maxlength="9" placeholder="9XXXXXXXX" class="{{ $campoEditable }}">
                    <x-input-error :messages="$errors->get('celular')" class="mt-2" />
                </div>
                <div>
                    <label for="correoPersonal" class="{{ $etiquetaCampo }}">Correo personal</label>
                    <input wire:model="correoPersonal" id="correoPersonal" type="email" placeholder="tucorreo@ejemplo.com" class="{{ $campoEditable }}">
                    <x-input-error :messages="$errors->get('correoPersonal')" class="mt-2" />
                </div>

                @if ($esEstudianteVista)
                    <div class="sm:col-span-2">
                        <p class="text-[13px] font-bold uppercase tracking-[0.08em] text-[#6B6559]">Apoderado</p>
                        <p class="mt-0.5 text-[13.5px] text-[#6B6559]">Contacto de emergencia; también puedes mantenerlo actualizado tú mismo.</p>
                    </div>
                    <div>
                        <label for="apoderadoNombre" class="{{ $etiquetaCampo }}">Nombre del apoderado</label>
                        <input wire:model="apoderadoNombre" id="apoderadoNombre" type="text" maxlength="120" placeholder="Nombre completo" class="{{ $campoEditable }}">
                        <x-input-error :messages="$errors->get('apoderadoNombre')" class="mt-2" />
                    </div>
                    <div>
                        <label for="apoderadoCelular" class="{{ $etiquetaCampo }}">Celular del apoderado</label>
                        <input wire:model="apoderadoCelular" id="apoderadoCelular" type="tel" inputmode="numeric" maxlength="9" placeholder="9XXXXXXXX" class="{{ $campoEditable }}">
                        <x-input-error :messages="$errors->get('apoderadoCelular')" class="mt-2" />
                    </div>
                @endif

                <div class="flex items-center gap-4 sm:col-span-2">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-[10px] bg-[var(--p900)] px-5 text-sm font-bold text-white transition-colors hover:bg-[var(--p800)] motion-reduce:transition-none {{ $enfoque }}">Guardar contacto</button>
                    <x-action-message class="me-3" on="contacto-actualizado">Guardado.</x-action-message>
                </div>
            </form>
        </div>
    @else
        <header>
            <h2 class="text-lg font-medium text-stone-900 dark:text-stone-100">
                {{ __('Información de perfil') }}
            </h2>

            <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                {{ __('Puedes cambiar tu foto. Si algún dato es incorrecto, solicita la corrección al Supervisor.') }}
            </p>
        </header>

        <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
            @php $esAdminVista = auth()->user()->hasRole('supervisor'); @endphp
            <div class="flex items-center gap-4">
                <img
                    src="{{ $foto ? $foto->temporaryUrl() : $usuario->fotoUrl() }}"
                    alt="{{ __('Foto de perfil') }}"
                    class="h-16 w-16 rounded-full object-cover ring-2 {{ $esAdminVista ? 'ring-menta-base' : 'ring-azul-oscuro' }}"
                >

                <div class="flex-1">
                    <x-input-label for="foto" :value="__('Foto de perfil')" />
                    <input wire:model="foto" id="foto" type="file" accept="image/*"
                        class="mt-1 block w-full text-sm text-stone-600 dark:text-stone-400 file:me-4 file:rounded-md file:border-0 file:px-3 file:py-1.5 file:text-white file:text-sm {{ $esAdminVista ? 'file:bg-menta-oscuro hover:file:bg-menta-oscuro/90' : 'file:bg-azul-oscuro hover:file:bg-azul-oscuro/90' }}" />
                    <div wire:loading wire:target="foto" class="text-xs text-stone-500 mt-1">{{ __('Subiendo…') }}</div>
                    <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ([
                    'Nombres' => $usuario->nombres,
                    'Apellidos' => $usuario->apellidos,
                    'DNI' => $usuario->dni,
                    'Correo electrónico' => $usuario->email,
                ] as $etiqueta => $valor)
                    <div>
                        <dt class="text-sm font-medium text-stone-700 dark:text-stone-300">{{ $etiqueta }}</dt>
                        <dd class="mt-1 rounded-md border border-stone-200 bg-stone-50 px-3 py-2 text-sm text-stone-800 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200">
                            {{ $valor ?: 'Sin registrar' }}
                        </dd>
                    </div>
                @endforeach
            </dl>

            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Guardar foto') }}</x-primary-button>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Guardado.') }}
                </x-action-message>
            </div>
        </form>
    @endif
</section>
