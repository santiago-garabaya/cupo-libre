<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Centro cultural') · CupoLibre</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="sitio-header">
        <div class="contenedor header-interno">
            <a class="marca" href="{{ route('inicio') }}">
                <span class="marca-punto" aria-hidden="true"></span>
                CupoLibre
            </a>
            <nav class="nav-principal" aria-label="Navegación principal">
                <a href="{{ route('inicio') }}" @class(['activo' => request()->routeIs('inicio')])>Inicio</a>
                <a href="{{ route('talleres.index') }}" @class(['activo' => request()->routeIs('talleres.*')])>Talleres</a>
                <a href="{{ route('contacto') }}" @class(['activo' => request()->routeIs('contacto')])>Contacto</a>
                @if (Route::has('gestion.talleres.index'))
                    <a href="{{ route('gestion.talleres.index') }}" @class(['activo' => request()->routeIs('gestion.*')])>Gestión</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="contenedor principal">
        @if (session('status'))
            <div class="alerta alerta-exito" role="status">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="alerta alerta-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alerta alerta-error" role="alert">
                <p class="alerta-titulo">Revisá los datos ingresados:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="sitio-footer">
        <div class="contenedor footer-interno">
            <p><strong>CupoLibre</strong> · Centro cultural</p>
            <p><a href="{{ route('contacto') }}">Contacto y ubicación</a></p>
        </div>
    </footer>
</body>
</html>
