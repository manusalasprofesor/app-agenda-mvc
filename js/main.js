document.addEventListener('DOMContentLoaded', () => {

    const botonesEliminar = document.querySelectorAll('[data-eliminar]');

    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {

            const confirmacion = confirm('¿Seguro que quieres eliminar este contacto?');

            if (!confirmacion) {
                e.preventDefault();
            }

        });
    });

});