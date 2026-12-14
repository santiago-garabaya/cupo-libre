<?php

namespace App\Http\Requests\Inscripcion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInscripcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre_alumno' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('inscripciones', 'email')->where('taller_id', $this->tallerId()),
            ],
            'telefono' => ['nullable', 'string', 'max:50'],
        ];
    }

    private function tallerId(): int
    {
        return $this->route('taller')->getKey();
    }
}
