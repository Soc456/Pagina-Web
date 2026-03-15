function validarFormulario() {
    var nom = document.getElementById('nombre').value.trim();
    var ape = document.getElementById('apellido').value.trim();
    var email = document.getElementById('email').value.trim();
    var celular = document.getElementById('telefono').value.trim();
    var mens = document.getElementById("mensaje").value.trim();

    if (!isValidName(nom)) {
        mostrarAlerta('Por favor, complete el nombre correctamente.');
        return false;
    }

    if (!isValidName(ape)) {
        mostrarAlerta('Por favor, complete el apellido correctamente.');
        return false;
    }

    if (!isValidEmail(email)) {
        mostrarAlerta('Por favor, ingrese un correo válido.');
        return false;
    }

    if (!isValidPeruPhoneNumber(celular)) {
        mostrarAlerta('El teléfono debe comenzar con 9 y tener 9 dígitos.');
        return false;
    }

    if (mens.length === 0) {
        mostrarAlerta('El mensaje no puede estar vacío.');
        return false;
    }

    // Si todo está bien, mostrar la ventana de confirmación
    Swal.fire({
    title: 'Mensaje Enviado',
    text: '¡Tu mensaje ha sido enviado correctamente!',
    icon: 'success',
    confirmButtonText: 'Aceptar',
    allowOutsideClick: false
    }).then((result) => {
        if (result.isConfirmed) {
            document.querySelector('.contact-form').submit(); // Envía el formulario
            //document.getElementById('contactForm').submit();
        }
    });
    return false; // Permite enviar el formulario
}

function mostrarAlerta(mensaje) {
    Swal.fire({
        title: 'Error',
        text: mensaje,
        icon: 'error',
        confirmButtonText: 'Aceptar',
        allowOutsideClick: false
    });
}

// Función para validar nombres y apellidos
function isValidName(value) {
    const regex = /^[A-Za-zÀ-ÖØ-ÿ\s]+$/; // Permite letras y espacios
    return regex.test(value) && value.length > 0;
}

// Función para validar correo electrónico
function isValidEmail(email) {
    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return regex.test(email) && email.length > 0;
}

// Función para validar número de celular peruano (9 dígitos y comienza con 9)
function isValidPeruPhoneNumber(phone) {
    const regex = /^9\d{8}$/; // Expresión regular: empieza con 9 y tiene 9 dígitos en total
    return regex.test(phone);
}