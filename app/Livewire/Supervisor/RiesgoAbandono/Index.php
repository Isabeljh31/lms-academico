<?php

namespace App\Livewire\Supervisor\RiesgoAbandono;

use App\Models\ConversacionBot;
use App\Models\Facultad;
use App\Models\Inscripcion;
use App\Models\Mensaje;
use App\Models\Sede;
use App\Models\User;
use App\Services\Asistencia\CalculadoraAsistencia;
use App\Services\Evaluacion\CalculadoraNotas;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Analítica de riesgo de abandono y engagement (ERS 11.3, Fase 3).
 *
 * Un estudiante está en riesgo en un curso si su asistencia acumulada es
 * menor a 50 % (en cursos que registran asistencia) o si su nota final
 * ponderada está bajo la nota mínima aprobatoria. Nivel Alto: riesgo en
 * más de un curso.
 */
#[Layout('layouts.app')]
class Index extends Component
{
    public const ASISTENCIA_MINIMA = 50;

    #[Url(as: 'sede', except: '')]
    public string $filtroSede = '';

    #[Url(as: 'facultad', except: '')]
    public string $filtroFacultad = '';

    #[Url(as: 'q', except: '')]
    public string $busqueda = '';

    public function mount(): void
    {
        abort_unless(auth()->user()->hasRole('supervisor'), 403);
    }

    public function updatedFiltroSede(): void
    {
        $this->filtroFacultad = '';
    }

    /**
     * Normaliza a minúsculas sin tildes para que la búsqueda no distinga
     * mayúsculas ni acentos (ej. "matematicas" encuentra "Matemática").
     */
    private function normalizar(?string $valor): string
    {
        return Str::of((string) $valor)->ascii()->lower()->toString();
    }

    private function coincide(?string $campo, string $busqueda): bool
    {
        $campo = $this->normalizar($campo);

        return $campo !== '' && (str_contains($campo, $busqueda) || str_contains($busqueda, $campo));
    }

    public function render(CalculadoraAsistencia $asistencia, CalculadoraNotas $notas)
    {
        $notaMinima = $notas->notaMinima();

        $busqueda = $this->normalizar(trim($this->busqueda));

        $estudiantes = User::role('estudiante')
            ->where('activo', true)
            ->when($this->filtroSede !== '', fn ($q) => $q->where('sede_id', (int) $this->filtroSede))
            ->when($this->filtroFacultad !== '', fn ($q) => $q->where('facultad_id', (int) $this->filtroFacultad))
            ->with(['inscripciones' => fn ($q) => $q->where('estado', 'activo')->where('activo_local', true)->with('curso.esquemaEvaluacion.rubros')])
            ->get()
            ->when($busqueda !== '', fn ($coll) => $coll->filter(fn (User $u) => $this->coincide($u->name, $busqueda)
                || $this->coincide($u->codigo, $busqueda)
            ));

        // Asistencia y rendimiento en lote por curso (unas pocas consultas por curso, no varias por estudiante y curso).
        $porcentajes = [];
        $rendimientos = [];
        $cursos = $estudiantes->flatMap(fn (User $estudiante) => $estudiante->inscripciones->pluck('curso'))
            ->filter(fn ($curso) => $curso && ! $curso->estaFinalizado())
            ->unique('id');
        foreach ($cursos as $curso) {
            $ids = $estudiantes->filter(fn (User $estudiante) => $estudiante->inscripciones->contains('curso_id', $curso->id))->pluck('id')->values();
            $rendimientos[$curso->id] = collect($notas->resumenDelCurso($curso, $ids))->map(fn (array $resumen) => $resumen['rendimiento'])->all();
            if ($curso->usa_asistencia) {
                $porcentajes[$curso->id] = $asistencia->porcentajesDelCurso($curso, $ids);
            }
        }

        $enRiesgo = $estudiantes->map(function (User $estudiante) use ($porcentajes, $rendimientos, $notaMinima) {
            $motivos = [];
            $cursosCriticos = 0;

            foreach ($estudiante->inscripciones as $inscripcion) {
                $curso = $inscripcion->curso;
                $critico = false;

                // Un curso archivado es historial del periodo anterior: no es riesgo actual.
                if (! $curso || $curso->estaFinalizado()) {
                    continue;
                }

                if ($curso->usa_asistencia) {
                    $porcentaje = $porcentajes[$curso->id][$estudiante->id] ?? null;

                    if ($porcentaje !== null && $porcentaje < self::ASISTENCIA_MINIMA) {
                        $critico = true;
                        $motivos[] = "Asistencia de {$porcentaje} % en {$curso->nombre}";
                    }
                }

                $rendimiento = $rendimientos[$curso->id][$estudiante->id] ?? null;

                if ($rendimiento !== null && $rendimiento < $notaMinima) {
                    $critico = true;
                    $motivos[] = "Rendimiento de {$rendimiento} en {$curso->nombre}";
                }

                $cursosCriticos += $critico ? 1 : 0;
            }

            return $cursosCriticos > 0
                ? ['estudiante' => $estudiante, 'nivel' => $cursosCriticos > 1 ? 'Alto' : 'Medio', 'motivos' => $motivos]
                : null;
        })->filter()->sortBy(fn ($r) => $r['nivel'] === 'Alto' ? 0 : 1)->values();

        $totalEstudiantes = $estudiantes->count();
        $inscripcionesActivas = Inscripcion::where('estado', 'activo')->where('activo_local', true)->count();

        return view('livewire.supervisor.riesgo-abandono.index', [
            'estudiantesEnRiesgo' => $enRiesgo,
            'notaMinima' => $notaMinima,
            'totalEstudiantes' => $totalEstudiantes,
            'promedioInscripciones' => $totalEstudiantes > 0 ? round($inscripcionesActivas / $totalEstudiantes, 1) : 0,
            'totalMensajes' => Mensaje::count(),
            'totalInteraccionesIA' => ConversacionBot::count(),
            'opcionesSede' => Sede::where('activa', true)->orderBy('nombre')->pluck('nombre', 'id')->all(),
            'opcionesFacultad' => Facultad::where('activa', true)
                ->when($this->filtroSede !== '', fn ($q) => $q->where('sede_id', (int) $this->filtroSede))
                ->orderBy('nombre')->pluck('nombre', 'id')->all(),
        ])->title('Riesgo de abandono — LearnUp');
    }
}
