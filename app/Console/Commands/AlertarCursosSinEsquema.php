<?php

namespace App\Console\Commands;

use App\Enums\Rol;
use App\Models\Curso;
use App\Models\User;
use App\Notifications\CursoSinEsquemaProximoAIniciar;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

/**
 * Alerta proactiva del Supervisor: un curso inicia en los próximos
 * HORIZONTE_DIAS y todavía no tiene esquema de evaluación con rubros. Antes,
 * el Supervisor solo se enteraba si entraba a revisar el Dashboard; ahora se
 * le avisa. Se ejecuta a diario (routes/console.php) y avisa una sola vez por
 * curso (Curso::alerta_esquema_enviada).
 */
class AlertarCursosSinEsquema extends Command
{
    public const HORIZONTE_DIAS = 7;

    protected $signature = 'cursos:alertar-sin-esquema';

    protected $description = 'Avisa al Supervisor de los cursos por iniciar que no tienen esquema de evaluación';

    public function handle(): int
    {
        $cursos = Curso::where('estado', '!=', 'archivado')
            ->where('alerta_esquema_enviada', false)
            ->whereNotNull('fecha_inicio')
            ->whereBetween('fecha_inicio', [now(), now()->addDays(self::HORIZONTE_DIAS)])
            ->whereDoesntHave('esquemaEvaluacion.rubros')
            ->get();

        if ($cursos->isEmpty()) {
            $this->info('Sin cursos por alertar.');

            return self::SUCCESS;
        }

        $supervisores = User::role(Rol::Supervisor->value)->where('activo', true)->get();

        foreach ($cursos as $curso) {
            if ($supervisores->isNotEmpty()) {
                Notification::send($supervisores, new CursoSinEsquemaProximoAIniciar($curso));
            }

            $curso->forceFill(['alerta_esquema_enviada' => true])->saveQuietly();
        }

        $this->info("Cursos alertados: {$cursos->count()}.");

        return self::SUCCESS;
    }
}
