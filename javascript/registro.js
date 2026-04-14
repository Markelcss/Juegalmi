$(document).ready(function() {
    $('#mensajeAlerta').hide();

    $('#formulario').on('submit', function(event) {
        var formularioValido = true;
        var mensajeError = '';
        
        $('#formulario input').css('background-color', 'white');
        $('#mensajeAlerta').hide();

        var password = $('#password').val();
        var repassword = $('#repassword').val();
        var email = $('#email').val();

        // Validar que todos los campos estén rellenados
        if ($('#name').val() === '' || $('#user').val() === '' || $('#apellido1').val() === '' || $('#email').val() === '' || $('#password').val() === '' || $('#repassword').val() === '') {
            formularioValido = false;
            mensajeError += 'Todos los campos deben ser rellenados. ';
        }

        // Validar que el email contenga @
        if (!email.includes('@')) {
            formularioValido = false;
            $('#email').css('background-color', 'lightcoral');
            mensajeError += 'El correo electrónico no es válido. ';
        }

        // Validar que las contraseñas coincidan
        if (password !== repassword) {
            formularioValido = false;
            $('#repassword').css('background-color', 'lightcoral');
            mensajeError += 'Las contraseñas no coinciden. ';
        }

        // Validar que las contraseñas tengan mayúsculas, minúsculas y al menos 7 caracteres, caracter especial
        var contraseñavalidacion = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*]).{7,}$/;
        if (!contraseñavalidacion.test(password)) {
            formularioValido = false;
            $('#password').css('background-color', 'lightyellow');
            mensajeError += 'La contraseña debe tener al menos una letra mayúscula, una letra minúscula, un carácter especial y al menos 7 caracteres. ';
        }

        if (!formularioValido) {
            event.preventDefault();
            $('#mensajeAlerta').text(mensajeError).show();
        }
    });

    $('#siguiente').on('click', function() {
        {
            $("#infopersonal").show();
            $("#InfoWeb").hide();
        }

    });
    
    $('#anterior').on('click', function() {
        {
            if($('#infopersonal').is(':visible')) {
                $("#infopersonal").hide();
                $("#InfoWeb").show();
            }else {
                $("#infopersonal").show();
                $("#InfoWeb").hide();
            }
        }
    });
    



});



