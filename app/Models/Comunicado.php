<?php

namespace App\Models;

use App\Notifications\NuevoComunicado;
use App\Services\Multimedia\SubidorArchivos;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Comunicado extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'curso_id',
        'titulo',
        'contenido',
        'imagen',
        'prioridad',
        'destinatario',
        'sede_id',
        'facultad_id',
        'activo',
        'publicar_en',
        'notificado',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'publicar_en' => 'datetime',
            'notificado' => 'boolean',
        ];
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    public function facultad(): BelongsTo
    {
        return $this->belongsTo(Facultad::class);
    }

    /**
     * ERS RF-87: activo y con su fecha de publicación ya alcanzada.
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true)
            ->where(fn ($q) => $q->whereNull('publicar_en')->orWhere('publicar_en', '<=', now()));
    }

    public function estaPublicado(): bool
    {
        return $this->activo && ($this->publicar_en === null || $this->publicar_en->lte(now()));
    }

    /** Imagen adjunta con enlace temporal (ERS RNF-06), o null si no tiene. */
    public function imagenUrl(): ?string
    {
        return SubidorArchivos::enlace($this->imagen);
    }

    /**
     * Usuarios que deben recibir la notificación del comunicado institucional.
     *
     * @return Collection<int, User>
     */
    public function destinatarios(): Collection
    {
        $roles = match ($this->destinatario) {
            'profesores' => ['profesor'],
            'estudiantes' => ['estudiante'],
            default => ['profesor', 'estudiante'],
        };

        return User::role($roles)->where('activo', true)
            ->when($this->sede_id, fn ($q) => $q->where('sede_id', $this->sede_id))
            ->when($this->facultad_id, fn ($q) => $q->where('facultad_id', $this->facultad_id))
            ->get();
    }

    public function scopeInstitucionales($query)
    {
        return $query->whereNull('curso_id');
    }

    public function scopeDelCurso($query, int $cursoId)
    {
        return $query->where('curso_id', $cursoId);
    }

    /**
     * IDs de comunicados que el usuario ya leyó (abrió su detalle), según el
     * read_at de su notificación NuevoComunicado — no hay un campo "leído"
     * aparte para no duplicar ese estado.
     *
     * @return Collection<int, int>
     */
    public static function idsLeidosPor(User $usuario): Collection
    {
        return $usuario->notifications()
            ->where('type', NuevoComunicado::class)
            ->whereNotNull('read_at')
            ->get()
            ->map(fn ($n) => (int) ($n->data['comunicado_id'] ?? 0))
            ->filter()
            ->unique()
            ->values();
    }

    public function scopeParaRol($query, string $rol)
    {
        if ($rol === 'supervisor') {
            return $query;
        }

        if ($rol === 'profesor') {
            return $query->whereIn('destinatario', ['profesores', 'todos']);
        }

        if ($rol === 'estudiante') {
            return $query->whereIn('destinatario', ['estudiantes', 'todos']);
        }

        return $query->where('destinatario', 'todos');
    }

    /**
     * Comunicados visibles para un usuario: por su rol (scopeParaRol) y,
     * además, por su sede y facultad si el comunicado las acota (null en el
     * comunicado = para todos, sin importar la sede/facultad del usuario).
     * El Supervisor siempre ve todo (su propia bandeja de gestión).
     */
    public function scopeParaUsuario($query, User $usuario)
    {
        $rol = $usuario->getRoleNames()->first() ?? '';
        $query = $query->paraRol($rol);

        if ($rol === 'supervisor') {
            return $query;
        }

        return $query
            ->where(fn ($q) => $q->whereNull('sede_id')->when($usuario->sede_id, fn ($q) => $q->orWhere('sede_id', $usuario->sede_id)))
            ->where(fn ($q) => $q->whereNull('facultad_id')->when($usuario->facultad_id, fn ($q) => $q->orWhere('facultad_id', $usuario->facultad_id)));
    }
}
