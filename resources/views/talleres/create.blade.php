@extends('layouts.app')

@section('titulo', 'Nuevo taller')

@section('contenido')
    <a class="volver" href="{{ route('gestion.talleres.index') }}">← Volver a talleres</a>

    <header class="encabezado-seccion">
        <p class="etiqueta">Gestión</p>
        <h1>Nuevo taller</h1>
        <p class="entrada">Completá los datos para sumar un taller a la oferta.</p>
    </header>

    @include('talleres._form')
@endsection
