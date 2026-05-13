document.addEventListener('DOMContentLoaded', () => {
    const formularios = document.querySelectorAll('.validar-formulario');

    formularios.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                alert('Por favor completa correctamente los campos obligatorios.');
            }
            form.classList.add('was-validated');
        });
    });
});
