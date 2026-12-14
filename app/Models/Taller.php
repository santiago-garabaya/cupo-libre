<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;

class Taller extends Model
{
    use HasFactory;

    public const CATEGORIAS = [
        'Artes plásticas',
        'Música',
        'Fotografía',
        'Artes escénicas',
        'Cerámica',
        'Literatura',
    ];

    public const DIAS = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
        'Sábado',
    ];

    protected $table = 'talleres';

    protected $fillable = [
        'docente_id',
        'nombre',
        'descripcion',
        'categoria',
        'dia_semana',
        'hora_inicio',
        'duracion_minutos',
        'cupo',
        'precio',
        'fecha_inicio',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'fecha_inicio' => 'date',
            'cupo' => 'integer',
            'duracion_minutos' => 'integer',
        ];
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class);
    }

    protected function cuposDisponibles(): Attribute
    {
        return Attribute::make(
            get: fn (): int => max(0, $this->cupo - ($this->inscripciones_count ?? $this->inscripciones()->count())),
        );
    }

    protected function horario(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $inicio = Carbon::parse($this->hora_inicio);

                return $inicio->format('H:i').' a '.$inicio->copy()->addMinutes($this->duracion_minutos)->format('H:i');
            },
        );
    }

    protected function precioFormateado(): Attribute
    {
        return Attribute::make(
            get: fn (): string => Number::currency((float) $this->precio, 'ARS', 'es_AR', 0),
        );
    }

    public function tieneInscripciones(): bool
    {
        return $this->inscripciones()->exists();
    }
}
