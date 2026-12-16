(() => {
    const input = document.querySelector('[data-imagen-input]');
    const preview = document.querySelector('[data-imagen-preview]');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', () => {
        const archivo = input.files?.[0];

        if (!archivo || !archivo.type.startsWith('image/')) {
            return;
        }

        const url = URL.createObjectURL(archivo);
        preview.onload = () => URL.revokeObjectURL(url);
        preview.src = url;
    });
})();
