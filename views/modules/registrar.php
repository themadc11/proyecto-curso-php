<?php

$usuarioControlador = new Usuariocontroller();
$usuarioControlador->registrarUsuarioControlador();
?>

<div class="container">
    <?php
    session_start();
    if (!$_SESSION['usuarioValido']) {
        header('location:index.php?action=inicio');
        exit();
    }
    ?>
    <form method="post">
        <fieldset>
            <legend>Formulario para registrar Usuarios</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de usuario</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="nombre">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="correo electronico">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="clave" class="form-label">Contraseña de usuario</label>
                        <input type="password" id="clave" name="clave" class="form-control" placeholder="contraseña usuario">
                    </div>
                </div>
            </div>
            <button type="submit" name="registrar" id="registrar" class="btn btn-primary">Registrar</button>
        </fieldset>
    </form>

    <?php
    if (isset($_GET['action'])) {
        if (isset($_GET['dato']) && $_GET['dato'] == 'fal') {
            $msg = 'Error Faltan DATOS';
            $clase = 'alert-danger';
        }
    ?>
        <div class="alert <?php echo (isset($clase)) ? $clase : ''; ?> mt-2" role="alert"> <?php echo (isset($msg)) ? $msg : '' ?>
        </div>
    <?php
    }
    ?>
</div>