<?php

return [
    'email' => 'El campo :attribute debe ser un email válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'date_format' => 'El campo :attribute debe tener el formato :format.',
    'in' => 'El valor seleccionado en :attribute no es válido.',
    'exists' => 'El valor seleccionado en :attribute no existe.',
    'unique' => 'El valor de :attribute ya está en uso.',
    'image' => 'El archivo :attribute debe ser una imagen.',
    'mimes' => 'El archivo :attribute debe ser de tipo: :values.',
    'uploaded' => 'No se pudo subir :attribute.',
    'file' => 'El archivo :attribute no es válido.',

    'max' => [
        'file' => 'El archivo :attribute no puede superar los :max kilobytes.',
        'string' => 'El campo :attribute no puede superar los :max caracteres.',
    ],

    'min' => [
        'numeric' => 'El campo :attribute debe ser mayor o igual a :min.',
    ],

    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
    ],

    'attributes' => [
        'nombre' => 'nombre',
        'nombre_alumno' => 'nombre del alumno',
        'email' => 'email',
        'telefono' => 'teléfono',
        'descripcion' => 'descripción',
        'categoria' => 'categoría',
        'docente_id' => 'docente',
        'dia_semana' => 'día',
        'hora_inicio' => 'hora de inicio',
        'duracion_minutos' => 'duración',
        'cupo' => 'cupo',
        'precio' => 'precio',
        'fecha_inicio' => 'fecha de inicio',
        'imagen' => 'imagen',
    ],
];
