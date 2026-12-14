@extends('layouts.app')

@section('titulo', 'Talleres')

@section('contenido')
    <header class="encabezado-seccion">
        <p class="etiqueta">Programación</p>
        <h1>Talleres</h1>
        <p class="entrada">Filtrá por categoría para encontrar el taller que buscás.</p>
    </header>

    <form class="filtro" method="GET" action="{{ route('talleres.index') }}">
        <div class="campo">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria }}" @selected($categoriaActual === $categoria)>{{ $categoria }}</option>
                @endforeach
            </select>
        </div>
        <button class="boton boton-primario" type="submit">Filtrar</button>
        @if ($categoriaActual)
            <a class="boton boton-texto" href="{{ route('talleres.index') }}">Limpiar filtro</a>
        @endif
    </form>

    @if ($talleres->isEmpty())
        <div class="vacio">
            <p>No hay talleres en esta categoría por el momento.</p>
            <a href="{{ route('talleres.index') }}">Ver todos los talleres</a>
        </div>
    @else
        <div class="grilla-talleres">
            @foreach ($talleres as $taller)
                @include('paginas._tarjeta-taller', ['taller' => $taller])
            @endforeach
        </div>
    @endif
@endsection
