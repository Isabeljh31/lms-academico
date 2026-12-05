<?php

namespace App\Livewire\Supervisor\Comunicados;

use App\Models\BitacoraAuditoria;
use App\Models\Comunicado;
use App\Models\Facultad;
use App\Models\Sede;
use App\Notifications\NuevoComunicado;
use App\Services\Multimedia\SubidorArchivos;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * ERS RF-87 / CU-22: el Supervisor emite comunicados dirigidos a
 * Estudiantes, Profesores o ambos, con título, descripción y fecha y hora de
 * publicación. RF-84: al publicarse se notifica a los destinatarios.
 * Los comunicados programados los publica el comando comunicados:publicar.
 */
#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads, WithPagination;

    public string $titulo = '';

    public string $contenido = '';

    public ?UploadedFile $imagen = null;

    public string $prioridad = 'informativo';

    public string $destinatario = 'todos';

    public string $sedeId = '';

    public string $facultadId = '';

    public string $publicarEn = '';

    public bool $mostrarFormulario = false;

    public function mount(): void
    {
        abort_unless(auth()->user()->hasRole('supervisor'), 403);
    }

    /** Otra sede: la facultad elegida era de la anterior. */
    public function updatedSedeId(): void
    {
        $this->facultadId = '';
    }

    public function crearComunicado(): void
    {
        abort_unless(auth()->user()->hasRole('supervisor'), 403);

        $this->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'contenido' => ['required', 'string', 'max:5000'],
            'imagen' => SubidorArchivos::reglas(config('archivos.extensiones.imagenes'), requerido: false),
            'prioridad' => ['required', 'in:informativo,urgente'],
            'destinatario' => ['required', 'in:profesores,estudiantes,todos'],
            // Sede/facultad son opcionales (sin ellas, el comunicado es para toda la plataforma):
            // solo se validan como catálogo real cuando sí se elige una.
            'sedeId' => $this->sedeId !== '' ? ['integer', Rule::exists('sedes', 'id')->where('activa', true)] : ['nullable'],
            'facultadId' => $this->facultadId !== '' ? ['integer', Rule::exists('facultades', 'id')->where('activa', true)] : ['nullable'],
            'publicarEn' => ['nullable', 'date', 'after:now'],
        ], [
            'titulo.required' => 'Escribe el título del comunicado.',
            'contenido.required' => 'Escribe el contenido del comunicado.',
            'sedeId.exists' => 'Elige una sede activa de la lista.',
            'facultadId.exists' => 'Elige una facultad activa de la lista.',
            'publicarEn.after' => 'La fecha de publicación programada debe ser futura.',
            ...SubidorArchivos::mensajes('imagen'),
        ]);

        $imagen = $this->imagen
            ? app(SubidorArchivos::class)->subir($this->imagen, 'comunicados', 'imagen', config('archivos.extensiones.imagenes'))
            : null;

        $comunicado = Comunicado::create([
            'user_id' => auth()->id(),
            'titulo' => $this->titulo,
            'contenido' => $this->contenido,
            'imagen' => $imagen,
            'prioridad' => $this->prioridad,
            'destinatario' => $this->destinatario,
            'sede_id' => $this->sedeId !== '' ? (int) $this->sedeId : null,
            'facultad_id' => $this->facultadId !== '' ? (int) $this->facultadId : null,
            'activo' => true,
            'publicar_en' => $this->publicarEn ?: null,
            'notificado' => false,
        ]);

        if ($comunicado->estaPublicado()) {
            $this->notificar($comunicado);
        }

        BitacoraAuditoria::registrarAccionAdmin(
            ejecutor: auth()->user(),
            tipoEvento: 'comunicado',
            descripcion: "Comunicado creado: \"{$comunicado->titulo}\" para {$comunicado->destinatario}"
                .($comunicado->facultad ? ' · '.$comunicado->facultad->nombre : ($comunicado->sede ? ' · '.$comunicado->sede->nombre : ''))
                .($comunicado->publicar_en ? ' (programado para '.$comunicado->publicar_en->formatoFechaHora().')' : '').'.',
        );

        $this->reset(['titulo', 'contenido', 'imagen', 'prioridad', 'destinatario', 'sedeId', 'facultadId', 'publicarEn', 'mostrarFormulario']);
        session()->flash('estado', $comunicado->estaPublicado()
            ? 'Comunicado publicado y notificado a los destinatarios.'
            : 'Comunicado programado. Se publicará y notificará en la fecha indicada.');
    }

    public function toggleActivo(int $comunicadoId): void
    {
        abort_unless(auth()->user()->hasRole('supervisor'), 403);

        $comunicado = Comunicado::whereNull('curso_id')->findOrFail($comunicadoId);
        $comunicado->update(['activo' => ! $comunicado->activo]);

        if ($comunicado->estaPublicado() && ! $comunicado->notificado) {
            $this->notificar($comunicado);
        }

        session()->flash('estado', "Comunicado \"{$comunicado->titulo}\" ".($comunicado->activo ? 'activado.' : 'desactivado.'));
    }

    public function eliminar(int $comunicadoId): void
    {
        abort_unless(auth()->user()->hasRole('supervisor'), 403);

        $comunicado = Comunicado::whereNull('curso_id')->findOrFail($comunicadoId);
        app(SubidorArchivos::class)->eliminar($comunicado->imagen);
        $comunicado->delete();

        BitacoraAuditoria::registrarAccionAdmin(
            ejecutor: auth()->user(),
            tipoEvento: 'comunicado',
            descripcion: "Comunicado eliminado: \"{$comunicado->titulo}\".",
        );

        session()->flash('estado', 'Comunicado eliminado.');
    }

    protected function notificar(Comunicado $comunicado): void
    {
        Notification::send($comunicado->destinatarios(), new NuevoComunicado($comunicado));
        $comunicado->update(['notificado' => true]);
    }

    /** Facultades para el selector: de la sede elegida, o todas (con su sede) si aún no se elige una. */
    protected function opcionesFacultad(): array
    {
        return Facultad::where('activa', true)
            ->when($this->sedeId !== '', fn ($q) => $q->where('sede_id', (int) $this->sedeId))
            ->with('sede:id,nombre')
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'sede_id'])
            ->mapWithKeys(fn (Facultad $facultad) => [
                (string) $facultad->id => $this->sedeId !== '' ? $facultad->nombre : "{$facultad->nombre} · {$facultad->sede->nombre}",
            ])->all();
    }

    public function render()
    {
        return view('livewire.supervisor.comunicados.index', [
            'comunicados' => Comunicado::with(['autor', 'sede', 'facultad'])->whereNull('curso_id')->latest()->paginate(10),
            'opcionesSede' => Sede::where('activa', true)->orderBy('nombre')->pluck('nombre', 'id')->all(),
            'opcionesFacultad' => $this->opcionesFacultad(),
        ])->title('Comunicados — LearnUp');
    }
}
