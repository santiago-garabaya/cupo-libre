<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'taller_id',
        'nombre_alumno',
        'email',
        'telefono',
    ];

    public function taller(): BelongsTo
    {
        return $this->belongsTo(Taller::class);
    }
}
