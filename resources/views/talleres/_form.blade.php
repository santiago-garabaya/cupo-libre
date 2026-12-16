@php
    $editando = isset($taller);
    $horaInicio = old('hora_inicio', $editando ? substr($taller->hora_inicio, 0, 5) : '');
    $fechaInicio = old('fecha_inicio', $editando ? $taller->fecha_inicio->format('Y-m-d') : '');
@endphp

<form class="formulario formulario-taller" method="POST" enctype="multipart/form-data" action="{{ $editando ? route('gestion.talleres.update', $taller) : route('gestion.talleres.store') }}">
    @csrf
    @if ($editando)
        @method('PUT')
    @endif

    <div class="campo campo-ancho">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $taller->nombre ?? '') }}" maxlength="255" required>
        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo campo-ancho">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $taller->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo campo-ancho">
        <label for="imagen">Imagen</label>
        <div class="campo-imagen">
            <img class="vista-previa" data-imagen-preview src="{{ $editando ? $taller->imagen : asset('img/talleres/default.svg') }}" alt="" width="200" height="112">
            <div class="campo-imagen-datos">
                <input id="imagen" name="imagen" type="file" data-imagen-input accept="image/jpeg,image/png,image/webp">
                <p class="ayuda">
                    JPG, PNG o WebP de hasta 2 MB.
                    @if ($editando)
                        Si no se elige un archivo, se conserva la imagen actual.
                    @endif
                </p>
                @error('imagen')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="campo">
        <label for="categoria">Categoría</label>
        <select id="categoria" name="categoria" required>
            <option value="">Seleccioná una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria }}" @selected(old('categoria', $taller->categoria ?? '') === $categoria)>{{ $categoria }}</option>
            @endforeach
        </select>
        @error('categoria')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="docente_id">Docente</label>
        <select id="docente_id" name="docente_id" required>
            <option value="">Seleccioná un docente</option>
            @foreach ($docentes as $docente)
                <option value="{{ $docente->id }}" @selected((int) old('docente_id', $taller->docente_id ?? 0) === $docente->id)>{{ $docente->nombre }}</option>
            @endforeach
        </select>
        @error('docente_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="dia_semana">Día</label>
        <select id="dia_semana" name="dia_semana" required>
            <option value="">Seleccioná un día</option>
            @foreach ($dias as $dia)
                <option value="{{ $dia }}" @selected(old('dia_semana', $taller->dia_semana ?? '') === $dia)>{{ $dia }}</option>
            @endforeach
        </select>
        @error('dia_semana')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="hora_inicio">Hora de inicio</label>
        <input id="hora_inicio" name="hora_inicio" type="time" value="{{ $horaInicio }}" required>
        @error('hora_inicio')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="duracion_minutos">Duración (minutos)</label>
        <input id="duracion_minutos" name="duracion_minutos" type="number" value="{{ old('duracion_minutos', $taller->duracion_minutos ?? '') }}" min="30" max="240" required>
        @error('duracion_minutos')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="cupo">Cupo</label>
        <input id="cupo" name="cupo" type="number" value="{{ old('cupo', $taller->cupo ?? '') }}" min="1" max="30" required>
        @error('cupo')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="precio">Precio</label>
        <input id="precio" name="precio" type="number" value="{{ old('precio', $taller->precio ?? '') }}" min="0" step="0.01" required>
        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="fecha_inicio">Fecha de inicio</label>
        <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ $fechaInicio }}" required>
        @error('fecha_inicio')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="acciones-formulario">
        <button class="boton boton-primario" type="submit">{{ $editando ? 'Guardar cambios' : 'Crear taller' }}</button>
        <a class="boton boton-texto" href="{{ route('gestion.talleres.index') }}">Cancelar</a>
    </div>
</form>

@push('scripts')
    <script src="{{ asset('js/imagen-preview.js') }}?v={{ filemtime(public_path('js/imagen-preview.js')) }}" defer></script>
@endpush
