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

    public function test_el_logo_usa_la_fuente_normal_para_cupo_y_la_itálica_para_libre(): void
    {
        $this->assertFileExists(public_path('fonts/ABCOtto-Variable.woff2'));
        $this->assertFileExists(public_path('fonts/ABCOtto-VariableItalic.woff2'));

        $css = file_get_contents(public_path('css/app.css'));

        $this->assertStringContainsString('ABCOtto-Variable.woff2', $css);
        $this->assertStringContainsString('ABCOtto-VariableItalic.woff2', $css);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('<span class="marca-texto">Cupo<span class="marca-libre">Libre</span></span>', false)
            ->assertDontSee('marca-punto');
    }

    public function test_el_contacto_muestra_los_datos_los_horarios_y_el_mapa(): void
    {
        $this->get(route('contacto'))
            ->assertOk()
            ->assertSeeInOrder([
                'contacto-columna',
                'Datos del centro',
                'Horarios de atención',
                'panel-mapa',
                '<iframe',
            ], false)
            ->assertSee('https://www.google.com/maps?q='.urlencode('Av. Corrientes 2039, CABA, Argentina'), false)
            ->assertSee('title="Mapa de ubicación de CupoLibre"', false)
            ->assertSee('(+54 11) 5032-0076')
            ->assertSee('contacto@davinci.edu.ar');
    }

    public function test_el_inicio_muestra_el_hero_con_su_carousel(): void
    {
        $respuesta = $this->get(route('inicio'));

        $respuesta->assertOk()
            ->assertSee('Aprendé. Creá. Encontrate.')
            ->assertSee('data-carousel', false)
            ->assertSee('js/carousel.js', false)
            ->assertDontSee('Un lugar para aprender, crear y encontrarse');

        $imagenes = $respuesta->viewData('heroImagenes');

        $this->assertGreaterThanOrEqual(2, count($imagenes));
        $this->assertFileExists(public_path('js/carousel.js'));

        foreach ($imagenes as $imagen) {
            $respuesta->assertSee($imagen, false);
        }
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

    public function test_las_tarjetas_muestran_la_foto_del_taller(): void
    {
        Taller::factory()->create([
            'nombre' => 'Cerámica inicial: torno y modelado',
            'categoria' => 'Cerámica',
        ]);

        $this->get(route('talleres.index'))
            ->assertOk()
            ->assertSee('img/talleres/01-ceramica-inicial.jpg', false);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('img/talleres/01-ceramica-inicial.jpg', false);
    }

    public function test_un_taller_sin_foto_usa_la_imagen_por_defecto(): void
    {
        $taller = new Taller;

        $this->assertStringEndsWith('/img/talleres/default.svg', $taller->imagen);

        $taller->id = 99;

        $this->assertStringEndsWith('/img/talleres/default.svg', $taller->imagen);
    }

    public function test_las_fotos_de_los_talleres_existen(): void
    {
        $this->assertCount(15, Taller::FOTOS);

        foreach (Taller::FOTOS as $archivo) {
            $this->assertFileExists(public_path('img/talleres/'.$archivo));
        }

        $this->assertFileExists(public_path('img/talleres/default.svg'));
        $this->assertSame(1, count(glob(public_path('img/talleres/*.svg'))));
    }
}
