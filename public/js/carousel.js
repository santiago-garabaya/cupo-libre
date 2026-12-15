(() => {
    const carousel = document.querySelector('[data-carousel]');

    if (!carousel) {
        return;
    }

    const slides = Array.from(carousel.querySelectorAll('.hero-slide'));
    const puntos = Array.from(carousel.querySelectorAll('.hero-punto'));

    if (slides.length < 2) {
        return;
    }

    const intervalo = 5000;
    const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let actual = 0;
    let temporizador = null;

    const mostrar = (indice) => {
        actual = (indice + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle('activa', i === actual);
        });

        puntos.forEach((punto, i) => {
            const activo = i === actual;
            punto.classList.toggle('activo', activo);

            if (activo) {
                punto.setAttribute('aria-current', 'true');
            } else {
                punto.removeAttribute('aria-current');
            }
        });
    };

    const detener = () => {
        if (temporizador !== null) {
            window.clearInterval(temporizador);
            temporizador = null;
        }
    };

    const iniciar = () => {
        if (movimientoReducido || temporizador !== null) {
            return;
        }

        temporizador = window.setInterval(() => mostrar(actual + 1), intervalo);
    };

    puntos.forEach((punto, indice) => {
        punto.addEventListener('click', () => {
            mostrar(indice);
            detener();
            iniciar();
        });
    });

    carousel.addEventListener('mouseenter', detener);
    carousel.addEventListener('mouseleave', iniciar);
    carousel.addEventListener('focusin', detener);
    carousel.addEventListener('focusout', (evento) => {
        if (!carousel.contains(evento.relatedTarget)) {
            iniciar();
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            detener();
        } else {
            iniciar();
        }
    });

    iniciar();
})();
