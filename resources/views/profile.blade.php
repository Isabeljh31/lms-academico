@php
    $esProfesorVista = auth()->user()->hasRole('profesor');
    // Profesor y Estudiante comparten el mismo diseño nuevo; Supervisor conserva el suyo.
    $nuevoDiseno = $esProfesorVista || auth()->user()->hasRole('estudiante');
@endphp
<x-app-layout>
    <x-slot name="header">{{ $nuevoDiseno ? '' : 'Perfil' }}</x-slot>

    <div class="{{ $nuevoDiseno ? 'pb-8' : 'py-8' }}">
        <div @class([
            'mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-10' => $nuevoDiseno,
            'max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-5' => ! $nuevoDiseno,
        ])>
            <div @class([
                'p-5 sm:p-7 rounded-[20px] bg-white shadow-[0_1px_2px_rgba(9,59,59,0.06),0_6px_20px_rgba(9,59,59,0.05)]' => $nuevoDiseno,
                'p-4 sm:p-8 bg-white dark:bg-stone-800 shadow-sm rounded-xl border border-arena-medio dark:border-stone-700' => ! $nuevoDiseno,
            ])>
                <livewire:profile.update-profile-information-form />
            </div>

            @if ($esProfesorVista)
                @php $usuario = auth()->user(); @endphp
                <div class="rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(9,59,59,0.06),0_6px_20px_rgba(9,59,59,0.05)] sm:p-7">
                    <h2 class="text-[22px] font-extrabold tracking-[-0.02em] text-[var(--p900)]">Datos profesionales</h2>
                    <p class="mt-1 text-[13.5px] text-[#6B6559]">Registrados por el Supervisor al crear tu cuenta.</p>

                    <dl class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]">Especialidad</dt>
                            <dd class="mt-1.5 text-sm text-[var(--p900)]">{{ $usuario->especialidad ?? 'Sin registrar' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]">Grado académico</dt>
                            <dd class="mt-1.5 text-sm text-[var(--p900)]">{{ $usuario->grado_academico ?? 'Sin registrar' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]">N.° de colegiatura</dt>
                            <dd class="mt-1.5 text-sm text-[var(--p900)]">{{ $usuario->colegiatura ?? 'Sin registrar' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]">Inicio de labores</dt>
                            <dd class="mt-1.5 text-sm text-[var(--p900)]">{{ $usuario->fecha_inicio_labores?->formatoFecha() ?? 'Sin registrar' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#6B6559]">CV</dt>
                            <dd class="mt-1.5 text-sm">
                                @if ($usuario->cv_path)
                                    <a href="{{ $usuario->cvUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-[var(--p700)] hover:underline">
                                        <x-icono nombre="documento" class="h-4 w-4" /> Ver CV
                                    </a>
                                @else
                                    <span class="text-[var(--p900)]">Sin subir</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            @endif

            <div @class([
                'p-5 sm:p-7 rounded-[20px] bg-white shadow-[0_1px_2px_rgba(9,59,59,0.06),0_6px_20px_rgba(9,59,59,0.05)]' => $nuevoDiseno,
                'p-4 sm:p-8 bg-white dark:bg-stone-800 shadow-sm rounded-xl border border-arena-medio dark:border-stone-700' => ! $nuevoDiseno,
            ])>
                <livewire:profile.update-password-form />
            </div>
        </div>
    </div>
</x-app-layout>
