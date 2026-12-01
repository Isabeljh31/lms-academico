@props([
    'titulo',
    'descripcion' => null,
    // Ya no se muestra (ver nota debajo): se mantiene el prop para no romper las vistas que aún lo pasan.
    'icono' => null,
    // Enlace de retroceso encima del título (p. ej. a una lista); null = sin enlace. No usar junto con $curso:
    // dentro de un curso, $curso ya identifica dónde se está, un "volver" aparte es redundante y confunde
    // (¿volver a dónde, si ya se está ahí dentro?).
    'volver' => null,
    'volverTexto' => 'Volver al curso',
    // Curso actual, en las pantallas de dentro de un curso (Actividades, Evaluación, Matrícula...):
    // su nombre se muestra como rótulo encima del título (no como "volver", ya se está dentro de él),
    // así queda claro en todo momento en qué curso se está. Enlaza a Contenido.
    'curso' => null,
])

{{-- Encabezado de página para las pantallas de Profesor y Supervisor.
     Sin recuadro de ícono junto al título: el propio título (y la pestaña activa, en Profesor)
     ya dicen en qué apartado se está; el cuadro de color no aportaba información. --}}
@php
    $esAdmin = auth()->user()?->hasRole('supervisor') ?? false;
    $textoTitulo = $esAdmin ? 'text-stone-900 dark:text-stone-100' : 'text-texto dark:text-slate-100';
    $textoDesc = $esAdmin ? 'text-stone-500 dark:text-stone-400' : 'text-slate-500 dark:text-slate-400';
    // Supervisor: título más compacto que Profesor/Estudiante (su barra lateral deja menos
    // aire arriba que la barra superior de ellos).
    $tamanoTitulo = match (true) {
        $esAdmin => 'text-[26px] sm:text-[32px]',
        \App\View\Components\PanelProfesorLayout::usaLayoutCompartido(auth()->user()) => 'text-[34px] sm:text-[42px]',
        default => 'text-2xl sm:text-3xl',
    };
@endphp

@if ($volver && ! $curso)
    <x-gestion.volver :href="$volver" :texto="$volverTexto" class="-mb-3" />
@endif

<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div class="min-w-0">
        @if ($curso)
            <a href="{{ route('cursos.show', $curso) }}" wire:navigate
                class="mb-1.5 inline-block max-w-full truncate text-[15px] font-bold uppercase tracking-[0.06em] text-[var(--p700)] hover:underline">
                {{ $curso->nombre }}
            </a>
        @endif
        <h1 class="{{ $tamanoTitulo }} font-bold {{ $textoTitulo }} break-words">{{ $titulo }}</h1>
        @if ($descripcion)
            <p class="mt-1 text-sm {{ $textoDesc }}">{{ $descripcion }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
            {{ $slot }}
        </div>
    @endif
</div>
