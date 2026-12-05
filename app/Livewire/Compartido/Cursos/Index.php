<?php

namespace App\Livewire\Compartido\Cursos;

use App\Models\Curso;
use App\Models\Facultad;
use App\Models\Sede;
use App\View\Components\PanelProfesorLayout;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Listado de cursos según el rol (matriz de permisos, sección 5 del ERS):
 * - Supervisor: todos los cursos, con filtros de sede, facultad y año (ve
 *   toda la institución, no un curso a la vez como el Profesor).
 * - Profesor: solo los cursos que tiene a cargo.
 * - Estudiante: solo los cursos en los que tiene matrícula activa y que están
 *   publicados o archivados (no existe catálogo público, ERS 1.2.2).
 */
class Index extends Component
{
    use WithPagination;

    public string $busqueda = '';

    public string $filtroEstado = '';

    #[Url(as: 'sede', except: '')]
    public string $filtroSede = '';

    #[Url(as: 'facultad', except: '')]
    public string $filtroFacultad = '';

    #[Url(as: 'anio', except: '')]
    public string $filtroAnio = '';

    public function updating(string $propiedad): void
    {
        if (in_array($propiedad, ['busqueda', 'filtroEstado', 'filtroSede', 'filtroFacultad', 'filtroAnio'], true)) {
            $this->resetPage();
        }
    }

    public function updatedFiltroSede(): void
    {
        $this->filtroFacultad = '';
    }

    /**
     * Facultades para el filtro: de la sede elegida, o todas (con su sede)
     * si aún no se eligió una, para no bloquear el filtro por facultad en
     * cursos virtuales/remotos (sin sede).
     *
     * @return array<string, string>
     */
    protected function opcionesFacultad(): array
    {
        return Facultad::where('activa', true)
            ->when($this->filtroSede !== '', fn ($q) => $q->where('sede_id', (int) $this->filtroSede))
            ->with('sede:id,nombre')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'sede_id'])
            ->mapWithKeys(fn (Facultad $facultad) => [
                (string) $facultad->id => $this->filtroSede !== '' ? $facultad->nombre : "{$facultad->nombre} · {$facultad->sede->nombre}",
            ])->all();
    }

    /**
     * Años con al menos un curso iniciado, para el filtro (más reciente primero).
     *
     * @return list<int>
     */
    protected function opcionesAnio(): array
    {
        // En PHP, no con SQL de motor específico (SQLite en local, Postgres en producción).
        return Curso::whereNotNull('fecha_inicio')->pluck('fecha_inicio')
            ->map(fn ($fecha) => $fecha->year)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    public function render()
    {
        $usuario = auth()->user();

        // Profesor: su pantalla Cursos rediseñada, con el layout de barra inferior (solo elige la vista).
        if (PanelProfesorLayout::aplicaA($usuario)) {
            return view('livewire.profesor.cursos.pagina')->layout('layouts.panel-profesor')->title('Cursos - LearnUp');
        }

        $esEstudiante = $usuario->hasRole('estudiante');

        $cursos = Curso::query()
            ->with(['profesor', 'profesoresAdicionales', 'modulos'])
            ->withCount(['inscripciones', 'inscripcionesActivas'])
            ->when(! $esEstudiante && $this->filtroEstado, fn ($q) => $q->where('estado', $this->filtroEstado))
            ->when(! $esEstudiante && $this->filtroSede !== '', fn ($q) => $q->where('sede_id', (int) $this->filtroSede))
            ->when(! $esEstudiante && $this->filtroFacultad !== '', fn ($q) => $q->where('facultad_id', (int) $this->filtroFacultad))
            ->when(! $esEstudiante && $this->filtroAnio !== '', fn ($q) => $q->whereYear('fecha_inicio', (int) $this->filtroAnio))
            ->when($this->busqueda, fn ($q) => $q->where(fn ($q) => $q
                ->where('nombre', 'like', "%{$this->busqueda}%")
                ->orWhere('codigo', 'like', "%{$this->busqueda}%")
            ))
            ->when($usuario->hasRole('profesor'), fn ($q) => $q->dictadosPor($usuario))
            ->when($esEstudiante, fn ($q) => $q
                ->visiblesParaEstudiantes()
                ->whereHas('inscripcionesActivas', fn ($i) => $i->where('estudiante_id', $usuario->id))
            )
            ->orderBy('nombre')
            ->paginate(9);

        $inscritos = $esEstudiante
            ? $usuario->inscripciones()->pluck('curso_id')->flip()
            : collect();

        return view('livewire.compartido.cursos.index', [
            'cursos' => $cursos,
            'inscritos' => $inscritos,
            'puedeCrear' => Gate::allows('crear', Curso::class),
            'opcionesSede' => $esEstudiante ? [] : Sede::where('activa', true)->orderBy('nombre')->pluck('nombre', 'id')->all(),
            'opcionesFacultad' => $esEstudiante ? [] : $this->opcionesFacultad(),
            'opcionesAnio' => $esEstudiante ? [] : $this->opcionesAnio(),
        ])->layout('layouts.app')->title('Cursos - LearnUp');
    }
}
