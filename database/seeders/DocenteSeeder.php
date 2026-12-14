<?php

namespace Database\Seeders;

use App\Models\Docente;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = [
            ['nombre' => 'Ana Martínez', 'email' => 'ana.martinez@cupolibre.test', 'especialidad' => 'Cerámica'],
            ['nombre' => 'Bruno Ferrari', 'email' => 'bruno.ferrari@cupolibre.test', 'especialidad' => 'Fotografía'],
            ['nombre' => 'Carla Giménez', 'email' => 'carla.gimenez@cupolibre.test', 'especialidad' => 'Música'],
            ['nombre' => 'Diego Sosa', 'email' => 'diego.sosa@cupolibre.test', 'especialidad' => 'Artes escénicas'],
            ['nombre' => 'Elena Ruiz', 'email' => 'elena.ruiz@cupolibre.test', 'especialidad' => 'Literatura'],
            ['nombre' => 'Facundo Peralta', 'email' => 'facundo.peralta@cupolibre.test', 'especialidad' => 'Artes plásticas'],
        ];

        foreach ($docentes as $docente) {
            Docente::create($docente);
        }
    }
}
