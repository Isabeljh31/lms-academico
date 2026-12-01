@props([
    'ancho' => 'normal',
])

@php
    // angosto: formularios y detalle de un solo registro. normal: listados y vistas de curso. amplio: tablas/dashboards densos.
    // profesor: mismo ancho que Mis cursos/Actividades (~1560 px), solo para pantallas dentro de un curso vistas por el Profesor.
    $anchos = [
        'angosto' => 'max-w-3xl',
        'normal' => 'max-w-6xl',
        'amplio' => 'max-w-7xl',
        'profesor' => 'max-w-[1560px]',
    ];
    // Supervisor: su barra lateral deja menos aire arriba que la barra superior de
    // Profesor/Estudiante, así que su título va con menos espacio encima.
    $esAdmin = auth()->user()?->hasRole('supervisor') ?? false;
    $espacioSuperior = $ancho === 'profesor' ? 'pb-8' : ($esAdmin ? 'pt-4 pb-8' : 'py-8');
@endphp

<div class="{{ $espacioSuperior }}">
    <div {{ $attributes->merge(['class' => 'mx-auto '.($anchos[$ancho] ?? $anchos['normal']).' space-y-6 px-4 sm:px-6 '.($ancho === 'profesor' ? 'lg:px-10' : 'lg:px-8')]) }}>
        {{ $slot }}
    </div>
</div>
