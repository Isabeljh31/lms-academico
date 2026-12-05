<?php

namespace Tests\Feature;

use App\Enums\Rol;
use App\Livewire\Supervisor\RiesgoAbandono\Index;
use App\Models\Facultad;
use App\Models\NotaRubro;
use App\Models\Sede;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\PreparaEscenarioAcademico;
use Tests\TestCase;

class RiesgoAbandonoFiltroUbicacionTest extends TestCase
{
    use PreparaEscenarioAcademico, RefreshDatabase;

    public function test_el_filtro_de_sede_y_facultad_solo_muestra_estudiantes_de_esa_ubicacion(): void
    {
        $escenario = $this->escenario();

        $sedeA = Sede::factory()->create(['activa' => true]);
        $facultadA = Facultad::factory()->create(['sede_id' => $sedeA->id, 'activa' => true]);
        $sedeB = Sede::factory()->create(['activa' => true]);
        $facultadB = Facultad::factory()->create(['sede_id' => $sedeB->id, 'activa' => true]);

        $escenario['estudiante']->update(['sede_id' => $sedeA->id, 'facultad_id' => $facultadA->id]);
        $otro = $this->usuarioConRol('estudiante');
        $otro->update(['sede_id' => $sedeB->id, 'facultad_id' => $facultadB->id]);

        Livewire::actingAs($escenario['supervisor'])
            ->test(Index::class)
            ->set('filtroSede', (string) $sedeA->id)
            ->set('filtroFacultad', (string) $facultadA->id)
            ->assertViewHas('opcionesFacultad', fn ($opciones) => array_key_exists($facultadA->id, $opciones))
            ->assertDontSee($otro->email);
    }

    public function test_elegir_otra_sede_limpia_la_facultad_elegida(): void
    {
        $escenario = $this->escenario();
        $sede = Sede::factory()->create(['activa' => true]);
        $facultad = Facultad::factory()->create(['sede_id' => $sede->id, 'activa' => true]);

        Livewire::actingAs($escenario['supervisor'])
            ->test(Index::class)
            ->set('filtroFacultad', (string) $facultad->id)
            ->set('filtroSede', (string) $sede->id)
            ->assertSet('filtroFacultad', '');
    }

    public function test_la_busqueda_filtra_estudiantes_en_riesgo_por_nombre_o_codigo(): void
    {
        $escenario = $this->escenario();
        $rubros = $this->esquemaValido($escenario['curso'])->rubros;

        $critica = $this->usuarioConRol(Rol::Estudiante->value, ['name' => 'Flora Critica', 'codigo' => 'EST-700']);
        $this->matricular($critica, $escenario['curso']);
        NotaRubro::create(['rubro_id' => $rubros[0]->id, 'estudiante_id' => $critica->id, 'nota' => 5]);

        $otraCritica = $this->usuarioConRol(Rol::Estudiante->value, ['name' => 'Gino Riesgoso', 'codigo' => 'EST-701']);
        $this->matricular($otraCritica, $escenario['curso']);
        NotaRubro::create(['rubro_id' => $rubros[0]->id, 'estudiante_id' => $otraCritica->id, 'nota' => 4]);

        Livewire::actingAs($escenario['supervisor'])
            ->test(Index::class)
            ->assertSee('Flora Critica')->assertSee('Gino Riesgoso')
            ->set('busqueda', 'flora')
            ->assertSee('Flora Critica')->assertDontSee('Gino Riesgoso')
            ->set('busqueda', 'EST-701')
            ->assertSee('Gino Riesgoso')->assertDontSee('Flora Critica');
    }
}
