@extends('layouts.app')

@section('titulo', 'Inscriptos')

@section('contenido')
    <p class="volver">
        @if (Route::has('gestion.talleres.index'))
            <a href="{{ route('gestion.talleres.index') }}">← Gestión de talleres</a> ·
        @endif
        <a href="{{ route('talleres.show', $taller) }}">Ver el taller</a>
    </p>

    <header class="encabezado-seccion">
        <p class="etiqueta">Gestión</p>
        <h1>Inscriptos</h1>
        <p class="entrada">{{ $taller->nombre }} · {{ $inscripciones->count() }} de {{ $taller->cupo }} cupos ocupados</p>
    </header>

    @if ($inscripciones->isEmpty())
        <div class="vacio">
            <p>Todavía no hay inscriptos en este taller.</p>
            <a href="{{ route('talleres.show', $taller) }}">Ver el taller</a>
        </div>
    @else
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Inscripción</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inscripciones as $inscripcion)
                        <tr>
                            <td>{{ $inscripcion->nombre_alumno }}</td>
                            <td>{{ $inscripcion->email }}</td>
                            <td>{{ $inscripcion->telefono ?: '—' }}</td>
                            <td>{{ $inscripcion->created_at->format('d/m/Y H:i') }}</td>
                            <td class="acciones-tabla">
                                <form method="POST" action="{{ route('gestion.inscripciones.destroy', $inscripcion) }}" onsubmit="return confirm('¿Cancelar esta inscripción?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="boton boton-peligro" type="submit">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
