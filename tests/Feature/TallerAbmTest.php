<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TallerAbmTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_listado_de_gestion_muestra_inscriptos_y_cupo(): void
    {
        $docente = Docente::factory()->create(['nombre' => 'Ana Martínez']);
        $taller = Taller::factory()->for($docente)->create([
            'nombre' => 'Cerámica inicial',
            'cupo' => 10,
        ]);

        Inscripcion::factory()->count(3)->for($taller)->create();

        $this->get(route('gestion.talleres.index'))
            ->assertOk()
            ->assertSee('Cerámica inicial')
            ->assertSee('Ana Martínez')
            ->assertSee('3 / 10');
    }

    public function test_un_alta_valida_guarda_el_taller_y_redirige_con_status(): void
    {
        $docente = Docente::factory()->create();

        $response = $this->post(route('gestion.talleres.store'), $this->datosValidos($docente));

        $response->assertRedirect(route('gestion.talleres.index'));
        $response->assertSessionHas('status', 'El taller se creó correctamente.');

        $this->assertDatabaseHas('talleres', [
            'nombre' => 'Taller de prueba',
            'docente_id' => $docente->id,
            'categoria' => Taller::CATEGORIAS[0],
        ]);
    }

    public function test_un_alta_invalida_muestra_errores_de_validacion_y_no_guarda(): void
    {
        $response = $this->from(route('gestion.talleres.create'))
            ->post(route('gestion.talleres.store'), []);

        $response->assertSessionHasErrors([
            'nombre',
            'categoria',
            'docente_id',
            'dia_semana',
            'hora_inicio',
            'duracion_minutos',
            'cupo',
            'precio',
            'fecha_inicio',
        ]);

        $this->assertDatabaseCount('talleres', 0);
    }

    public function test_el_formulario_conserva_los_datos_tras_un_error_de_validacion(): void
    {
        $this->from(route('gestion.talleres.create'))
            ->post(route('gestion.talleres.store'), ['nombre' => 'Taller escrito'])
            ->assertSessionHasErrors('categoria');

        $this->get(route('gestion.talleres.create'))
            ->assertOk()
            ->assertSee('Taller escrito');
    }

    public function test_las_paginas_de_alta_y_edicion_responden_200(): void
    {
        $taller = Taller::factory()->create(['nombre' => 'Taller existente']);

        $this->get(route('gestion.talleres.create'))
            ->assertOk()
            ->assertSee('Nuevo taller');

        $this->get(route('gestion.talleres.edit', $taller))
            ->assertOk()
            ->assertSee('Taller existente');
    }

    public function test_una_edicion_valida_actualiza_el_taller_y_redirige_con_status(): void
    {
        $taller = Taller::factory()->create(['nombre' => 'Nombre viejo']);

        $response = $this->put(
            route('gestion.talleres.update', $taller),
            $this->datosValidos($taller->docente, ['nombre' => 'Nombre nuevo']),
        );

        $response->assertRedirect(route('gestion.talleres.index'));
        $response->assertSessionHas('status', 'El taller se actualizó correctamente.');

        $this->assertDatabaseHas('talleres', [
            'id' => $taller->id,
            'nombre' => 'Nombre nuevo',
        ]);
    }

    public function test_no_se_puede_bajar_el_cupo_por_debajo_de_los_inscriptos(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        Inscripcion::factory()->count(3)->for($taller)->create();

        $response = $this->put(
            route('gestion.talleres.update', $taller),
            $this->datosValidos($taller->docente, ['cupo' => 2]),
        );

        $response->assertSessionHasErrors('cupo');

        $this->assertSame(5, $taller->fresh()->cupo);
    }

    public function test_no_se_puede_eliminar_un_taller_con_inscriptos(): void
    {
        $taller = Taller::factory()->create();

        Inscripcion::factory()->for($taller)->create();

        $response = $this->from(route('gestion.talleres.index'))
            ->delete(route('gestion.talleres.destroy', $taller));

        $response->assertRedirect(route('gestion.talleres.index'));
        $response->assertSessionHas('error', 'No se puede eliminar un taller con inscriptos.');

        $this->assertDatabaseHas('talleres', ['id' => $taller->id]);
    }

    public function test_se_puede_eliminar_un_taller_sin_inscriptos(): void
    {
        $taller = Taller::factory()->create();

        $response = $this->delete(route('gestion.talleres.destroy', $taller));

        $response->assertRedirect(route('gestion.talleres.index'));
        $response->assertSessionHas('status', 'El taller se eliminó correctamente.');

        $this->assertDatabaseMissing('talleres', ['id' => $taller->id]);
    }

    /**
     * @return array<string, mixed>
     */
    private function datosValidos(Docente $docente, array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Taller de prueba',
            'descripcion' => 'Una descripción del taller.',
            'categoria' => Taller::CATEGORIAS[0],
            'docente_id' => $docente->id,
            'dia_semana' => Taller::DIAS[0],
            'hora_inicio' => '10:00',
            'duracion_minutos' => 90,
            'cupo' => 10,
            'precio' => 12000,
            'fecha_inicio' => '2027-03-01',
        ], $cambios);
    }
}
