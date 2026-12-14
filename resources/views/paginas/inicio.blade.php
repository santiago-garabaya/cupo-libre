@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero">
        <p class="etiqueta">Centro cultural</p>
        <h1>Un lugar para aprender, crear y encontrarse</h1>
        <p class="entrada">Talleres de cerámica, música, fotografía, teatro, literatura y artes plásticas. Grupos reducidos y docentes que acompañan cada proceso.</p>
        <div class="acciones">
            <a class="boton boton-primario" href="{{ route('talleres.index') }}">Ver talleres</a>
            <a class="boton boton-secundario" href="{{ route('contacto') }}">Cómo llegar</a>
        </div>
    </section>

    <section class="seccion">
        <div class="seccion-encabezado">
            <div>
                <p class="etiqueta">Programación</p>
                <h2>Talleres destacados</h2>
            </div>
            <a class="enlace" href="{{ route('talleres.index') }}">Ver todos</a>
        </div>

        @if ($talleres->isEmpty())
            <p class="vacio">Todavía no hay talleres publicados.</p>
        @else
            <div class="grilla-talleres">
                @foreach ($talleres as $taller)
                    @include('paginas._tarjeta-taller', ['taller' => $taller])
                @endforeach
            </div>
        @endif
    </section>

    <section class="beneficios">
        <article>
            <h3>Docentes en actividad</h3>
            <p>Cada taller está a cargo de profesionales que trabajan en su disciplina.</p>
        </article>
        <article>
            <h3>Grupos reducidos</h3>
            <p>Cupos acotados para practicar y recibir devoluciones en cada encuentro.</p>
        </article>
        <article>
            <h3>Inscripción simple</h3>
            <p>Reservá tu lugar desde la página del taller, sin vueltas.</p>
        </article>
    </section>
@endsection
