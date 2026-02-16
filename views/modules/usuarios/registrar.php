<?php
session_start();
if (!$_SESSION['usuarioValido']) {
    header('location:' . BASE_URL . 'inicio');
}

$usuarioControlador = new Usuariocontroller();
$usuarioControlador->registrarUsuarioControlador();
?>

<div class="container">

    <form method="post" onsubmit="return validarRegistroUsuario()">
        <fieldset>
            <legend>Formulario para registrar Usuarios</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="nombreRegistro" class="form-label">Nombre de usuario</label>
                        <input type="text" id="nombreRegistro" name="nombreRegistro" pattern="[A-Za-z]{,12}" title="Por favor Digite solo Maxmimo 12 Caracteres" class="form-control" maxlength="12" placeholder="nombre" required>
                        <div id="error-nombre" style="color:red; font-size: 10px"></div>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="emailRegistro" class="form-label">Email</label>
                        <input type="email" name="emailRegistro" id="emailRegistro" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" title="Por favor ingrese formato tambien con ." class="form-control" placeholder="correo electronico" required>
                        <div id="error-email" style="color:red; font-size: 10px"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="claveRegistro" class="form-label">Contraseña de usuario</label>
                        <input type="password" id="claveRegistro" name="claveRegistro" class="form-control" placeholder="contraseña usuario" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}"
                            title="Debe contener al menos un número y una letra mayúscula y minúscula, y al menos 6 o más caracteres." required>
                        <div id="error-clave" style="color:red; font-size: 10px"></div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="form-check">
                        <input type="checkbox" name="terminos" id="terminos" class="form-check-input">
                        <label for="terminos" class="form check-label">
                            Acepto los <a href="terminos" target="blank">Términos y Condiciones</a>
                            <div id="error-terminos" style="color:red; font-size: 10px"></div>
                        </label>
                    </div>
                </div>
            </div>
            <button type="submit" name="registrar" id="registrar" class="btn btn-primary">Registrar</button>
        </fieldset>
    </form>
    <div class="row">
        <div class="col">
            <!-- <h1>LISTADO DE USUARIOS</h1> -->
        </div>
        <div class="col"> Usuario: <?php echo $_SESSION['nombreUsuario'] ?></div>


    </div>

    <?php
    if (isset($_GET['action'])) {
        if (isset($_GET['dato']) && $_GET['dato'] == 'fal') {
            $msg = 'Error Faltan DATOS';
            $clase = 'alert-danger';
        } elseif (isset($_GET['dato']) && $_GET['dato'] == 'fprg') {
            $msg = 'Error Ingreso de datos Errados en el Formulario';
            $clase = 'alert-danger';
        }
    ?>
        <div class="alert <?php echo (isset($clase)) ? $clase : ''; ?> mt-2" role="alert"> <?php echo (isset($msg)) ? $msg : '' ?>
        </div>
    <?php
    }
    ?>
</div>