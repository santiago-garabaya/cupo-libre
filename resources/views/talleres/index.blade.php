@extends('layouts.app')

@section('titulo', 'Gestión de talleres')

@section('contenido')
    <header class="seccion-encabezado">
        <div>
            <p class="etiqueta">Gestión</p>
            <h1>Talleres</h1>
            <p class="entrada">Administrá la oferta de talleres del centro cultural.</p>
        </div>
        <a class="boton boton-primario" href="{{ route('gestion.talleres.create') }}">Nuevo taller</a>
    </header>

    @if ($talleres->isEmpty())
        <div class="vacio">
            <p>Todavía no hay talleres cargados.</p>
            <a href="{{ route('gestion.talleres.create') }}">Crear el primero</a>
        </div>
    @else
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Taller</th>
                        <th>Categoría</th>
                        <th>Docente</th>
                        <th>Horario</th>
                        <th>Precio</th>
                        <th>Inscriptos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($talleres as $taller)
                        <tr>
                            <td>
                                <strong>{{ $taller->nombre }}</strong>
                                <br>
                                <a class="enlace" href="{{ route('talleres.show', $taller) }}">Ver público</a>
                            </td>
                            <td>{{ $taller->categoria }}</td>
                            <td>{{ $taller->docente->nombre }}</td>
                            <td>{{ $taller->dia_semana }} · {{ $taller->horario }}</td>
                            <td>{{ $taller->precio_formateado }}</td>
                            <td>
                                <span @class([
                                    'chip',
                                    'chip-completo' => $taller->inscripciones_count >= $taller->cupo,
                                    'chip-cupo' => $taller->inscripciones_count < $taller->cupo,
                                ])>{{ $taller->inscripciones_count }} / {{ $taller->cupo }}</span>
                            </td>
                            <td class="acciones-tabla">
                                <div class="acciones-fila">
                                    <a class="boton boton-texto" href="{{ route('gestion.talleres.inscripciones.index', $taller) }}">Inscriptos</a>
                                    <a class="boton boton-secundario" href="{{ route('gestion.talleres.edit', $taller) }}">Editar</a>
                                    <form method="POST" action="{{ route('gestion.talleres.destroy', $taller) }}" onsubmit="return confirm('¿Eliminar este taller?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="boton boton-peligro" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
