<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $talleres = Taller::orderBy('id')->get();

        if ($talleres->count() < 3) {
            return;
        }

        // El primer taller queda lleno y el último sin inscriptos: así las
        // demostraciones de las reglas de negocio tienen ambos casos.
        $completo = $talleres->first();
        $parciales = $talleres->slice(1, $talleres->count() - 2)->values();

        $inscriptos = [];
        foreach ($parciales as $taller) {
            $inscriptos[$taller->id] = 0;
        }

        $total = 0;
        $numero = 1;

        $inscribir = function (Taller $taller) use (&$inscriptos, &$total, &$numero): void {
            Inscripcion::factory()->for($taller)->create([
                'email' => sprintf('alumno%03d@cupolibre.test', $numero),
            ]);

            $tallerId = $taller->getKey();
            if (array_key_exists($tallerId, $inscriptos)) {
                $inscriptos[$tallerId]++;
            }

            $numero++;
            $total++;
        };

        for ($i = 0; $i < $completo->cupo; $i++) {
            $inscribir($completo);
        }

        $intentos = 0;
        while ($total < 60 && $intentos < 1000) {
            foreach ($parciales as $taller) {
                if ($total >= 60) {
                    break;
                }
                if ($inscriptos[$taller->id] >= $taller->cupo) {
                    continue;
                }
                $inscribir($taller);
            }

            $intentos++;
        }
    }
}
