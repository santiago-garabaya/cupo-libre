<?php

namespace Tests\Feature;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InscripcionWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_una_inscripcion_valida_redirige_al_taller_y_guarda_el_registro(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        $response = $this->post(route('talleres.inscripciones.store', $taller), [
            'nombre_alumno' => 'Alumno de Prueba',
            'email' => 'prueba@example.com',
            'telefono' => '1145559999',
        ]);

        $response->assertRedirect(route('talleres.show', $taller));
        $response->assertSessionHas('status', 'Tu inscripción se registró correctamente.');

        $this->assertDatabaseHas('inscripciones', [
            'taller_id' => $taller->id,
            'nombre_alumno' => 'Alumno de Prueba',
            'email' => 'prueba@example.com',
            'telefono' => '1145559999',
        ]);
    }

    public function test_un_email_repetido_en_el_mismo_taller_no_inserta(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        Inscripcion::factory()->for($taller)->create(['email' => 'repetido@example.com']);

        $response = $this->from(route('talleres.show', $taller))
            ->post(route('talleres.inscripciones.store', $taller), [
                'nombre_alumno' => 'Otro Alumno',
                'email' => 'repetido@example.com',
            ]);

        $response->assertRedirect(route('talleres.show', $taller));
        $response->assertSessionHasErrors('email');

        $this->assertSame(1, $taller->inscripciones()->where('email', 'repetido@example.com')->count());
    }

    public function test_un_email_puede_inscribirse_en_talleres_distintos(): void
    {
        $tallerUno = Taller::factory()->create(['cupo' => 5]);
        $tallerDos = Taller::factory()->create(['cupo' => 5]);

        foreach ([$tallerUno, $tallerDos] as $taller) {
            $this->post(route('talleres.inscripciones.store', $taller), [
                'nombre_alumno' => 'Alumno Repetido',
                'email' => 'repetido@example.com',
            ])->assertRedirect(route('talleres.show', $taller));
        }

        $this->assertDatabaseCount('inscripciones', 2);
        $this->assertDatabaseHas('inscripciones', [
            'taller_id' => $tallerUno->id,
            'email' => 'repetido@example.com',
        ]);
        $this->assertDatabaseHas('inscripciones', [
            'taller_id' => $tallerDos->id,
            'email' => 'repetido@example.com',
        ]);
    }

    public function test_un_taller_completo_no_acepta_inscripciones(): void
    {
        $taller = Taller::factory()->create(['cupo' => 1]);

        Inscripcion::factory()->for($taller)->create();

        $response = $this->from(route('talleres.show', $taller))
            ->post(route('talleres.inscripciones.store', $taller), [
                'nombre_alumno' => 'Sin Lugar',
                'email' => 'sinlugar@example.com',
            ]);

        $response->assertRedirect(route('talleres.show', $taller));
        $response->assertSessionHasErrors('taller');

        $this->assertSame(1, $taller->inscripciones()->count());
    }

    public function test_el_listado_de_inscriptos_muestra_los_datos_ordenados_por_fecha(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        $primero = Inscripcion::factory()->for($taller)->create([
            'nombre_alumno' => 'Primero Alumno',
            'email' => 'primero@example.com',
            'telefono' => '1145551111',
        ]);
        $primero->forceFill(['created_at' => now()->subDay()])->save();

        Inscripcion::factory()->for($taller)->create([
            'nombre_alumno' => 'Segundo Alumno',
            'email' => 'segundo@example.com',
            'telefono' => null,
        ]);

        $this->get(route('gestion.talleres.inscripciones.index', $taller))
            ->assertOk()
            ->assertSee('2 de 5 cupos ocupados')
            ->assertSeeInOrder(['Primero Alumno', 'Segundo Alumno'])
            ->assertSee('primero@example.com')
            ->assertSee('1145551111')
            ->assertSee('—');
    }

    public function test_cancelar_una_inscripcion_la_elimina_y_redirige_al_listado(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        $inscripcion = Inscripcion::factory()->for($taller)->create();

        $response = $this->delete(route('gestion.inscripciones.destroy', $inscripcion));

        $response->assertRedirect(route('gestion.talleres.inscripciones.index', $taller));
        $response->assertSessionHas('status', 'La inscripción se canceló correctamente.');

        $this->assertDatabaseMissing('inscripciones', ['id' => $inscripcion->id]);
    }
}
