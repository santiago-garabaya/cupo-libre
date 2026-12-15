<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
            ->assertSee('3 / 10')
            ->assertSeeInOrder([
                'Inscriptos',
                '3 / 10',
                route('gestion.talleres.inscripciones.index', $taller),
                '>Ver</a>',
                'Editar',
            ], false)
            ->assertSeeInOrder([
                'Buscar',
                route('gestion.talleres.create'),
                '>Nuevo taller</a>',
            ], false)
            ->assertDontSee('Ver Inscriptos');
    }

    public function test_el_listado_busca_talleres_por_nombre(): void
    {
        Taller::factory()->create(['nombre' => 'Cerámica inicial']);
        Taller::factory()->create(['nombre' => 'Guitarra criolla']);
        Taller::factory()->create(['nombre' => 'Fotografía urbana']);

        $this->get(route('gestion.talleres.index', ['q' => 'cerám']))
            ->assertOk()
            ->assertSee('Cerámica inicial')
            ->assertDontSee('Guitarra criolla')
            ->assertDontSee('Fotografía urbana')
            ->assertSee('value="cerám"', false);

        $this->get(route('gestion.talleres.index', ['q' => 'inexistente']))
            ->assertOk()
            ->assertSee('No hay talleres que coincidan con «inexistente».')
            ->assertDontSee('Cerámica inicial');
    }

    public function test_el_listado_ordena_por_columnas_y_direccion(): void
    {
        $ana = Docente::factory()->create(['nombre' => 'Ana Docente']);
        $zoe = Docente::factory()->create(['nombre' => 'Zoe Docente']);

        $a = Taller::factory()->for($zoe)->create([
            'nombre' => 'A Taller',
            'categoria' => 'Cerámica',
            'dia_semana' => 'Lunes',
            'hora_inicio' => '12:00',
            'precio' => 10000,
            'cupo' => 5,
        ]);
        Inscripcion::factory()->count(3)->for($a)->create();

        $b = Taller::factory()->for($ana)->create([
            'nombre' => 'B Taller',
            'categoria' => 'Música',
            'dia_semana' => 'Jueves',
            'hora_inicio' => '10:00',
            'precio' => 20000,
            'cupo' => 5,
        ]);
        Inscripcion::factory()->for($b)->create();

        $c = Taller::factory()->for($ana)->create([
            'nombre' => 'C Taller',
            'categoria' => 'Fotografía',
            'dia_semana' => 'Lunes',
            'hora_inicio' => '09:00',
            'precio' => 30000,
            'cupo' => 5,
        ]);
        Inscripcion::factory()->count(2)->for($c)->create();

        $ordenes = [
            [[], ['A Taller', 'B Taller', 'C Taller']],
            [['orden' => 'nombre', 'direccion' => 'desc'], ['C Taller', 'B Taller', 'A Taller']],
            [['orden' => 'categoria', 'direccion' => 'asc'], ['A Taller', 'C Taller', 'B Taller']],
            [['orden' => 'categoria', 'direccion' => 'desc'], ['B Taller', 'C Taller', 'A Taller']],
            [['orden' => 'docente', 'direccion' => 'asc'], ['B Taller', 'C Taller', 'A Taller']],
            [['orden' => 'docente', 'direccion' => 'desc'], ['A Taller', 'B Taller', 'C Taller']],
            [['orden' => 'horario', 'direccion' => 'asc'], ['C Taller', 'A Taller', 'B Taller']],
            [['orden' => 'horario', 'direccion' => 'desc'], ['B Taller', 'A Taller', 'C Taller']],
            [['orden' => 'precio', 'direccion' => 'asc'], ['A Taller', 'B Taller', 'C Taller']],
            [['orden' => 'precio', 'direccion' => 'desc'], ['C Taller', 'B Taller', 'A Taller']],
            [['orden' => 'inscriptos', 'direccion' => 'asc'], ['B Taller', 'C Taller', 'A Taller']],
            [['orden' => 'inscriptos', 'direccion' => 'desc'], ['A Taller', 'C Taller', 'B Taller']],
            [['orden' => 'invalido', 'direccion' => 'rara'], ['A Taller', 'B Taller', 'C Taller']],
        ];

        foreach ($ordenes as [$parametros, $esperados]) {
            $this->get(route('gestion.talleres.index', $parametros))
                ->assertOk()
                ->assertSeeInOrder($esperados);
        }
    }

    public function test_la_busqueda_y_el_orden_se_conservan_en_el_listado(): void
    {
        Taller::factory()->create(['nombre' => 'Cerámica inicial', 'precio' => 10000]);
        Taller::factory()->create(['nombre' => 'Cerámica avanzada', 'precio' => 30000]);
        Taller::factory()->create(['nombre' => 'Fotografía urbana', 'precio' => 50000]);

        $this->get(route('gestion.talleres.index', [
            'q' => 'Cerámica',
            'orden' => 'precio',
            'direccion' => 'desc',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Cerámica avanzada', 'Cerámica inicial'])
            ->assertDontSee('Fotografía urbana')
            ->assertSee('name="orden" value="precio"', false)
            ->assertSee('name="direccion" value="desc"', false)
            ->assertSee('q='.urlencode('Cerámica'), false)
            ->assertSee('orden=precio', false)
            ->assertSee('aria-sort="descending"', false)
            ->assertSee('↓');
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
            ->assertSee('Nuevo taller')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('<input id="imagen" name="imagen" type="file"', false);

        $this->get(route('gestion.talleres.edit', $taller))
            ->assertOk()
            ->assertSee('Taller existente')
            ->assertSee('<input id="imagen" name="imagen" type="file"', false);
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

    public function test_se_puede_crear_un_taller_con_imagen(): void
    {
        Storage::fake('talleres');
        $docente = Docente::factory()->create();

        $response = $this->post(route('gestion.talleres.store'), $this->datosValidos($docente, [
            'imagen' => $this->imagenValida(),
        ]));

        $response->assertRedirect(route('gestion.talleres.index'));
        $response->assertSessionHas('status', 'El taller se creó correctamente.');

        $taller = Taller::firstOrFail();

        $this->assertStringStartsWith('subidas/', $taller->imagen_archivo);
        Storage::disk('talleres')->assertExists($taller->imagen_archivo);
        $this->assertStringEndsWith('/img/talleres/'.$taller->imagen_archivo, $taller->imagen);
    }

    public function test_rechaza_archivos_que_no_son_imagenes(): void
    {
        Storage::fake('talleres');
        $docente = Docente::factory()->create();

        $response = $this->from(route('gestion.talleres.create'))
            ->post(route('gestion.talleres.store'), $this->datosValidos($docente, [
                'imagen' => UploadedFile::fake()->createWithContent('documento.pdf', '%PDF-1.4 prueba'),
            ]));

        $response->assertRedirect(route('gestion.talleres.create'));
        $response->assertSessionHasErrors(['imagen' => 'El archivo imagen debe ser una imagen.']);

        $this->assertDatabaseCount('talleres', 0);
    }

    public function test_actualizar_la_imagen_reemplaza_la_anterior(): void
    {
        Storage::fake('talleres');
        Storage::disk('talleres')->put('subidas/anterior.jpg', 'anterior');

        $taller = Taller::factory()->create(['imagen_archivo' => 'subidas/anterior.jpg']);

        $response = $this->put(route('gestion.talleres.update', $taller), $this->datosValidos($taller->docente, [
            'imagen' => $this->imagenValida('nueva.jpg'),
        ]));

        $response->assertRedirect(route('gestion.talleres.index'));

        $taller->refresh();

        $this->assertNotSame('subidas/anterior.jpg', $taller->imagen_archivo);
        Storage::disk('talleres')->assertMissing('subidas/anterior.jpg');
        Storage::disk('talleres')->assertExists($taller->imagen_archivo);
    }

    public function test_actualizar_sin_imagen_conserva_la_actual(): void
    {
        Storage::fake('talleres');
        Storage::disk('talleres')->put('subidas/actual.jpg', 'actual');

        $taller = Taller::factory()->create(['imagen_archivo' => 'subidas/actual.jpg']);

        $this->put(route('gestion.talleres.update', $taller), $this->datosValidos($taller->docente))
            ->assertRedirect(route('gestion.talleres.index'));

        $this->assertSame('subidas/actual.jpg', $taller->fresh()->imagen_archivo);
        Storage::disk('talleres')->assertExists('subidas/actual.jpg');
    }

    public function test_eliminar_un_taller_borra_su_imagen_subida(): void
    {
        Storage::fake('talleres');
        Storage::disk('talleres')->put('subidas/foto.jpg', 'foto');

        $taller = Taller::factory()->create(['imagen_archivo' => 'subidas/foto.jpg']);

        $this->delete(route('gestion.talleres.destroy', $taller))
            ->assertRedirect(route('gestion.talleres.index'));

        $this->assertDatabaseMissing('talleres', ['id' => $taller->id]);
        Storage::disk('talleres')->assertMissing('subidas/foto.jpg');
    }

    private function imagenValida(string $nombre = 'foto.jpg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $nombre,
            file_get_contents(public_path('img/talleres/03-guitarra-criolla.jpg')),
        );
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
