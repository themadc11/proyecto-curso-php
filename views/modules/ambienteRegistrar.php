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
                        <input type="text" id="nombre" name="nombreAmbiente" class="form-control" placeholder="Nombre del Ambiente" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}"
                            title="Debe contener al menos un número y una letra mayúscula y minúscula, y al menos 6 o más caracteres." required>
                    </div>
                </div>
                <div class="col">
                    <label for="nombreAmbiente" class="form-label">Tipo de Ambiente</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault1">
                        <label class="form-check-label" for="radioDefault1">
                           tegcnoloyia
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault2" checked>
                        <label class="form-check-label" for="radioDefault2">
                            audiovisual
                        </label>
                    </div>
                     <div class="form-check">
                        <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault3">
                        <label class="form-check-label" for="radioDefault3">
                            estadio/cancha
                        </label>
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
            <button  type="submit" name="registrar" id="registrar" class="btn btn-primary">Registrar Ambiente</button>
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