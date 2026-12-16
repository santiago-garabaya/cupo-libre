<?php

namespace Database\Factories;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Eloquent\Factories\Factory;

class TallerFactory extends Factory
{
    public function definition(): array
    {
        $categoria = fake()->randomElement(Taller::CATEGORIAS);
        $diaSemana = fake()->randomElement(Taller::DIAS);
        $duracion = fake()->randomElement([60, 90, 120]);

        return [
            'docente_id' => Docente::factory(),
            'nombre' => fake()->randomElement(['Taller de ', 'Clínica de ', 'Seminario de ']).$categoria,
            'descripcion' => fake()->paragraph(),
            'categoria' => $categoria,
            'dia_semana' => $diaSemana,
            'hora_inicio' => $this->horaInicioPara($diaSemana, $duracion),
            'duracion_minutos' => $duracion,
            'cupo' => fake()->numberBetween(5, 30),
            'precio' => fake()->numberBetween(50, 250) * 100,
            'fecha_inicio' => $this->proximaFechaPara($diaSemana),
        ];
    }

    /**
     * Hora de inicio dentro del horario de atención del centro.
     * Lunes a viernes: 09:00 a 20:00; sábados: 09:00 a 13:00.
     */
    private function horaInicioPara(string $diaSemana, int $duracionMinutos): string
    {
        $apertura = 9 * 60;
        $cierre = ($diaSemana === 'Sábado' ? 13 : 20) * 60;
        $inicio = fake()->numberBetween($apertura, $cierre - $duracionMinutos);
        $inicio -= $inicio % 15;

        return sprintf('%02d:%02d', intdiv($inicio, 60), $inicio % 60);
    }

    /**
     * Próxima fecha que cae en el día de la semana del taller.
     */
    private function proximaFechaPara(string $diaSemana): string
    {
        $indice = array_search($diaSemana, Taller::DIAS, true);
        $objetivo = is_int($indice) ? $indice + 1 : 1;
        $fecha = now()->addDays(fake()->numberBetween(7, 84))->startOfDay();

        while ($fecha->isoWeekday() !== $objetivo) {
            $fecha->addDay();
        }

        return $fecha->toDateString();
    }
}
