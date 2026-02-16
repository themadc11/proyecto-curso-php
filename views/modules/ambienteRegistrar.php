<?php
$ambienteControlador = new AmbienteController();
$ambienteControlador->registrarAmbienteControlador();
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
            <legend>Formulario para Registrar Ambientes</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="nombreAmbiente" class="form-label">Nombre Ambiente</label>
                        <input type="text" id="nombre" name="nombreAmbiente" class="form-control" placeholder="Nombre del Ambiente">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="tipoAmbiente" class="form-label">Tipo Ambiente</label>
                        <input type="text" name="tipoAmbiente" id="tipoAmbiente" class="form-control" placeholder="Tipo de Ambiente">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="observacion" class="form-label">Observaciones</label>
                        <textarea id="observacion" name="observacion" class="form-control" placeholder="Escribe tus observaciones aquí..." rows="3"></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" name="registrar" id="registrar" class="btn btn-primary">Registrar Ambiente</button>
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