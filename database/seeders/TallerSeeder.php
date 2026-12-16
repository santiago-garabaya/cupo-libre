<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class TallerSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = Docente::orderBy('id')->get();

        $talleres = [
            ['nombre' => 'Cerámica inicial: torno y modelado', 'categoria' => 'Cerámica', 'cupo' => 12],
            ['nombre' => 'Fotografía urbana con celular', 'categoria' => 'Fotografía', 'cupo' => 8],
            ['nombre' => 'Guitarra criolla para principiantes', 'categoria' => 'Música', 'cupo' => 10],
            ['nombre' => 'Teatro: improvisación y escena', 'categoria' => 'Artes escénicas', 'cupo' => 6],
            ['nombre' => 'Escritura creativa: cuentos breves', 'categoria' => 'Literatura', 'cupo' => 15],
            ['nombre' => 'Pintura al óleo: color y luz', 'categoria' => 'Artes plásticas', 'cupo' => 20],
            ['nombre' => 'Cerámica avanzada: esmaltes', 'categoria' => 'Cerámica', 'cupo' => 5],
            ['nombre' => 'Laboratorio digital: revelado RAW', 'categoria' => 'Fotografía', 'cupo' => 10],
            ['nombre' => 'Coro juvenil: repertorio latinoamericano', 'categoria' => 'Música', 'cupo' => 8],
            ['nombre' => 'Danza contemporánea: cuerpo y ritmo', 'categoria' => 'Artes escénicas', 'cupo' => 12],
            ['nombre' => 'Poesía: lectura y escritura', 'categoria' => 'Literatura', 'cupo' => 6],
            ['nombre' => 'Dibujo de figura humana', 'categoria' => 'Artes plásticas', 'cupo' => 10],
            ['nombre' => 'Escultura en arcilla', 'categoria' => 'Cerámica', 'cupo' => 8],
            ['nombre' => 'Retrato en estudio', 'categoria' => 'Fotografía', 'cupo' => 15],
            ['nombre' => 'Percusión latinoamericana', 'categoria' => 'Música', 'cupo' => 5],
        ];

        $horas = ['10:00', '14:00', '18:00'];
        $horasSabado = ['09:00', '10:00', '11:00'];
        $duraciones = [60, 90, 120];
        $dias = Taller::DIAS;

        foreach ($talleres as $indice => $datos) {
            $posicionDia = $indice % count($dias);
            $diaSemana = $dias[$posicionDia];
            $duracion = $duraciones[$indice % count($duraciones)];

            // La fecha de inicio se ajusta al día de la semana del taller.
            $fechaInicio = now()->addDays(14 + $indice)->startOfDay();

            while ($fechaInicio->isoWeekday() !== $posicionDia + 1) {
                $fechaInicio->addDay();
            }

            Taller::factory()->create([
                ...$datos,
                'docente_id' => $docentes[$indice % $docentes->count()]->id,
                'dia_semana' => $diaSemana,
                'hora_inicio' => $diaSemana === 'Sábado'
                    ? $horasSabado[$indice % count($horasSabado)]
                    : $horas[$indice % count($horas)],
                'duracion_minutos' => $duracion,
                'precio' => 8000 + ($indice * 1000),
                'fecha_inicio' => $fechaInicio->toDateString(),
            ]);
        }
    }
}
