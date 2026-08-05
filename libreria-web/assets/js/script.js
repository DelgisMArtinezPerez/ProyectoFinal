// Script propio de la Librería Online

document.addEventListener('DOMContentLoaded', function () {
    // Validación básica en el cliente para el formulario de contacto
    const formContacto = document.querySelector('form[action="contacto.php"]');

    if (formContacto) {
        formContacto.addEventListener('submit', function (evento) {
            const campos = formContacto.querySelectorAll('[required]');
            let valido = true;

            campos.forEach(function (campo) {
                if (!campo.value.trim()) {
                    campo.classList.add('is-invalid');
                    valido = false;
                } else {
                    campo.classList.remove('is-invalid');
                }
            });

            const correo = formContacto.querySelector('#correo');
            if (correo && correo.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo.value.trim())) {
                correo.classList.add('is-invalid');
                valido = false;
            }

            if (!valido) {
                evento.preventDefault();
            }
        });
    }

    // Cerrar automáticamente las alertas después de unos segundos
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.classList.remove('show');
        }, 6000);
    });
});
