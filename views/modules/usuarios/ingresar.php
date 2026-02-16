<div class="container">
    <form method="POST">
        <fieldset>
            <legend>Formulario para ingresar usuarios</legend>

            <div class="row">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre de usuario</label>
                    <input type="text" id="nombre" name='nombre' class="form-control" placeholder="nombre">
                </div>
            </div>
            <div class="row">
                <div class="mb-3">
                    <label for="clave" class="form-label">Contraseña de usuario</label>
                    <input type="password" id="clave" name='clave' class="form-control" placeholder="contraseña usuario">
                </div>
            </div>

            <button type="submit" name='registrar' id='registrar' class="btn btn-primary">Ingresar</button>
        </fieldset>
    </form>
    <?php

    if (isset($_GET['action'])) {
        if (isset($_GET['op'])) {
            if ($_GET['op'] == 'err.uso') {
                $msg = 'Error:Usuario o Contraseña ERRADOS!!!';
            }
            elseif($_GET['op'] == 'intentos'){
                $msg = 'error: Acaba de superar el numero de intentos';
            } 
            else {
                $msg = 'Error Usuario No Existe En La Base De Datos';
            }
    ?>
            <div class="alert alert-danger mt-3" role="alert">
                <p><?php echo $msg ?></p>
            </div>
    <?php
        }
    }

    ?>

</div>

<?php
$usuarioControlador = new UsuarioController();
$usuarioControlador->ingresarUsuarioControlador();

?>