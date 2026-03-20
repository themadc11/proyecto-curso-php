<?php
$ambienteControlador = new AmbienteController();
$ambienteControlador->registrarAmbienteControlador();
?>

<div class="container">
    <?php
    if (session_status() == PHP_SESSION_NONE) session_start();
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
                        <input type="text" id="nombreAmbiente" name="nombreAmbiente" 
                            class="form-control" placeholder="Nombre del Ambiente" required>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="tipoAmbiente" class="form-label">Tipo de Ambiente</label>
                        <input type="text" id="tipoAmbiente" name="tipoAmbiente" 
                            class="form-control" placeholder="Ej: Tecnología, Audiovisual..." required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="observacion" class="form-label">Observaciones</label>
                        <textarea id="observacion" name="observacion" 
                            class="form-control" placeholder="Escribe tus observaciones aquí..." 
                            rows="3" required></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" name="registrar" class="btn btn-primary">Registrar Ambiente</button>
        </fieldset>
    </form>

    <?php
    if (isset($_GET['dato']) && $_GET['dato'] == 'fal') {
        $msg = 'Error: Faltan datos por llenar';
        $clase = 'alert-danger';
    ?>
        <div class="alert <?php echo $clase; ?> mt-2" role="alert">
            <?php echo $msg; ?>
        </div>
    <?php } ?>
</div>