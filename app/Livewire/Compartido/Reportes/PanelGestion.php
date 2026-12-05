<?php

namespace App\Livewire\Compartido\Reportes;

use App\Models\Comunicado;
use App\Models\Curso;
use App\Models\Entrega;
use App\Models\Quiz;
use App\Services\Evaluacion\CalculadoraNotas;
use Illuminate\Support\Collection;
use Livewire\Component;

/**
 * Panel de inicio del Profesor.
 * ERS RF-88: cursos a cargo, estudiantes, tareas pendientes de calificar,
 * quizzes activos y promedio general.
 *
 * El Supervisor ya no usa este componente: su panel de inicio (/dashboard)
 * es el Dashboard institucional (ver App\Livewire\Supervisor\DashboardInstitucional).
 */
class PanelGestion extends Component
{
    public function mount(): void
    {
        abort_unless(auth()->user()->hasRole('profesor'), 403);
    }

    /**
     * @return array<string, mixed>
     */
    protected function datosProfesor(CalculadoraNotas $calculadora): array
    {
        // Los cursos archivados (periodos anteriores) se listan al final y no suman en los indicadores.
        $todos = Curso::dictadosPor(auth()->id())
            ->withCount('inscripcionesActivas')
            ->with('esquemaEvaluacion.rubros')
            ->orderByRaw("estado = 'archivado'")
            ->orderBy('nombre')
            ->get();
        $cursos = $todos->reject(fn (Curso $curso) => $curso->estaFinalizado())->values();

        $pendientesPorCurso = Entrega::where('estado', 'entregado')
            ->whereHas('tarea', fn ($q) => $q->whereIn('curso_id', $cursos->pluck('id')))
            ->with('tarea:id,curso_id')
            ->get()
            ->countBy(fn (Entrega $e) => $e->tarea->curso_id);

        $promediosPorCurso = $cursos->mapWithKeys(function (Curso $curso) use ($calculadora) {
            $ids = $curso->inscripcionesActivas()->pluck('estudiante_id');
            // Rendimiento a la fecha: promedio ponderado de los rubros ya calificados.
            $notas = collect($calculadora->resumenDelCurso($curso, $ids))->pluck('rendimiento')->filter(fn ($n) => $n !== null);

            return [$curso->id => $notas->isNotEmpty() ? round($notas->avg(), 1) : null];
        });

        $conPromedio = $promediosPorCurso->filter(fn ($p) => $p !== null);

        return [
            'cursos' => $todos,
            'cursosActivos' => $cursos->count(),
            'pendientesPorCurso' => $pendientesPorCurso,
            'promediosPorCurso' => $promediosPorCurso,
            'totalEstudiantes' => $cursos->sum('inscripciones_activas_count'),
            'totalPendientes' => $pendientesPorCurso->sum(),
            'quizzesActivos' => Quiz::whereIn('curso_id', $cursos->pluck('id'))
                ->visiblesParaEstudiante()
                ->get()
                ->filter(fn (Quiz $q) => $q->estaAbierto())
                ->count(),
            'promedioGeneral' => $conPromedio->isNotEmpty() ? round($conPromedio->avg(), 1) : null,
        ];
    }

    protected function comunicados(): Collection
    {
        return Comunicado::activos()
            ->whereNull('curso_id')
            ->paraUsuario(auth()->user())
            ->latest()
            ->take(3)
            ->get();
    }

    public function render(CalculadoraNotas $calculadora)
    {
        return view('livewire.compartido.reportes.panel-gestion', [
            'comunicados' => $this->comunicados(),
            'comunicadosLeidos' => Comunicado::idsLeidosPor(auth()->user()),
            'notaMinima' => $calculadora->notaMinima(),
            ...$this->datosProfesor($calculadora),
        ]);
    }
}
