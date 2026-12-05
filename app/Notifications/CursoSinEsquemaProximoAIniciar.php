<?php

namespace App\Notifications;

use App\Models\Curso;
use Illuminate\Notifications\Notification;

/**
 * Alerta proactiva para el Supervisor: un curso está por iniciar y todavía no
 * tiene esquema de evaluación con rubros, así que sus estudiantes no podrán
 * tener notas hasta que se defina. Se envía una sola vez por curso
 * (Curso::alerta_esquema_enviada), desde el comando cursos:alertar-sin-esquema.
 */
class CursoSinEsquemaProximoAIniciar extends Notification
{
    public function __construct(protected Curso $curso) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => 'Curso sin esquema de evaluación',
            'mensaje' => "\"{$this->curso->nombre}\" inicia el {$this->curso->fecha_inicio->formatoFecha()} y todavía no tiene esquema de evaluación.",
            'url' => route('cursos.esquema', $this->curso),
        ];
    }
}
