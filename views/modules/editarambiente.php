<?php
session_start();
if(!$_SESSION['usuarioValido']){
    header('location:index.php?action=inicio');
}
$ambienteControlador = new AmbienteController();
$ambienteControlador-> actualizarAmbienteControlador();
$ambiente = $ambienteControlador-> listarAmbienteIdControlador();
?>

<div class="container">
    <div class="row">
        Usuario: <?php echo $_SESSION['nombreUsuario']?>
    </div>
    <form method="POST">
        <fieldset>
            <legend>Actualizar Ambientes</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarambiente" class="form-label">Editar Ambiente</label>
                        <input type="text" id="editarambiente" name='editarambiente' class="form-control" placeholder="Nombre Ambiente" value="<?php echo $ambiente['nombreAmbiente'] ?>">
                        <input type="hidden" name="idambiente" id="idambiente" value="<?php echo $ambiente['idambiente']?>">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="editartipo" class="form-label">Editar Tipo</label>
                    <input type="text" name="editartipo" id="editartipo" class="form-control" placeholder="Tipo Ambiente">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarobservacion" class="form-label">Observaciones</label>
                        <textarea id="editarobservacion" name='editarobservacion' class="form-control" placeholder="observaciones" rows="4"></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Ambiente</button>
        </fieldset>
    </form>
    <?php
    if(isset($_GET['action'])){
        if($_GET['action'] == 'ok-usu'){
            $msg = 'Ambiente Registrado correctamente¡';
            $clase = 'alert-success';
        }
        elseif($_GET['action'] == 'ins-e'){
            $msg = 'Error al registrar el ambiente';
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