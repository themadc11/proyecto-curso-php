<?php
session_start();
if(!$_SESSION['usuarioValido']){
    header('location:'. BASE_URL .'inicio');
}
$usuarioControlador = new UsuarioController();
$usuarioControlador-> actualizarUsuarioControlador();

$usuario = $usuarioControlador-> listarUsuarioIdControlador();
// var_dump($usuario);
?>

<div class="container">
    <div class="row">
        Usuario: <?php echo $_SESSION['nombreUsuario']?>
    </div>
    
    <form method="POST">
        <fieldset>
            <legend>Actualizar usuarios</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarnombre" class="form-label">Editar nombre</label>
                        <input type="text" id="editarnombre" name='editarnombre' class="form-control" placeholder="Nombre Usuario" value="<?php echo $usuario['nombre'] ?>">
                        <input type="hidden" name="id" id="id" value="<?php echo $usuario['id']?>">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="editaremail" class="form-label">Email</label>
                    <input type="email" name="editaremail" id="editaremail" class="form-control" placeholder="correo electronico" value="<?php echo $usuario['email']?>">
                    
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarclave" class="form-label">Contraseña de usuario</label>
                        <input type="password" id="editarclave" name='editarclave' class="form-control" placeholder="contraseña usuario">
                    </div>
                </div>
            </div>
            <button type="submit" name='registrar'id='registrar' class="btn btn-primary">Actualizar</button>
        </fieldset>
    </form>
    <?php
    if(isset($_GET['action'])){
        if($_GET['action'] == 'ok-usu'){
            $msg = 'Usuario Registrado correctamente¡';
            $clase = 'alert-success';
        }
        elseif($_GET['action'] == 'ins-e'){
            $msg = 'Error al registrar el usuario';
            $clase = 'alert-warning';
        }
        ?>
        <div class="alert <?php echo $clase ?>mt-2" role="alert">
        <?php echo (isset($msg)) ? $msg : ''; ?>
    </div>
        <?php
    }
    ?>
</div>