{{-- Panel de Profesor/Estudiante "puros": layout propio con barra superior (PanelProfesorLayout,
     mismo diseño para ambos roles). Supervisor, y cuentas con más de un rol, siguen por la rama
     de siempre (x-app-layout), sin cambios. --}}
@if (\App\View\Components\PanelProfesorLayout::usaLayoutCompartido(auth()->user()))
<x-panel-profesor-layout>
    @if (auth()->user()->hasRole('profesor'))
        <livewire:profesor.panel />
    @else
        <livewire:estudiante.panel-inicio />
    @endif
</x-panel-profesor-layout>
@else
<x-app-layout>
    {{-- El estudiante muestra su propio <h1> "Panel" dentro del contenido
         (igual que Cursos, Tareas, etc.), así que la barra superior va
         vacía para él; Profesor/Administrador conservan el título en la
         barra superior, sin cambios. --}}
    <x-slot name="header">@unless (auth()->user()->hasRole('estudiante')) Panel @endunless</x-slot>

    @if (auth()->user()->hasRole('estudiante'))
        {{-- Cuenta con más de un rol (caso raro): conserva la pantalla compartida de siempre. --}}
        <div class="py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <livewire:estudiante.panel-inicio />
            </div>
        </div>
    @else
        {{-- Profesor: ERS RF-88. Supervisor: el Dashboard institucional es también
             su panel de inicio (ver app/Livewire/Supervisor/DashboardInstitucional). --}}
        @if (auth()->user()->hasRole('supervisor'))
            <livewire:supervisor.dashboard-institucional.index />
        @elseif (auth()->user()->hasRole('profesor'))
            <livewire:compartido.reportes.panel-gestion />
        @else
            <div class="py-8">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <x-gestion.vacio icono="info" :titulo="'Hola, '.auth()->user()->name"
                        descripcion="Tu cuenta aún no tiene un rol asignado. Contacta al Supervisor." />
                </div>
            </div>
        @endif
    @endif
</x-app-layout>
@endif
