@extends('layouts.app')

@section('titulo', 'Gestión de talleres')

@section('contenido')
    @php
        $columnasOrdenables = [
            'nombre' => 'Taller',
            'categoria' => 'Categoría',
            'docente' => 'Docente',
            'horario' => 'Horario',
            'precio' => 'Precio',
            'inscriptos' => 'Inscriptos',
        ];
        $parametrosOrden = array_filter([
            'orden' => $orden !== 'nombre' ? $orden : null,
            'direccion' => $direccion !== 'asc' ? $direccion : null,
        ], fn ($valor) => $valor !== null);
    @endphp

    <header class="seccion-encabezado">
        <div>
            <h1>Talleres</h1>
            <p class="entrada">Administrá la oferta de talleres del centro cultural.</p>
        </div>
    </header>

    @if ($talleres->isNotEmpty() || $busqueda !== '')
        <form class="filtro" method="GET" action="{{ route('gestion.talleres.index') }}">
            <div class="campo">
                <label for="q">Buscar por nombre</label>
                <input id="q" name="q" type="search" value="{{ $busqueda }}" placeholder="Nombre del taller">
            </div>
            @foreach ($parametrosOrden as $parametro => $valor)
                <input type="hidden" name="{{ $parametro }}" value="{{ $valor }}">
            @endforeach
            <button class="boton boton-secundario" type="submit">Buscar</button>
            @if ($busqueda !== '')
                <a class="boton boton-texto" href="{{ route('gestion.talleres.index', $parametrosOrden) }}">Limpiar</a>
            @endif
            <a class="boton boton-primario filtro-nuevo" href="{{ route('gestion.talleres.create') }}">Nuevo taller</a>
        </form>
    @endif

    @if ($talleres->isEmpty())
        <div class="vacio">
            @if ($busqueda !== '')
                <p>No hay talleres que coincidan con «{{ $busqueda }}».</p>
                <a href="{{ route('gestion.talleres.index', $parametrosOrden) }}">Ver todos los talleres</a>
            @else
                <p>Todavía no hay talleres cargados.</p>
                <a href="{{ route('gestion.talleres.create') }}">Crear el primero</a>
            @endif
        </div>
    @else
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        @foreach ($columnasOrdenables as $clave => $etiqueta)
                            @php
                                $activa = $orden === $clave;
                                $siguienteDireccion = $activa && $direccion === 'asc' ? 'desc' : 'asc';
                                $parametrosEnlace = array_filter([
                                    'q' => $busqueda !== '' ? $busqueda : null,
                                    'orden' => $clave,
                                    'direccion' => $siguienteDireccion,
                                ], fn ($valor) => $valor !== null);
                            @endphp
                            <th scope="col" @if ($activa) aria-sort="{{ $direccion === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                <a @class(['orden-columna', 'orden-activa' => $activa]) href="{{ route('gestion.talleres.index', $parametrosEnlace) }}">
                                    {{ $etiqueta }}
                                    @if ($activa)
                                        <span class="orden-flecha" aria-hidden="true">{{ $direccion === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                        @endforeach
                        <th scope="col"></th>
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
                                <div class="celda-inscriptos">
                                    <span @class([
                                        'chip',
                                        'chip-completo' => $taller->inscripciones_count >= $taller->cupo,
                                        'chip-cupo' => $taller->inscripciones_count < $taller->cupo,
                                    ])>{{ $taller->inscripciones_count }} / {{ $taller->cupo }}</span>
                                    <a class="enlace" href="{{ route('gestion.talleres.inscripciones.index', $taller) }}">Ver</a>
                                </div>
                            </td>
                            <td class="acciones-tabla">
                                <div class="acciones-fila">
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
