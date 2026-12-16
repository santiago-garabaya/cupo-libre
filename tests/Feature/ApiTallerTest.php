<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiTallerTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_listado_de_talleres_responde_200(): void
    {
        Taller::factory()->create(['nombre' => 'Taller uno']);
        Taller::factory()->create(['nombre' => 'Taller dos']);

        $this->getJson('/api/talleres')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'nombre',
                    'categoria',
                    'dia_semana',
                    'hora_inicio',
                    'duracion_minutos',
                    'cupo',
                    'precio',
                    'fecha_inicio',
                    'cupos_disponibles',
                    'docente' => ['id', 'nombre', 'especialidad'],
                ]],
            ]);
    }

    public function test_un_taller_inexistente_responde_404(): void
    {
        $this->getJson('/api/talleres/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Recurso no encontrado.');
    }

    public function test_un_alta_valida_responde_201(): void
    {
        $docente = Docente::factory()->create();

        $this->postJson('/api/talleres', $this->datosTaller($docente))
            ->assertCreated()
            ->assertJsonPath('data.nombre', 'Taller de prueba')
            ->assertJsonPath('data.cupos_disponibles', 10)
            ->assertJsonPath('data.precio', '12000.00')
            ->assertJsonPath('data.docente.id', $docente->id)
            ->assertJsonStructure([
                'data' => ['id', 'nombre', 'docente' => ['id', 'nombre', 'especialidad']],
            ]);

        $this->assertDatabaseHas('talleres', [
            'nombre' => 'Taller de prueba',
            'docente_id' => $docente->id,
        ]);
    }

    public function test_un_alta_invalida_responde_422(): void
    {
        $this->postJson('/api/talleres', [])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors'])
            ->assertJsonValidationErrors([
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
    }

    public function test_sin_accept_un_alta_invalida_redirige_con_302(): void
    {
        $this->post('/api/talleres', [])
            ->assertStatus(302);
    }

    public function test_una_edicion_valida_responde_200(): void
    {
        $taller = Taller::factory()->create(['nombre' => 'Nombre viejo']);

        $this->putJson("/api/talleres/{$taller->id}", $this->datosTaller($taller->docente, [
            'nombre' => 'Nombre nuevo',
        ]))
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Nombre nuevo');

        $this->assertDatabaseHas('talleres', [
            'id' => $taller->id,
            'nombre' => 'Nombre nuevo',
        ]);
    }

    public function test_no_se_puede_bajar_el_cupo_por_debajo_de_los_inscriptos(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        Inscripcion::factory()->count(3)->for($taller)->create();

        $this->putJson("/api/talleres/{$taller->id}", $this->datosTaller($taller->docente, [
            'cupo' => 2,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cupo');

        $this->assertSame(5, $taller->fresh()->cupo);
    }

    public function test_eliminar_un_taller_con_inscripciones_responde_409(): void
    {
        $taller = Taller::factory()->create();

        Inscripcion::factory()->for($taller)->create();

        $this->deleteJson("/api/talleres/{$taller->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'No se puede eliminar un taller con inscripciones.');

        $this->assertDatabaseHas('talleres', ['id' => $taller->id]);
    }

    public function test_eliminar_un_taller_sin_inscripciones_responde_204(): void
    {
        $taller = Taller::factory()->create();

        $this->deleteJson("/api/talleres/{$taller->id}")->assertNoContent();

        $this->assertDatabaseMissing('talleres', ['id' => $taller->id]);
    }

    public function test_el_listado_y_el_detalle_comparten_la_misma_estructura(): void
    {
        $taller = Taller::factory()->create(['cupo' => 10, 'precio' => 12000]);

        $index = $this->getJson('/api/talleres')->assertOk()->json('data.0');
        $show = $this->getJson("/api/talleres/{$taller->id}")->assertOk()->json('data');

        $this->assertEqualsCanonicalizing(array_keys($index), array_keys($show));
        $this->assertSame('12000.00', $index['precio']);
        $this->assertSame('12000.00', $show['precio']);
        $this->assertSame(10, $index['cupos_disponibles']);
        $this->assertSame(10, $show['cupos_disponibles']);
    }

    public function test_el_listado_no_tiene_consultas_n_mas_uno(): void
    {
        $docente = Docente::factory()->create();

        Taller::factory()->for($docente)->create();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/api/talleres')->assertOk();
        $consultasConUno = count(DB::getQueryLog());

        Taller::factory()->count(4)->for($docente)->create();

        DB::flushQueryLog();
        $this->getJson('/api/talleres')->assertOk();
        $consultasConCinco = count(DB::getQueryLog());

        $this->assertSame($consultasConUno, $consultasConCinco);
    }

    /**
     * @return array<string, mixed>
     */
    private function datosTaller(Docente $docente, array $cambios = []): array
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
