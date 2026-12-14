@extends('layouts.app')

@section('titulo', 'Editar taller')

@section('contenido')
    <a class="volver" href="{{ route('gestion.talleres.index') }}">← Volver a talleres</a>

    <header class="encabezado-seccion">
        <p class="etiqueta">Gestión</p>
        <h1>Editar taller</h1>
        <p class="entrada">{{ $taller->nombre }}</p>
    </header>

    @include('talleres._form')
@endsection
