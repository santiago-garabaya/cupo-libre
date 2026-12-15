<article class="tarjeta-taller">
    <a class="tarjeta-portada" href="{{ route('talleres.show', $taller) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $taller->imagen }}" alt="" width="640" height="360" loading="lazy">
    </a>

    <div class="tarjeta-cuerpo">
        <div class="tarjeta-superior">
            <span class="chip">{{ $taller->categoria }}</span>
            @if ($taller->cupos_disponibles > 0)
                <span class="chip chip-cupo">
                    {{ $taller->cupos_disponibles }} {{ $taller->cupos_disponibles === 1 ? 'cupo' : 'cupos' }}
                </span>
            @else
                <span class="chip chip-completo">Completo</span>
            @endif
        </div>

        <h3 class="tarjeta-titulo">
            <a href="{{ route('talleres.show', $taller) }}">{{ $taller->nombre }}</a>
        </h3>

        <p class="tarjeta-docente">{{ $taller->docente->nombre }}</p>
        <p class="tarjeta-horario">{{ $taller->dia_semana }} · {{ $taller->horario }}</p>

        <div class="tarjeta-pie">
            <span class="precio">{{ $taller->precio_formateado }}</span>
            <a class="enlace" href="{{ route('talleres.show', $taller) }}">Ver detalle</a>
        </div>
    </div>
</article>
