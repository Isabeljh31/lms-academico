<?php

namespace Tests\Feature;

use App\Notifications\CursoSinEsquemaProximoAIniciar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\PreparaEscenarioAcademico;
use Tests\TestCase;

class AlertarCursosSinEsquemaTest extends TestCase
{
    use PreparaEscenarioAcademico, RefreshDatabase;

    public function test_avisa_al_supervisor_de_un_curso_proximo_a_iniciar_sin_esquema(): void
    {
        Notification::fake();
        $escenario = $this->escenario();
        $escenario['curso']->update(['fecha_inicio' => now()->addDays(3), 'estado' => 'publicado']);

        $this->artisan('cursos:alertar-sin-esquema')->assertSuccessful();

        Notification::assertSentTo($escenario['supervisor'], CursoSinEsquemaProximoAIniciar::class);
        $this->assertTrue($escenario['curso']->fresh()->alerta_esquema_enviada);
    }

    public function test_no_avisa_dos_veces_por_el_mismo_curso(): void
    {
        Notification::fake();
        $escenario = $this->escenario();
        $escenario['curso']->update(['fecha_inicio' => now()->addDays(3), 'estado' => 'publicado']);

        $this->artisan('cursos:alertar-sin-esquema');
        $this->artisan('cursos:alertar-sin-esquema');

        Notification::assertSentToTimes($escenario['supervisor'], CursoSinEsquemaProximoAIniciar::class, 1);
    }

    public function test_no_avisa_si_el_curso_ya_tiene_esquema_con_rubros(): void
    {
        Notification::fake();
        $escenario = $this->escenario();
        $escenario['curso']->update(['fecha_inicio' => now()->addDays(3), 'estado' => 'publicado']);
        $this->esquemaValido($escenario['curso']);

        $this->artisan('cursos:alertar-sin-esquema');

        Notification::assertNothingSent();
    }

    public function test_no_avisa_si_el_curso_inicia_fuera_del_horizonte(): void
    {
        Notification::fake();
        $escenario = $this->escenario();
        $escenario['curso']->update(['fecha_inicio' => now()->addDays(30), 'estado' => 'publicado']);

        $this->artisan('cursos:alertar-sin-esquema');

        Notification::assertNothingSent();
    }
}
