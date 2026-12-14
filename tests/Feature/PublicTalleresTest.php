<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTalleresTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_cuatro_paginas_publicas_responden_200(): void
    {
        $taller = Taller::factory()->create();

        $this->get(route('inicio'))->assertOk();
        $this->get(route('talleres.index'))->assertOk();
        $this->get(route('talleres.show', $taller))->assertOk();
        $this->get(route('contacto'))->assertOk();
    }

    public function test_el_listado_muestra_los_datos_del_taller(): void
    {
        $docente = Docente::factory()->create(['nombre' => 'Ana Martínez']);

        Taller::factory()->for($docente)->create([
            'nombre' => 'Cerámica inicial',
            'categoria' => 'Cerámica',
            'dia_semana' => 'Lunes',
            'hora_inicio' => '10:00',
            'duracion_minutos' => 90,
            'precio' => 12000,
            'cupo' => 10,
            'fecha_inicio' => '2027-03-01',
        ]);

        $this->get(route('talleres.index'))
            ->assertOk()
            ->assertSee('Cerámica inicial')
            ->assertSee('Ana Martínez')
            ->assertSee('Cerámica')
            ->assertSee('Lunes')
            ->assertSee('10:00')
            ->assertSee('12.000');
    }

    public function test_el_filtro_por_categoria_reduce_el_listado(): void
    {
        Taller::factory()->create(['nombre' => 'Taller de Cerámica', 'categoria' => 'Cerámica']);
        Taller::factory()->create(['nombre' => 'Taller de Música', 'categoria' => 'Música']);

        $this->get(route('talleres.index', ['categoria' => 'Cerámica']))
            ->assertOk()
            ->assertSee('Taller de Cerámica')
            ->assertDontSee('Taller de Música');
    }

    public function test_una_categoria_invalida_se_ignora(): void
    {
        Taller::factory()->create(['nombre' => 'Taller de Cerámica', 'categoria' => 'Cerámica']);

        $this->get(route('talleres.index', ['categoria' => 'No existe']))
            ->assertOk()
            ->assertSee('Taller de Cerámica');
    }

    public function test_el_detalle_muestra_completo_o_el_formulario_segun_los_cupos(): void
    {
        $lleno = Taller::factory()->create(['cupo' => 1]);
        $lleno->inscripciones()->create([
            'nombre_alumno' => 'Luis Gómez',
            'email' => 'luis@example.com',
            'telefono' => '1145550000',
        ]);

        $this->get(route('talleres.show', $lleno))
            ->assertOk()
            ->assertSee('Este taller está completo')
            ->assertDontSee('Confirmar inscripción');

        $disponible = Taller::factory()->create(['cupo' => 5]);

        $this->get(route('talleres.show', $disponible))
            ->assertOk()
            ->assertSee('Confirmar inscripción');
    }
}
