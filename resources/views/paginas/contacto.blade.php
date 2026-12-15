@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')
    <header class="encabezado-seccion">
        <h1>Contacto y ubicación</h1>
        <p class="entrada">Estamos en el corazón de la ciudad, a pocas cuadras de la estación de subte.</p>
    </header>

    <div class="contacto-grid">
        <div class="contacto-columna">
            <section class="panel">
                <h2>Datos del centro</h2>
                <dl class="datos">
                    <div>
                        <dt>Dirección</dt>
                        <dd>{{ $contacto['direccion'] }}</dd>
                    </div>
                    <div>
                        <dt>Teléfono</dt>
                        <dd>{{ $contacto['telefono'] }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd><a href="mailto:{{ $contacto['email'] }}">{{ $contacto['email'] }}</a></dd>
                    </div>
                </dl>
            </section>

            <section class="panel">
                <h2>Horarios de atención</h2>
                <dl class="datos">
                    @foreach ($contacto['horarios'] as $dias => $horario)
                        <div>
                            <dt>{{ $dias }}</dt>
                            <dd>{{ $horario }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>

        <section class="panel panel-mapa">
            <iframe
                src="https://www.google.com/maps?q={{ urlencode($contacto['direccion']) }}&amp;output=embed"
                title="Mapa de ubicación de CupoLibre"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </section>
    </div>
@endsection
