<?php

namespace Tests\Feature;

use App\Models\Facultad;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;
use Tests\Concerns\PreparaEscenarioAcademico;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use PreparaEscenarioAcademico, RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response
            ->assertOk()
            ->assertSeeVolt('profile.update-profile-information-form')
            ->assertSeeVolt('profile.update-password-form')
            ->assertDontSee('Eliminar cuenta');
    }

    public function test_el_perfil_muestra_nombres_apellidos_dni_y_correo_sin_permitir_editarlos(): void
    {
        $user = User::factory()->create([
            'nombres' => 'María José',
            'apellidos' => 'Pérez Salinas',
            'dni' => '07123456',
            'email' => 'maria.perez@lms.edu.pe',
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertSeeInOrder(['María José', 'Pérez Salinas', '07123456', 'maria.perez@lms.edu.pe'])
            ->assertSee('solicita la corrección al Supervisor')
            ->assertDontSee('wire:model="email"', false);
    }

    public function test_el_usuario_cambia_su_foto_de_perfil(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user);

        Volt::test('profile.update-profile-information-form')
            ->set('foto', UploadedFile::fake()->image('foto.png'))
            ->call('updateProfileInformation')
            ->assertHasNoErrors()
            ->assertDispatched('profile-updated');

        $this->assertNotNull($user->fresh()->avatar_url);
    }

    public function test_guardar_sin_elegir_una_foto_muestra_un_mensaje_claro(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Volt::test('profile.update-profile-information-form')
            ->call('updateProfileInformation')
            ->assertHasErrors(['foto' => 'Selecciona una imagen para tu foto de perfil.']);
    }

    /**
     * ERS RF-17: ninguna cuenta se elimina físicamente desde la interfaz;
     * solo el Supervisor puede desactivarla. El formulario de Breeze para
     * borrar la propia cuenta se retiró.
     */
    public function test_el_usuario_no_puede_eliminar_su_propia_cuenta(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertDontSeeVolt('profile.delete-user-form');

        $this->assertFalse(view()->exists('livewire.profile.delete-user-form'));
        $this->assertNotNull($user->fresh());
    }

    public function test_el_profesor_ve_su_perfil_sin_titulo_y_con_sus_datos_profesionales(): void
    {
        $this->crearRoles();
        $profesor = $this->usuarioConRol('profesor', [
            'especialidad' => 'Matemática',
            'grado_academico' => 'Magíster',
            'colegiatura' => 'CIP-12345',
        ]);

        $this->actingAs($profesor)->get('/profile')
            ->assertOk()
            ->assertDontSee('<h1 class="mb-6 text-[34px] text-[var(--ink)]">Perfil</h1>', false)
            ->assertSee('Datos profesionales')
            ->assertSee('Matemática')
            ->assertSee('Magíster')
            ->assertSee('CIP-12345')
            ->assertSee('Datos de contacto');
    }

    public function test_el_profesor_actualiza_su_celular_y_correo_personal(): void
    {
        $this->crearRoles();
        $profesor = $this->usuarioConRol('profesor');

        $this->actingAs($profesor);

        Volt::test('profile.update-profile-information-form')
            ->set('celular', '987654321')
            ->set('correoPersonal', 'personal@ejemplo.com')
            ->call('actualizarContacto')
            ->assertHasNoErrors();

        $profesor->refresh();
        $this->assertSame('987654321', $profesor->celular);
        $this->assertSame('personal@ejemplo.com', $profesor->correo_personal);
    }

    public function test_el_celular_debe_tener_9_digitos_y_empezar_en_9(): void
    {
        $this->crearRoles();
        $profesor = $this->usuarioConRol('profesor');

        $this->actingAs($profesor);

        Volt::test('profile.update-profile-information-form')
            ->set('celular', '123456789')
            ->call('actualizarContacto')
            ->assertHasErrors(['celular' => 'regex']);

        Volt::test('profile.update-profile-information-form')
            ->set('correoPersonal', 'no-es-un-correo')
            ->call('actualizarContacto')
            ->assertHasErrors(['correoPersonal' => 'email']);
    }

    public function test_el_profesor_no_puede_editar_sus_datos_de_identidad_desde_aqui(): void
    {
        $this->crearRoles();
        $profesor = $this->usuarioConRol('profesor', ['nombres' => 'Rosa', 'dni' => '12345678']);

        $this->actingAs($profesor)
            ->get('/profile')
            ->assertSeeInOrder(['Rosa', '12345678'])
            ->assertSee('solicita la corrección al Supervisor')
            ->assertDontSee('wire:model="nombres"', false)
            ->assertDontSee('wire:model="dni"', false)
            ->assertDontSee('wire:model="email"', false)
            // Celular y correo personal sí son editables.
            ->assertSee('wire:model="celular"', false)
            ->assertSee('wire:model="correoPersonal"', false);
    }

    public function test_el_estudiante_ve_su_perfil_sin_titulo_con_sede_facultad_y_datos_de_contacto(): void
    {
        $this->crearRoles();
        $sede = Sede::factory()->create(['nombre' => 'Sede Lima Norte']);
        $facultad = Facultad::factory()->create(['nombre' => 'Facultad de Ingeniería']);
        $estudiante = $this->usuarioConRol('estudiante', [
            'sede_id' => $sede->id,
            'facultad_id' => $facultad->id,
        ]);

        $this->actingAs($estudiante)->get('/profile')
            ->assertOk()
            ->assertDontSee('<h1 class="mb-6 text-[34px] text-[var(--ink)]">Perfil</h1>', false)
            ->assertSee('Sede Lima Norte')
            ->assertSee('Facultad de Ingeniería')
            ->assertSee('Datos de contacto')
            ->assertSee('Apoderado')
            ->assertSee('wire:model="celular"', false)
            ->assertSee('wire:model="correoPersonal"', false)
            ->assertSee('wire:model="apoderadoNombre"', false)
            ->assertSee('wire:model="apoderadoCelular"', false)
            ->assertDontSee('wire:model="nombres"', false)
            ->assertDontSee('wire:model="dni"', false);
    }

    public function test_el_estudiante_actualiza_sus_datos_de_contacto_y_los_de_su_apoderado(): void
    {
        $this->crearRoles();
        $estudiante = $this->usuarioConRol('estudiante');

        $this->actingAs($estudiante);

        Volt::test('profile.update-profile-information-form')
            ->set('celular', '987654321')
            ->set('correoPersonal', 'personal@ejemplo.com')
            ->set('apoderadoNombre', 'Rosa Pérez')
            ->set('apoderadoCelular', '912345678')
            ->call('actualizarContacto')
            ->assertHasNoErrors();

        $estudiante->refresh();
        $this->assertSame('987654321', $estudiante->celular);
        $this->assertSame('personal@ejemplo.com', $estudiante->correo_personal);
        $this->assertSame('Rosa Pérez', $estudiante->apoderado_nombre);
        $this->assertSame('912345678', $estudiante->apoderado_celular);
    }

    public function test_el_celular_del_apoderado_debe_tener_9_digitos_y_empezar_en_9(): void
    {
        $this->crearRoles();
        $estudiante = $this->usuarioConRol('estudiante');

        $this->actingAs($estudiante);

        Volt::test('profile.update-profile-information-form')
            ->set('apoderadoCelular', '123456789')
            ->call('actualizarContacto')
            ->assertHasErrors(['apoderadoCelular' => 'regex']);
    }

    public function test_el_profesor_no_ve_campos_de_apoderado(): void
    {
        $this->crearRoles();
        $profesor = $this->usuarioConRol('profesor');

        $this->actingAs($profesor)->get('/profile')
            ->assertDontSee('wire:model="apoderadoNombre"', false)
            ->assertDontSee('wire:model="apoderadoCelular"', false)
            ->assertDontSee('Apoderado');
    }
}
