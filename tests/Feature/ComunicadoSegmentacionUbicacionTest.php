<?php

namespace Tests\Feature;

use App\Livewire\Supervisor\Comunicados\Index as ComunicadosIndex;
use App\Models\Comunicado;
use App\Models\Facultad;
use App\Models\Sede;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\PreparaEscenarioAcademico;
use Tests\TestCase;

/**
 * El Supervisor puede dirigir un comunicado a una sede o facultad específica
 * en vez de a toda la plataforma (extensión sobre ERS RF-87/CU-22).
 */
class ComunicadoSegmentacionUbicacionTest extends TestCase
{
    use PreparaEscenarioAcademico, RefreshDatabase;

    public function test_el_supervisor_puede_crear_un_comunicado_dirigido_a_una_sede(): void
    {
        $escenario = $this->escenario();
        $sede = Sede::factory()->create(['activa' => true]);

        Livewire::actingAs($escenario['supervisor'])
            ->test(ComunicadosIndex::class)
            ->set('titulo', 'Aviso de sede')
            ->set('contenido', 'Contenido del aviso')
            ->set('destinatario', 'todos')
            ->set('sedeId', (string) $sede->id)
            ->call('crearComunicado')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('comunicados', ['titulo' => 'Aviso de sede', 'sede_id' => $sede->id, 'facultad_id' => null]);
    }

    public function test_un_estudiante_solo_ve_los_comunicados_de_su_propia_sede(): void
    {
        $escenario = $this->escenario();
        $sedeA = Sede::factory()->create(['activa' => true]);
        $sedeB = Sede::factory()->create(['activa' => true]);
        $escenario['estudiante']->update(['sede_id' => $sedeA->id]);

        $deSuSede = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba', 'user_id' => $escenario['supervisor']->id, 'destinatario' => 'todos', 'sede_id' => $sedeA->id, 'activo' => true]);
        $deOtraSede = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba', 'user_id' => $escenario['supervisor']->id, 'destinatario' => 'todos', 'sede_id' => $sedeB->id, 'activo' => true]);
        $general = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba', 'user_id' => $escenario['supervisor']->id, 'destinatario' => 'todos', 'activo' => true]);

        $visibles = Comunicado::activos()->whereNull('curso_id')->paraUsuario($escenario['estudiante']->fresh())->pluck('id');

        $this->assertTrue($visibles->contains($deSuSede->id));
        $this->assertTrue($visibles->contains($general->id));
        $this->assertFalse($visibles->contains($deOtraSede->id));
    }

    public function test_un_comunicado_sin_sede_ni_facultad_sigue_siendo_para_todos(): void
    {
        $escenario = $this->escenario();
        $sede = Sede::factory()->create(['activa' => true]);
        $escenario['estudiante']->update(['sede_id' => null]);

        $general = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba', 'user_id' => $escenario['supervisor']->id, 'destinatario' => 'todos', 'activo' => true]);
        $deSede = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba', 'user_id' => $escenario['supervisor']->id, 'destinatario' => 'todos', 'sede_id' => $sede->id, 'activo' => true]);

        $visibles = Comunicado::activos()->whereNull('curso_id')->paraUsuario($escenario['estudiante']->fresh())->pluck('id');

        $this->assertTrue($visibles->contains($general->id));
        $this->assertFalse($visibles->contains($deSede->id));
    }

    public function test_destinatarios_de_un_comunicado_de_facultad_solo_incluye_a_esa_facultad(): void
    {
        $escenario = $this->escenario();
        $sede = Sede::factory()->create(['activa' => true]);
        $facultadA = Facultad::factory()->create(['sede_id' => $sede->id, 'activa' => true]);
        $facultadB = Facultad::factory()->create(['sede_id' => $sede->id, 'activa' => true]);
        $escenario['estudiante']->update(['sede_id' => $sede->id, 'facultad_id' => $facultadA->id, 'activo' => true]);
        $otro = $this->usuarioConRol('estudiante');
        $otro->update(['sede_id' => $sede->id, 'facultad_id' => $facultadB->id, 'activo' => true]);

        $comunicado = Comunicado::create([
            'titulo' => 'Comunicado de prueba',
            'contenido' => 'Contenido de prueba',
            'user_id' => $escenario['supervisor']->id,
            'destinatario' => 'estudiantes',
            'sede_id' => $sede->id,
            'facultad_id' => $facultadA->id,
            'activo' => true,
        ]);

        $destinatarios = $comunicado->destinatarios()->pluck('id');

        $this->assertTrue($destinatarios->contains($escenario['estudiante']->id));
        $this->assertFalse($destinatarios->contains($otro->id));
    }
}
