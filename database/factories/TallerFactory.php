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

        return [
            'docente_id' => Docente::factory(),
            'nombre' => fake()->randomElement(['Taller de ', 'Clínica de ', 'Seminario de ']).$categoria,
            'descripcion' => fake()->paragraph(),
            'categoria' => $categoria,
            'dia_semana' => fake()->randomElement(Taller::DIAS),
            'hora_inicio' => sprintf('%02d:00', fake()->numberBetween(9, 19)),
            'duracion_minutos' => fake()->randomElement([60, 90, 120]),
            'cupo' => fake()->numberBetween(5, 30),
            'precio' => fake()->numberBetween(50, 250) * 100,
            'fecha_inicio' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
        ];
    }
}
