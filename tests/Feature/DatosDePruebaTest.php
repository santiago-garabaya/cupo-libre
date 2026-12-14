<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatosDePruebaTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_factories_generan_datos_relacionados_y_unicos(): void
    {
        $taller = Taller::factory()->create(['cupo' => 20]);

        Inscripcion::factory()->count(10)->for($taller)->create();

        $this->assertNotNull($taller->docente);
        $this->assertSame(10, $taller->inscripciones()->count());
        $this->assertSame(10, $taller->inscripciones()->distinct()->count('email'));
    }

    public function test_los_seeders_respetan_cupos_y_dejan_un_taller_lleno_y_uno_vacio(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(5, Docente::count());
        $this->assertGreaterThanOrEqual(15, Taller::count());
        $this->assertGreaterThanOrEqual(60, Inscripcion::count());

        $talleres = Taller::withCount('inscripciones')->get();

        $this->assertGreaterThanOrEqual(1, $talleres->filter(
            fn (Taller $taller): bool => (int) $taller->inscripciones_count === (int) $taller->cupo,
        )->count());

        $this->assertGreaterThanOrEqual(1, $talleres->filter(
            fn (Taller $taller): bool => (int) $taller->inscripciones_count === 0,
        )->count());

        $this->assertSame(0, $talleres->filter(
            fn (Taller $taller): bool => (int) $taller->inscripciones_count > (int) $taller->cupo,
        )->count());

        $duplicados = DB::table('inscripciones')
            ->select('taller_id', 'email')
            ->groupBy('taller_id', 'email')
            ->havingRaw('count(*) > 1')
            ->get();

        $this->assertCount(0, $duplicados);
    }
}
