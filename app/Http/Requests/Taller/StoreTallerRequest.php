<?php

namespace App\Http\Requests\Taller;

use App\Models\Taller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTallerRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria' => ['required', Rule::in(Taller::CATEGORIAS)],
            'docente_id' => ['required', 'integer', 'exists:docentes,id'],
            'dia_semana' => ['required', Rule::in(Taller::DIAS)],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion_minutos' => ['required', 'integer', 'between:30,240'],
            'cupo' => ['required', 'integer', 'between:1,30'],
            'precio' => ['required', 'numeric', 'min:0'],
            'fecha_inicio' => ['required', 'date'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
