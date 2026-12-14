<?php

namespace App\Services;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InscripcionService
{
    /**
     * @param  array{nombre_alumno: string, email: string, telefono?: ?string}  $datos
     *
     * @throws ValidationException
     */
    public function crear(Taller $taller, array $datos): Inscripcion
    {
        return DB::transaction(function () use ($taller, $datos): Inscripcion {
            $tallerBloqueado = Taller::query()
                ->lockForUpdate()
                ->findOrFail($taller->getKey());

            if ($tallerBloqueado->cupos_disponibles <= 0) {
                throw ValidationException::withMessages([
                    'taller' => 'El taller no tiene cupos disponibles.',
                ]);
            }

            $emailRepetido = $tallerBloqueado->inscripciones()
                ->where('email', $datos['email'])
                ->exists();

            if ($emailRepetido) {
                throw ValidationException::withMessages([
                    'email' => 'Este email ya está inscripto en el taller.',
                ]);
            }

            try {
                return $tallerBloqueado->inscripciones()->create($datos);
            } catch (QueryException $excepcion) {
                if ($excepcion->getCode() === '23000') {
                    throw ValidationException::withMessages([
                        'email' => 'Este email ya está inscripto en el taller.',
                    ]);
                }

                throw $excepcion;
            }
        });
    }
}
