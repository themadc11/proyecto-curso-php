<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (!$_SESSION['usuarioValido']) {
    header('location:index.php?action=inicio');
    exit();
}
$ambienteControlador = new AmbienteController();
$ambienteControlador->eliminarAmbienteControlador();
$datos = $ambienteControlador->listarAmbienteControlador();

if (isset($_GET['resp'])) {
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: "<?php echo ($_GET['resp'] == 'success') ? 'success' : 'error'; ?>",
                title: "<?php echo ($_GET['resp'] == 'success') ? 'Ambiente Eliminado' : 'Error'; ?>",
                text: "<?php echo ($_GET['resp'] == 'success') ? '¡Ambiente Eliminado Correctamente!' : 'Error al Eliminar Ambiente' ?>",
                confirmButtonText: 'Aceptar'
            })
        })
    </script>
<?php
}
?>
<div class="container">
    <div class="row">
        <?php
        if (isset($_GET['dato'])) {
            if ($_GET['dato'] == 'ok') {
                $msg = 'Ambiente registrado correctamente';
                $estado = 'success';
            } else {
                $msg = 'ERROR: surgió un problema inesperado';
                $estado = 'danger';
            }
        } elseif (isset($_GET['up'])) {
            if ($_GET['up'] == 'ok') {
                $msg = 'Ambiente Actualizado Correctamente';
                $estado = 'success';
            } else {
                $msg = 'ERROR: surgió un problema inesperado';
                $estado = 'danger';
            }
        }
        if (isset($msg)) {
        ?>
            <div class="alert alert-<?php echo $estado ?> mt-3" role="alert">
                <p><?php echo $msg; ?></p>
            </div>
        <?php } ?>
    </div>

    <div class="row">
        <div class="col"></div>
        <div class="col">Usuario: <?php echo $_SESSION['nombreUsuario'] ?></div>
    </div>

    <h1>Listado de Ambientes</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Nombre Ambiente</th>
                <th scope="col">Tipo Ambiente</th>
                <th scope="col">Observaciones</th>
                <th scope="col">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($datos as $ambientes) { ?>
                <tr>
                    <th scope="row"><?php echo $ambientes['nombreAmbiente'] ?></th>
                    <td><?php echo $ambientes['tipoAmbiente'] ?></td>
                    <td><?php echo $ambientes['observacion']; ?></td>
                    <td>
                        <a href="index.php?action=editarambiente&idambiente=<?php echo $ambientes['idambiente']; ?>">
                            <i class="bi bi-pen-fill">Editar</i>
                        </a> |
                        <a href="#" onclick="eliminarAmbiente(<?php echo $ambientes['idambiente']; ?>)">
                            <i class="bi bi-trash3-fill"></i> Eliminar
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>