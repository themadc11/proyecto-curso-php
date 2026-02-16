<?php
session_start();
if (!$_SESSION['usuarioValido']) {
    header('location:' . BASE_URL . 'inicio');
}
$usuarioControlador = new UsuarioController();
//validar eliminar usuario//
if (isset($_GET['op']) && is_numeric($_GET['op'])) {
    $usuarioControlador->eliminarUsuarioControlador();
}
$datos = $usuarioControlador->listarUsuariosControlador();
///SWEETALERT////
if (isset($_GET['op']) && $_GET['op'] == 'success') {
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: "<?php echo ($_GET['op'] == 'success') ? 'success' : 'error'; ?>",
                title: "<?php echo ($_GET['op'] == 'success') ? 'Usuario Eliminado' : 'Error'; ?>",
                text: "<?php echo ($_GET['op'] == 'success') ? '¡Usuario Eliminado Correctamente!' : 'Error al Eliminar Usuario' ?>",
                confirmarButtonText: 'Aceptar'
            })
        })
    </script>
<?php
}
?>
<div class="container">
    <div class="row">
        <?php
        //Respuestas para registrar y actualizar usuario//
        if (isset($_GET['op'])) {
            switch ($_GET['op']) {
                case 'ok-ins':
                    $msg = '¡Usuario Registrado Correctamente!';
                    $estado = 'success';
                    break;
                case 'er-ins':
                    $msg = '¡ERROR: usuario registrado!';
                    $estado = 'danger';
                    break;
                case 'ok-up':
                    $msg = '¡Usuario Actualizado!';
                    $estado = 'success';
                    break;
                case 'er-up':
                    $msg = '¡Usuario No se Actualizo!';
                    $estado = 'danger';
                    break;
            }
        }
        if (isset($msg)) {
        ?>
            <div class="alert alert-<?php echo $estado ?> mt-3" role="alert">
                <p><?php echo $msg; ?></p>
            </div>
        <?php
        }

        ?>


    </div>
</div>
<div class="row">
    <div class="col">
        <!-- <h1>LISTADO DE USUARIOS</h1> -->
    </div>
    <div class="col"> Usuario: <?php echo $_SESSION['nombreUsuario'] ?></div>


</div>
<h1>Listado de Usuarios</h1>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Nombre usuario</th>
            <th scope="col">Correo electronico</th>
            <th scope="col">opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($datos as $usuarios) {
        ?>
            <tr>
                <th scope="row"><?php echo $usuarios['nombre'] ?></th>
                <td><?php echo $usuarios['email'] ?></td>
                <td><a href="<?php echo BASE_URL; ?>usuarios/editar/<?php echo $usuarios['id']; ?>"><i class="bi bi-pen-fill">Editar</i></a> |
                    <a href="#" onclick="eliminarUsuario(<?php echo $usuarios['id'] ?>)"><i class="bi bi-trash3-fill">Eliminar</i></a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
</div>
</div>