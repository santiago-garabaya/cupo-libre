@extends('layouts.app')

@section('titulo', $taller->nombre)

@section('contenido')
    <a class="volver" href="{{ route('talleres.index') }}">← Volver a talleres</a>

    <article class="detalle-taller">
        <header class="detalle-cabecera">
            <span class="chip">{{ $taller->categoria }}</span>
            <h1>{{ $taller->nombre }}</h1>
            <p class="detalle-docente">Con {{ $taller->docente->nombre }} · {{ $taller->docente->especialidad }}</p>
        </header>

        <div class="detalle-cuerpo">
            <dl class="datos">
                <div>
                    <dt>Día y horario</dt>
                    <dd>{{ $taller->dia_semana }} · {{ $taller->horario }}</dd>
                </div>
                <div>
                    <dt>Duración</dt>
                    <dd>{{ $taller->duracion_minutos }} minutos</dd>
                </div>
                <div>
                    <dt>Inicio</dt>
                    <dd>{{ $taller->fecha_inicio->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt>Precio</dt>
                    <dd class="precio">{{ $taller->precio_formateado }}</dd>
                </div>
                <div>
                    <dt>Cupos</dt>
                    <dd>{{ $taller->cupos_disponibles }} de {{ $taller->cupo }}</dd>
                </div>
            </dl>

            <section class="descripcion">
                <h2>Sobre el taller</h2>
                <p>{{ $taller->descripcion ?: 'Todavía no hay una descripción para este taller.' }}</p>
            </section>
        </div>
    </article>

    <section class="inscripcion" id="inscripcion">
        <h2>Inscribirme</h2>

        @if ($taller->cupos_disponibles === 0)
            <p class="aviso aviso-completo">Este taller está completo. No quedan cupos disponibles.</p>
        @else
            <p class="entrada">Completá tus datos y reservá tu lugar.</p>

            <form class="formulario" method="POST" action="{{ route('talleres.inscripciones.store', $taller) }}">
                @csrf

                <div class="campo">
                    <label for="nombre_alumno">Nombre y apellido</label>
                    <input id="nombre_alumno" name="nombre_alumno" type="text" value="{{ old('nombre_alumno') }}" maxlength="255" required>
                    @error('nombre_alumno')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required>
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono <span class="opcional">(opcional)</span></label>
                    <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" maxlength="50">
                    @error('telefono')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button class="boton boton-primario" type="submit">Confirmar inscripción</button>
            </form>
        @endif
    </section>
@endsection
