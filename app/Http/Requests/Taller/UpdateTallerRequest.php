<?php

namespace App\Http\Requests\Taller;

use App\Models\Taller;
use Illuminate\Validation\Validator;

class UpdateTallerRequest extends StoreTallerRequest
{
    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $taller = $this->route('taller');

                if (! $taller instanceof Taller || $validator->errors()->has('cupo')) {
                    return;
                }

                $inscriptos = $taller->inscripciones()->count();

                if ($this->integer('cupo') < $inscriptos) {
                    $validator->errors()->add('cupo', "El cupo no puede ser menor a la cantidad de inscriptos ({$inscriptos}).");
                }
            },
        ];
    }
}
