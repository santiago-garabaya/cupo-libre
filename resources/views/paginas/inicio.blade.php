@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero-carousel" data-carousel aria-label="Imágenes del centro cultural">
        @if ($heroImagenes !== [])
            <div class="hero-slides" aria-hidden="true">
                @foreach ($heroImagenes as $index => $imagen)
                    <img
                        @class(['hero-slide', 'activa' => $index === 0])
                        src="{{ $imagen }}"
                        alt=""
                        width="1600"
                        height="900"
                        @if ($index > 0) loading="lazy" @endif
                    >
                @endforeach
            </div>
        @endif

        <div class="hero-contenido">
            <h1>Aprendé. Creá. Encontrate.</h1>
            <p class="entrada">Talleres de cerámica, música, fotografía, teatro, literatura y artes plásticas. Grupos reducidos y docentes que acompañan cada proceso.</p>
            <div class="acciones">
                <a class="boton boton-primario" href="{{ route('talleres.index') }}">Ver talleres</a>
                <a class="boton boton-secundario" href="{{ route('contacto') }}">Cómo llegar</a>
            </div>
        </div>

        @if (count($heroImagenes) > 1)
            <div class="hero-puntos" role="group" aria-label="Elegir imagen">
                @foreach ($heroImagenes as $index => $imagen)
                    <button
                        type="button"
                        @class(['hero-punto', 'activo' => $index === 0])
                        data-indice="{{ $index }}"
                        aria-label="Ver imagen {{ $index + 1 }} de {{ count($heroImagenes) }}"
                        @if ($index === 0) aria-current="true" @endif
                    ></button>
                @endforeach
            </div>
        @endif
    </section>

    <section class="seccion">
        <div class="seccion-encabezado">
            <div>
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

@push('scripts')
    <script src="{{ asset('js/carousel.js') }}?v={{ filemtime(public_path('js/carousel.js')) }}" defer></script>
@endpush
