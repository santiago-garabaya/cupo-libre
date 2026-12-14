<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelosTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_relaciones_se_recorren_en_ambos_sentidos(): void
    {
        $docente = $this->crearDocente();
        $taller = $this->crearTaller($docente);
        $inscripcion = $this->crearInscripcion($taller);

        $this->assertTrue($docente->talleres->first()->is($taller));
        $this->assertTrue($taller->docente->is($docente));
        $this->assertTrue($taller->inscripciones->first()->is($inscripcion));
        $this->assertTrue($inscripcion->taller->is($taller));
    }

    public function test_los_casts_serializan_los_tipos_esperados(): void
    {
        $taller = $this->crearTaller($this->crearDocente());

        $this->assertSame('12000.00', $taller->precio);
        $this->assertSame('2027-03-01', $taller->fecha_inicio->toDateString());
        $this->assertIsInt($taller->cupo);
        $this->assertIsInt($taller->duracion_minutos);
    }

    public function test_cupos_disponibles_funciona_con_y_sin_conteo_cargado(): void
    {
        $taller = $this->crearTaller($this->crearDocente());
        $this->crearInscripcion($taller);

        $this->assertSame(1, $taller->fresh()->cupos_disponibles);

        $conConteo = Taller::withCount('inscripciones')->findOrFail($taller->id);

        $this->assertSame(1, $conConteo->inscripciones_count);
        $this->assertSame(1, $conConteo->cupos_disponibles);
    }

    public function test_cupos_disponibles_no_se_serializa_sin_append(): void
    {
        $taller = $this->crearTaller($this->crearDocente());

        $this->assertArrayNotHasKey('cupos_disponibles', $taller->toArray());
        $this->assertArrayHasKey('cupos_disponibles', $taller->append('cupos_disponibles')->toArray());
    }

    public function test_no_se_puede_borrar_un_docente_con_talleres(): void
    {
        $docente = $this->crearDocente();
        $this->crearTaller($docente);

        $this->expectException(QueryException::class);

        $docente->delete();
    }

    public function test_no_se_puede_borrar_un_taller_con_inscripciones(): void
    {
        $taller = $this->crearTaller($this->crearDocente());
        $this->crearInscripcion($taller);

        $this->expectException(QueryException::class);

        $taller->delete();
    }

    private function crearDocente(): Docente
    {
        return Docente::create([
            'nombre' => 'Ana Martínez',
            'email' => 'ana@example.com',
            'especialidad' => 'Cerámica',
        ]);
    }

    private function crearTaller(Docente $docente): Taller
    {
        return $docente->talleres()->create([
            'nombre' => 'Cerámica inicial',
            'descripcion' => 'Torno y modelado',
            'categoria' => 'Cerámica',
            'dia_semana' => 'Lunes',
            'hora_inicio' => '10:00',
            'duracion_minutos' => 90,
            'cupo' => 2,
            'precio' => 12000,
            'fecha_inicio' => '2027-03-01',
        ]);
    }

    private function crearInscripcion(Taller $taller): Inscripcion
    {
        return $taller->inscripciones()->create([
            'nombre_alumno' => 'Luis Gómez',
            'email' => 'luis@example.com',
            'telefono' => '1145550000',
        ]);
    }
}
