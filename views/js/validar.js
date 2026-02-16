var usuarioExiste = false;
var emailExiste = false;

//VALIDAR USUARIO UNICO CON AJAX///
$("#nombreRegistro").change(function () {
    var usuario = $("#nombreRegistro").val();
    // console.log("El usuario digitado es: ", usuario);
    var datos = new FormData();
    datos.append('varusuario', usuario);

    $.ajax({
        url: 'http://localhost/proyectoseguridad/views/modules/ajax.php',
        method: 'POST',
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            console.log("la respuesta es: ", respuesta);
            if (respuesta == 1) {
                usuarioExiste = true;
                $("#error-nombre").html('este usuario ya existe');
            }
            else {
                $("#error-nombre").html('nombre de usuario innexistente');
                usuarioExiste = false;
            }
        }
    })
});
//validar email unico con ajax//
$("#emailRegistro").change(function () {
    var email = $("#emailRegistro").val();
    // console.log("El usuario digitado es: ", usuario);
    var dato = new FormData();
    dato.append('email', email);

    $.ajax({
        url: 'http://localhost/proyectoseguridad/views/modules/ajax.php',
        method: 'POST',
        data: dato,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            console.log("la respuesta es: ", respuesta);
            if (respuesta == 1) {
                emailExiste = true;
                $("#error-email").html('este correo ya existe');
            }
            else {
                emailExiste = false;
                $("#error-email").html('correo no registrado');
            }
        }
    })
});





/// Funcion para validar Registro Usuario///
function validarRegistroUsuario() {
    var nombre = document.querySelector('#nombreRegistro');
    var email = document.querySelector('#emailRegistro');
    var clave = document.querySelector('#claveRegistro');
    var terminos = document.querySelector('#terminos');

    // document.querySelector('#error.nombre'). innerHTML +=

    ///Expresione///
    var nombreExpresion = /^[A-Za-z]+$/;
    var emailExpresion = /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$$/;
    var claveExpresion = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/;

    //Validar Nombre Usuario///
    if (nombre.value.trim() !== '') {
        if (nombre.value.length > 12) {
            document.querySelector('#error-nombre').innerHTML = "¡Por favor digite maximo 12 caracteres!";
            return false;
        }
        if (!nombreExpresion.test(nombre.value)) {
            document.querySelector('#error-nombre').innerHTML = '¡Por Favor digite solo Letras!';
            return false;
        }
    } else {
        document.querySelector('#error-nombre').innerHTML = 'Este campo Es Obligatorio';
    }

    //Validar Email Usuario///
    if (email.value.trim() == '') {
        document.querySelector('#error-email').innerHTML = 'Este campo es Obliagtorio'; 
        return false;
    }
    else if (!emailExpresion.test(email.value)) {
        document.querySelector('#error-email').innerHTML = 'Ingrese una direccion de correo Valido';
        return false;
    }


    ///Validar Clave Usuario///
    if (clave.value.trim() !== '') {
        if (clave.value.length < 6) {
            document.querySelector('#error-clave').innerHTML = '¡Ingrese minimo 6 caracteres!';
            return false;
        }
        if (!claveExpresion.test(clave.value)) {
            document.querySelector('#error-clave').innerHTML = 'Debe contener al menos un numero con letra mayuscula y minuscula, al menos 6 o mas caracteres';
            return false;
        }
    } else {
        document.querySelector('#error-clave').innerHTML = 'Este campo es Obliagtorio';
        return false;
    }
    if (usuarioExiste){
        return false;
    }
    return true;
}

///Validar Terminos y Condiciones///
if (terminos.checked) {
    document.querySelector('#error-terminos').innerHTML = 'Debe Aceptar Los Terminos y Condiciones';
    document.querySelector('#nombreRegistro') = nombre;
    document.querySelector('#emailRegistro') = email;
    return false;
   
}
if(usuarioExiste){
    return false;
}
if(emailExiste){
    return false;
}
return true;

/// Fin de Validacion ///

///Limpiar Cajas de error///
document.querySelector('#nombreRegistro').addEventListener('input', function () {
    document.querySelector('#error-nombre').innerHTML = '';
})

document.querySelector('#emailRegistro').addEventListener('input', function () {
    document.querySelector('#error-email').innerHTML = '';
})

document.querySelector('#emailRegistro').addEventListener('input', function () {
    document.querySelector('#error-clave').innerHTML = '';
})