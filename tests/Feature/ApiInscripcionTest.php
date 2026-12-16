<?php

namespace Tests\Feature;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiInscripcionTest extends TestCase
{
    use RefreshDatabase;

    public function test_una_inscripcion_valida_responde_201(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
            'nombre_alumno' => 'Alumno de Prueba',
            'email' => 'prueba@example.com',
            'telefono' => '1145559999',
        ])
            ->assertCreated()
            ->assertJsonPath('data.nombre_alumno', 'Alumno de Prueba')
            ->assertJsonPath('data.email', 'prueba@example.com')
            ->assertJsonPath('taller.cupos_disponibles', 4)
            ->assertJsonStructure([
                'data' => ['id', 'taller_id', 'nombre_alumno', 'email', 'telefono', 'created_at'],
            ]);

        $this->assertDatabaseHas('inscripciones', [
            'taller_id' => $taller->id,
            'email' => 'prueba@example.com',
        ]);
    }

    public function test_un_email_repetido_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        Inscripcion::factory()->for($taller)->create(['email' => 'repetido@example.com']);

        $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
            'nombre_alumno' => 'Otro Alumno',
            'email' => 'repetido@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors'])
            ->assertJsonValidationErrors('email');

        $this->assertSame(1, $taller->inscripciones()->count());
    }

    public function test_un_email_puede_inscribirse_en_talleres_distintos(): void
    {
        $tallerUno = Taller::factory()->create(['cupo' => 5]);
        $tallerDos = Taller::factory()->create(['cupo' => 5]);

        foreach ([$tallerUno, $tallerDos] as $taller) {
            $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
                'nombre_alumno' => 'Alumno Repetido',
                'email' => 'repetido@example.com',
            ])->assertCreated();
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

    public function test_un_taller_completo_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 1]);

        Inscripcion::factory()->for($taller)->create();

        $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
            'nombre_alumno' => 'Sin Lugar',
            'email' => 'sinlugar@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'taller' => 'El taller no tiene cupos disponibles.',
            ]);

        $this->assertSame(1, $taller->inscripciones()->count());
    }

    public function test_una_inscripcion_invalida_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 5]);

        $this->postJson("/api/talleres/{$taller->id}/inscripciones", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre_alumno', 'email']);

        $this->assertDatabaseCount('inscripciones', 0);
    }

    public function test_una_inscripcion_a_un_taller_inexistente_responde_404(): void
    {
        $this->postJson('/api/talleres/999999/inscripciones', [
            'nombre_alumno' => 'Alumno de Prueba',
            'email' => 'prueba@example.com',
        ])
            ->assertNotFound()
            ->assertJsonPath('message', 'Recurso no encontrado.');
    }
}
